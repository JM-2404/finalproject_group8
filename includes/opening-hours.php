<?php
/**
 * OPENING HOURS
 * Reads venues.opening_hours and works out whether a venue is open right now.
 *
 * Format saved in the database (one text column, easy to type by hand):
 *   Mon-Fri 07:00-22:00; Sat 08:00-18:00; Sun closed
 *   Daily 06:00-21:00
 *   Mon,Wed,Fri 09:00-12:00,14:00-17:00
 *   Daily 24 hours
 * Days: Mon Tue Wed Thu Fri Sat Sun, a range (Mon-Fri) or "Daily".
 * A closing time earlier than the opening time runs past midnight (18:00-02:00).
 * Text that does not follow this format is simply shown as it is.
 */

// Lookup tables: day abbreviation => day number (1 = Monday), and number => full name.
const OH_DAYS = ['mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6, 'sun' => 7];
const OH_DAY_NAMES = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday',
                      5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];

/**
 * Turn the text into a week: [1 => [['07:00','22:00']], ..., 7 => []].
 * An empty list means closed that day. Days not mentioned are null (unknown).
 * Returns null when the text cannot be read.
 */
function parseOpeningHours(?string $text): ?array
{
    $text = trim((string) $text);
    if ($text === '') {
        return null;
    }

    // Start with 7 unknown days, then split the text at each ';' (one rule per part).
    $week = array_fill(1, 7, null);
    foreach (preg_split('/\s*;\s*/', $text) as $part) {
        if ($part === '') {
            continue;
        }
        // Regular expression: group 1 = the days part, group 2 = the times part.
        if (!preg_match('/^([A-Za-z,\- ]+?)\s+(closed|24 ?hours|[0-9:,\- ]+)$/i', $part, $m)) {
            return null;
        }

        // Which days
        $days = [];
        foreach (preg_split('/\s*,\s*/', strtolower(trim($m[1]))) as $token) {
            if ($token === 'daily') {
                $days = array_merge($days, range(1, 7));
            } elseif (preg_match('/^([a-z]{3})\s*-\s*([a-z]{3})$/', $token, $r)
                      && isset(OH_DAYS[$r[1]], OH_DAYS[$r[2]])) {
                $d = OH_DAYS[$r[1]];
                while (true) {               // wraps round, e.g. Sat-Mon
                    $days[] = $d;
                    if ($d === OH_DAYS[$r[2]]) {
                        break;
                    }
                    $d = $d % 7 + 1;
                }
            } elseif (isset(OH_DAYS[substr($token, 0, 3)])) {
                $days[] = OH_DAYS[substr($token, 0, 3)];
            } else {
                return null;
            }
        }

        // Which times
        $times = strtolower(trim($m[2]));
        if ($times === 'closed') {
            $ranges = [];
        } elseif (preg_match('/^24 ?hours$/', $times)) {
            $ranges = [['00:00', '24:00']];
        } else {
            $ranges = [];
            foreach (preg_split('/\s*,\s*/', $times) as $range) {
                if (!preg_match('/^(\d{1,2}):(\d{2})\s*-\s*(\d{1,2}):(\d{2})$/', $range, $t)
                    || (int) $t[1] > 24 || (int) $t[3] > 24 || (int) $t[2] > 59 || (int) $t[4] > 59) {
                    return null;
                }
                $ranges[] = [sprintf('%02d:%s', $t[1], $t[2]), sprintf('%02d:%s', $t[3], $t[4])];
            }
        }

        foreach ($days as $d) {
            $week[$d] = $ranges;
        }
    }
    return $week;
}

/** Minutes since midnight for "HH:MM". */
function ohMinutes(string $hhmm): int
{
    [$h, $m] = array_map('intval', explode(':', $hhmm));
    return $h * 60 + $m;
}

/**
 * Is the venue open at $now?
 * Returns ['open' => bool|null, 'text' => 'Open now · closes 22:00'] (open is null when unknown).
 */
function openingStatus(array $week, DateTimeImmutable $now): array
{
    // 'N' gives the day number (1 = Monday). Convert the current time to minutes.
    $today   = (int) $now->format('N');
    $minutes = (int) $now->format('G') * 60 + (int) $now->format('i');
    $yesterday = $today === 1 ? 7 : $today - 1;

    // Still open from a late-night range that started yesterday?
    foreach ($week[$yesterday] ?? [] as [$from, $to]) {
        if (ohMinutes($to) < ohMinutes($from) && $minutes < ohMinutes($to)) {
            return ['open' => true, 'text' => 'Open now, closes at ' . $to];
        }
    }

    if ($week[$today] === null) {
        return ['open' => null, 'text' => 'Hours for today are not known'];
    }

    foreach ($week[$today] as [$from, $to]) {
        $start = ohMinutes($from);
        $end   = ohMinutes($to) <= $start ? ohMinutes($to) + 1440 : ohMinutes($to);
        if ($minutes >= $start && $minutes < $end) {
            if ($from === '00:00' && $to === '24:00') {
                return ['open' => true, 'text' => 'Open 24 hours today'];
            }
            return ['open' => true, 'text' => 'Open now, closes at ' . ($to === '24:00' ? 'midnight' : $to)];
        }
    }

    // Closed: find the next opening time in the coming week.
    for ($i = 0; $i <= 7; $i++) {
        $day = ($today - 1 + $i) % 7 + 1;
        foreach ($week[$day] ?? [] as [$from, $to]) {
            if ($i === 0 && ohMinutes($from) <= $minutes) {
                continue;
            }
            $when = $i === 0 ? 'today' : ($i === 1 ? 'tomorrow' : OH_DAY_NAMES[$day]);
            return ['open' => false, 'text' => 'Closed now, opens ' . $when . ' at ' . $from];
        }
    }
    return ['open' => false, 'text' => 'Closed now'];
}

/** "07:00 to 22:00", "07:00 to 12:00 and 14:00 to 17:00", "Closed", "Open 24 hours" or "Not known". */
function formatDayHours(?array $ranges): string
{
    if ($ranges === null) {
        return 'Not known';
    }
    if (!$ranges) {
        return 'Closed';
    }
    if ($ranges === [['00:00', '24:00']]) {
        return 'Open 24 hours';
    }
    return implode(' and ', array_map(
        fn($r) => $r[0] . ' to ' . ($r[1] === '24:00' ? 'midnight' : $r[1]),
        $ranges
    ));
}

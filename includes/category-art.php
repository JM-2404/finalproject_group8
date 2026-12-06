<?php
/**
 * CATEGORY LINE DRAWINGS (Explore page)
 * Simple original line art shown faintly behind the text of each category card.
 * Decoration only: every drawing is aria-hidden. Colour comes from CSS (currentColor).
 * Each drawing is a set of SVG <path>/<rect>/<circle> shapes stored as text in $art.
 */
function categoryArt(string $group): string
{
    $art = [
        // A university building: pediment, clock, flag, columns, windows and steps
        'universities' => '
            <path d="M100 18v-14l14 4-14 4"/>
            <path d="M52 50l48-26 48 26z"/>
            <circle cx="100" cy="40" r="6"/><path d="M100 37v3l2 2"/>
            <path d="M20 56h160M24 56v62M176 56v62"/>
            <path d="M62 50v68M138 50v68"/>
            <path d="M74 60v58M126 60v58"/>
            <path d="M88 118V88h24v30M100 88v30"/>
            <rect x="32" y="66" width="12" height="14" rx="1"/><rect x="32" y="92" width="12" height="14" rx="1"/>
            <rect x="156" y="66" width="12" height="14" rx="1"/><rect x="156" y="92" width="12" height="14" rx="1"/>
            <path d="M14 118h172M10 124h180M6 130h188"/>',

        // A restaurant table: hanging lamp, plates, glass, fork and knife, steam
        'restaurants' => '
            <path d="M100 4v18"/><path d="M82 34c0-10 8-14 18-14s18 4 18 14z"/><path d="M96 38h8"/>
            <path d="M20 96h160M40 96l-8 38M160 96l8 38M60 96v20M140 96v20"/>
            <ellipse cx="78" cy="90" rx="22" ry="5"/><ellipse cx="78" cy="88" rx="13" ry="3"/>
            <path d="M70 76c-3-5 3-7 0-12M80 76c-3-5 3-7 0-12"/>
            <path d="M120 90V68h14v22M120 76h14"/>
            <path d="M150 64v26M146 64v8c0 3 8 3 8 0v-8M162 64c5 4 5 14 0 16v10"/>
            <path d="M38 64v26M34 64c0 8 8 8 8 0"/>',

        // A coastal castle with battlements, a gate and a palm tree
        'tourist-sites' => '
            <path d="M30 128V62h14v-8h8v8h10v-8h8v8h10v-8h8v8h14v66"/>
            <path d="M102 128V44h12v-8h8v8h8v-8h8v8h12v84"/>
            <path d="M58 128v-22c0-8 14-8 14 0v22"/>
            <rect x="40" y="76" width="8" height="10" rx="1"/><rect x="82" y="76" width="8" height="10" rx="1"/>
            <rect x="118" y="58" width="8" height="10" rx="1"/><rect x="118" y="84" width="8" height="10" rx="1"/>
            <path d="M8 128h184"/>
            <path d="M174 128c-4-26-2-46 4-62"/>
            <path d="M178 66c-10-6-22-4-28 4M178 66c4-10 14-14 22-12M178 66c-2-10-10-16-18-16M178 66c10 0 16 6 18 14"/>
            <path d="M12 136c10-4 20 4 30 0s20 4 30 0 20 4 30 0"/>',

        // A plane taking off over a terminal and control tower
        'airports' => '
            <path d="M40 58l96-34c10-4 22-2 24 4 2 6-6 12-16 16l-96 34-14-4z"/>
            <path d="M92 40l-20-26h-12l16 32M108 54l4 30h12l2-38"/>
            <path d="M44 66l-12-16h-8l8 20"/>
            <path d="M150 128V74M140 74h20l-4-14h-12zM144 60v-6h12v6"/>
            <path d="M20 128v-26h100v26M20 110h100M44 102v26M72 102v26M100 102v26"/>
            <path d="M6 128h188M16 136h20M52 136h20M88 136h20M124 136h20M160 136h20"/>',

        // A football pitch with a goal, ball, tree and sun
        'recreation' => '
            <circle cx="164" cy="26" r="12"/><path d="M164 6v-4M164 50v-4M184 26h4M140 26h4M178 12l3-3M150 40l-3 3M178 40l3 3M150 12l-3-3"/>
            <path d="M18 120V70h56v50M18 70l10 10h36l10-10M28 80v40M64 80v40"/>
            <path d="M28 90h36M28 100h36M28 110h36M38 80v40M46 80v40M54 80v40"/>
            <circle cx="112" cy="112" r="12"/><path d="M112 104l7 5-3 8h-8l-3-8z"/>
            <path d="M168 128v-30M168 98c-14 0-20-12-14-22 2-10 12-14 18-10 10-2 18 8 14 18 4 10-6 16-18 14z"/>
            <path d="M6 128h188M90 128c0-10 8-16 18-16"/>',


        // ---- Drawings for the type of place inside a university ----

        // Library: shelves of books and an open book
        'library' => '
            <path d="M14 20h112M14 56h112M14 92h112M14 20v100M126 20v100M8 120h124"/>
            <path d="M22 56V30M30 56V26M38 56V32M46 56V28M54 56V34M62 56V24M70 56V30"/>
            <path d="M80 56l8-26M92 56V28M100 56V32M108 56V26M116 56V30"/>
            <path d="M22 92V66M30 92V62M38 92V70M46 92V64M56 92l10-24M74 92V66M82 92V62M90 92V68M98 92V64M106 92V70M114 92V62"/>
            <path d="M140 108c10-6 20-6 26 0 6-6 16-6 26 0v-36c-10-6-20-6-26 0-6-6-16-6-26 0z"/>
            <path d="M166 72v36M146 80c6-2 12-2 16 0M146 88c6-2 12-2 16 0M170 80c6-2 12-2 16 0M170 88c6-2 12-2 16 0"/>',

        // Lecture hall: board with writing, lectern and rows of desks
        'lecture' => '
            <rect x="40" y="10" width="120" height="50" rx="3"/>
            <path d="M52 24h40M52 34h56M52 44h30M120 26l10 18 10-18"/>
            <path d="M20 60h12v30H20zM14 60h24"/>
            <path d="M40 88h40M44 88v16M76 88v16M120 88h40M124 88v16M156 88v16"/>
            <path d="M24 116h60M30 116v16M78 116v16M116 116h60M122 116v16M170 116v16"/>
            <circle cx="60" cy="80" r="5"/><circle cx="140" cy="80" r="5"/>',

        // Lab or engineering building: flask, gear and test tubes
        'lab' => '
            <path d="M54 14h24M60 14v34L34 108c-3 8 2 14 10 14h44c8 0 13-6 10-14L72 48V14"/>
            <path d="M42 92h48M52 104h4M66 98h4M60 110h4"/>
            <circle cx="142" cy="50" r="16"/><circle cx="142" cy="50" r="6"/>
            <path d="M138 26h8v8h-8zM138 66h8v8h-8zM118 46h8v8h-8zM158 46h8v8h-8zM124 30l6 6M154 64l6 6M160 30l-6 6M130 64l-6 6"/>
            <path d="M120 96h60M126 96v30M140 96v30M154 96v30M168 96v30M120 126h60"/>',

        // Innovation centre: light bulb over a laptop
        'innovation' => '
            <path d="M100 8c-18 0-30 14-28 30 1 10 8 16 12 22v8h32v-8c4-6 11-12 12-22 2-16-10-30-28-30z"/>
            <path d="M86 74h28M90 82h20M94 60l6-16 6 16"/>
            <path d="M60 18l-10-8M140 18l10-8M52 40H40M148 40h12"/>
            <rect x="52" y="94" width="96" height="30" rx="3"/>
            <path d="M38 124h124l-8 10H46z"/>
            <path d="M64 104h30M64 112h48"/>',

        // Amphitheatre: stage and curved rows of seats
        'amphitheatre' => '
            <path d="M70 120h60v-14H70z"/><path d="M84 106V92h32v14"/><path d="M92 92l8-8 8 8"/>
            <path d="M30 120c0-34 32-58 70-58s70 24 70 58"/>
            <path d="M12 124c0-46 40-80 88-80s88 34 88 80"/>
            <path d="M48 122c0-24 24-42 52-42s52 18 52 42"/>
            <path d="M6 130h188"/>',

        // Dining hall or cafeteria: tray with plate of food, bowl, cup and cutlery
        'dining' => '
            <rect x="18" y="58" width="164" height="70" rx="10"/>
            <circle cx="72" cy="94" r="24"/><circle cx="72" cy="94" r="15"/>
            <path d="M64 92c4-4 12-4 16 0M66 98h12"/>
            <path d="M116 86h40c0 14-8 22-20 22s-20-8-20-22z"/>
            <path d="M128 78c-3-5 3-7 0-12M140 78c-3-5 3-7 0-12"/>
            <path d="M34 72v40M30 72v10c0 3 8 3 8 0V72"/>
            <path d="M166 72v40M166 72c5 4 5 14 0 16"/>
            <path d="M60 40c-3-6 3-9 0-16M72 40c-3-6 3-9 0-16M84 40c-3-6 3-9 0-16"/>',

        // Student housing: hostel block with many windows, door and a tree
        'housing' => '
            <path d="M24 128V40h100v88M18 40h112L74 14z"/>
            <rect x="36" y="52" width="16" height="14"/><rect x="66" y="52" width="16" height="14"/><rect x="96" y="52" width="16" height="14"/>
            <rect x="36" y="76" width="16" height="14"/><rect x="66" y="76" width="16" height="14"/><rect x="96" y="76" width="16" height="14"/>
            <rect x="36" y="100" width="16" height="14"/><rect x="96" y="100" width="16" height="14"/>
            <path d="M66 128v-24h16v24"/>
            <path d="M160 128v-34M160 94c-16 0-22-14-16-24 2-12 14-16 20-12 12-2 20 10 16 20 4 12-6 18-20 16z"/>
            <path d="M6 128h188"/>',

        // Gym or sports: dumbbell, basketball hoop and ball
        'sports' => '
            <path d="M20 108h56M28 96v24M36 92v32M60 92v32M68 96v24"/>
            <path d="M120 128V30M120 30h40M140 30v28h20V30"/>
            <path d="M144 58l3 18h10l3-18M147 66h10"/>
            <circle cx="166" cy="104" r="16"/><path d="M150 104h32M166 88v32M155 92c6 8 6 16 0 24M177 92c-6 8-6 16 0 24"/>
            <path d="M6 128h188"/>',
    ];

    if (!isset($art[$group])) {
        return '';
    }
    return '<svg class="category-art" viewBox="0 0 200 140" aria-hidden="true" focusable="false"'
         . ' fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">'
         . $art[$group] . '</svg>';
}

/**
 * Which drawing suits a venue that has no photo.
 * Venues inside a university get a drawing for their type of place (same rules
 * as artFor() in js/search.js); everything else gets its group's drawing.
 * $v is one venue from getExploreVenues().
 */
function venueArtKey(array $v): string
{
    if (($v['group'] ?? '') === 'universities') {
        $byName = [
            '/librar/i'                             => 'library',
            '/amphithe|auditorium/i'                => 'amphitheatre',
            '/hous|hostel|residen|dorm/i'           => 'housing',
            '/cafeteria|canteen|dining|food|caf/i'  => 'dining',
            '/gym|sport|field|court|pool|stadium/i' => 'sports',
            '/innovation|hive|entrepreneur|incubat/i' => 'innovation',
            '/engineer|stem|science|lab/i'          => 'lab',
            '/lecture|classroom|teaching/i'         => 'lecture',
        ];
        // Check the venue name against each pattern; the first match decides the drawing.
        foreach ($byName as $pattern => $key) {
            if (preg_match($pattern, (string) $v['name'])) {
                return $key;
            }
        }
        $byCategory = ['academic' => 'lecture', 'dining' => 'dining', 'sports' => 'sports', 'residence' => 'housing'];
        $cat = strtolower((string) ($v['category'] ?? ''));
        if (isset($byCategory[$cat])) {
            return $byCategory[$cat];
        }
    }
    return (string) ($v['group'] ?? '');
}

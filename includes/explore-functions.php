<?php
/**
 * EXPLORE PAGE DATA (Josh)
 * Collects what the Explore page needs about each venue.
 * Kept in its own file so Member 4's includes/functions.php stays untouched.
 */
require_once __DIR__ . '/functions.php';

// function_exists() check stops "cannot redeclare function" errors if loaded twice.
if (!function_exists('getExploreVenues')) {

    /**
     * Find the photo for a venue. Looked up in this order:
     *  1. a path saved in the database (venue_content.hero_image)
     *  2. a file named after the venue straight inside assets/venues/
     *     e.g. assets/venues/takoradi-airport.webp
     *  3. any image inside assets/venues/<slug>/ (a file starting with "hero" wins)
     * Returns '' when the venue has no photo.
     */
    function venueImagePath(string $slug, ?string $dbPath = null): string
    {
        $root = dirname(__DIR__);

        // 1. Saved in the database
        if ($dbPath && is_file($root . '/' . $dbPath)) {
            return $dbPath;
        }

        // 2. Named after the venue, directly in assets/venues/
        foreach (['webp', 'avif', 'jpg', 'jpeg', 'png'] as $ext) {
            if (is_file($root . '/assets/venues/' . $slug . '.' . $ext)) {
                return 'assets/venues/' . $slug . '.' . $ext;
            }
        }

        // 3. Inside a folder named after the venue
        $folder = $root . '/assets/venues/' . $slug;
        $found  = [];
        foreach (['webp', 'avif', 'jpg', 'jpeg', 'png'] as $ext) {
            foreach (glob($folder . '/*.' . $ext) ?: [] as $file) {
                $found[] = basename($file);
            }
        }
        if (!$found) {
            return '';
        }
        sort($found);
        foreach ($found as $name) {
            if (stripos($name, 'hero') === 0) {
                return 'assets/venues/' . $slug . '/' . $name;
            }
        }
        return 'assets/venues/' . $slug . '/' . $found[0];
    }

    /** Which of the 5 Explore groups a category belongs to (lookup table: category slug => group). */
    function exploreGroupForCategory(?string $slug): string
    {
        $map = [
            'academic'   => 'universities',
            'dining'     => 'universities',
            'sports'     => 'universities',
            'residence'  => 'universities',
            'campus'     => 'universities',
            'restaurant' => 'restaurants',
            'heritage'   => 'tourist-sites',
            'recreation' => 'recreation',
            'airports'   => 'airports',
        ];
        return $map[$slug ?? ''] ?? 'other';
    }

    /** All venues for the Explore page, with three-state feature statuses and a photo. */
    function getExploreVenues(): array
    {
        // DATABASE: start from every active venue (getAllVenues in functions.php), sorted by name.
        $db     = getDB();
        $venues = getAllVenues(['sort' => 'name']);

        // Region and prototype email (columns added in migration-explore-2.sql).
        $extra = [];
        foreach ($db->query('SELECT id, region, contact_email, image FROM venues') as $row) {
            $extra[(int) $row['id']] = $row;
        }

        // Photo paths saved in venue_content (table from migration-explore-3.sql).
        $contentImages = [];
        try {
            foreach ($db->query('SELECT venue_id, hero_image FROM venue_content') as $row) {
                $contentImages[(int) $row['venue_id']] = $row['hero_image'];
            }
        } catch (PDOException $e) {
            // The table does not exist yet: venues simply have no saved photo path.
        }

        // Status of every feature for every venue: available / unavailable / unknown.
        $statuses = [];
        $sql = 'SELECT vf.venue_id, f.feature_key, vf.status
                  FROM venue_features vf
                  JOIN features f ON f.id = vf.feature_id';
        foreach ($db->query($sql) as $row) {
            $statuses[(int) $row['venue_id']][$row['feature_key']] = $row['status'];
        }

        // Build one simple array per venue. explore.php turns this into JSON
        // so js/search.js can search and filter it in the browser.
        $result = [];
        foreach ($venues as $v) {
            $id = (int) $v['id'];
            $result[] = [
                'id'          => $id,
                'name'        => $v['name'],
                'slug'        => $v['slug'],
                'parentId'    => $v['parent_id'] !== null ? (int) $v['parent_id'] : null,
                'parentVenue' => $v['parent_name'] ?? '',
                'group'       => exploreGroupForCategory($v['category_slug'] ?? null),
                'category'    => $v['category_name'] ?? '',
                'location'    => $v['city'],
                'region'      => $extra[$id]['region'] ?? '',
                'email'       => $extra[$id]['contact_email'] ?? '',
                'image' => venueImagePath(
    $v['slug'],
    $contentImages[$id] ?? $extra[$id]['image'] ?? null
),
                'score'       => $v['accessibility_score'],
                'rating'      => $v['avg_rating'],
                'reviewCount' => $v['review_count'],
                'features'    => $statuses[$id] ?? [],
            ];
        }
        return $result;
    }
}
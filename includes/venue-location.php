<?php
/**
 * VENUE LOCATION
 * Where a venue is on the map and how to get directions to it.
 * A venue without its own coordinates uses its parent's (e.g. the campus).
 */

/**
 * @param array $venue      a row from getAllVenues()
 * @param array $allVenues  every row from getAllVenues() (to find the parent)
 * @return array lat, lng (null when unknown), usesParent, parentName,
 *               directionsUrl, mapEmbedUrl, mapLargeUrl
 */
function venueLocation(array $venue, array $allVenues): array
{
    // Find the parent venue (e.g. the campus a building belongs to) in the list.
    $parent = null;
    if ($venue['parent_id'] !== null) {
        foreach ($allVenues as $row) {
            if ((int) $row['id'] === (int) $venue['parent_id']) {
                $parent = $row;
                break;
            }
        }
    }

    $lat = $lng = null;
    $usesParent = false;
    if ($venue['latitude'] !== null && $venue['longitude'] !== null) {
        [$lat, $lng] = [(float) $venue['latitude'], (float) $venue['longitude']];
    } elseif ($parent && $parent['latitude'] !== null && $parent['longitude'] !== null) {
        [$lat, $lng] = [(float) $parent['latitude'], (float) $parent['longitude']];
        $usesParent = true;
    }

    // We have coordinates: build links for Google Maps directions and the OpenStreetMap map.
    // bbox = the small rectangle of map shown around the venue.
    if ($lat !== null) {
        $bbox = implode(',', [$lng - 0.006, $lat - 0.004, $lng + 0.006, $lat + 0.004]);
        return [
            'lat'           => $lat,
            'lng'           => $lng,
            'usesParent'    => $usesParent,
            'parentName'    => $parent['name'] ?? '',
            'directionsUrl' => 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng),
            'mapEmbedUrl'   => 'https://www.openstreetmap.org/export/embed.html?bbox=' . rawurlencode($bbox)
                             . '&layer=mapnik&marker=' . rawurlencode($lat . ',' . $lng),
            'mapLargeUrl'   => 'https://www.openstreetmap.org/?mlat=' . $lat . '&mlon=' . $lng . '#map=17/' . $lat . '/' . $lng,
        ];
    }

    // No coordinates: fall back to a Google Maps search by name and address.
    $query = $venue['name'] . ', ' . ($venue['address'] ?? '') . ', ' . $venue['city'];
    return [
        'lat'           => null,
        'lng'           => null,
        'usesParent'    => false,
        'parentName'    => $parent['name'] ?? '',
        'directionsUrl' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query),
        'mapEmbedUrl'   => '',
        'mapLargeUrl'   => '',
    ];
}

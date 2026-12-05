USE accessable;

-- =====================================================================
-- Restaurants: keep the 9 that have photos and TikTok videos, hide the
-- rest, and add Kempinski, Mövenpick and Polo Beach Club.
--
-- BACK UP FIRST: phpMyAdmin > accessable > Export > Go.
--
-- Venues are HIDDEN (is_active = 0), not deleted, so their reviews,
-- favourites and reports stay safe. To bring one back:
--   UPDATE venues SET is_active = 1 WHERE slug = 'the-buka-restaurant';
--
-- Safe to run more than once. The check table at the bottom lists every
-- restaurant and whether it is shown.
-- =====================================================================

SET @cat := (SELECT id FROM categories WHERE slug = 'restaurant' LIMIT 1);

-- ---------- The 9 to keep ----------
CREATE TEMPORARY TABLE keep_restaurants (slug VARCHAR(170) PRIMARY KEY);
INSERT INTO keep_restaurants VALUES
('bella-afrik'), ('bistro-22'), ('labadi-beach-hotel-restaurant'), ('pomona'),
('rose-garden-restaurant'), ('santoku-restaurant-bar'), ('skybar-25'),
('starbites-east-legon'), ('the-vine-lounge'),
-- the three new ones
('kempinski-hotel-gold-coast-city'), ('movenpick-ambassador-hotel-accra'), ('polo-beach-club');

-- Hide every other restaurant
UPDATE venues v
LEFT JOIN keep_restaurants k ON k.slug = v.slug
SET v.is_active = IF(k.slug IS NULL, 0, 1)
WHERE v.category_id = @cat;

-- ---------- Add the three new restaurants ----------
-- Coordinates are approximate. Hours are SAMPLE data (Polo Beach Club's
-- are from its own posts: Tue-Thu 11am-11pm, Fri-Sun 11am till late).
INSERT IGNORE INTO venues
  (name, slug, category_id, description, address, city, region, latitude, longitude, opening_hours, is_active)
VALUES
('Kempinski Hotel Gold Coast City', 'kempinski-hotel-gold-coast-city', @cat,
 'Five-star hotel in central Accra whose restaurants include Asana Bar & Kitchen, known for modern Ghanaian cooking, and a popular breakfast buffet.',
 'Gamel Abdul Nasser Avenue, Ministries', 'Accra', 'Greater Accra', 5.5571000, -0.1983000,
 'Mon-Sun 06:30-23:00', 1),
('Mövenpick Ambassador Hotel Accra', 'movenpick-ambassador-hotel-accra', @cat,
 'Five-star hotel in Ridge, home to The Phoenix restaurant and its well-known breakfast and lunch buffets.',
 'Independence Avenue, Ridge', 'Accra', 'Greater Accra', 5.5600000, -0.1990000,
 'Mon-Sun 06:00-23:00', 1),
('Polo Beach Club', 'polo-beach-club', @cat,
 'Beachfront restaurant and lounge on Labadi Beach with seafood, cocktails and direct beach access. Free entry except on ticketed event days.',
 'La Beach Road, Labadi', 'Accra', 'Greater Accra', 5.5590000, -0.1450000,
 'Mon closed; Tue-Thu 11:00-23:00; Fri-Sun 11:00-04:00', 1);

-- Prototype contact emails (.example can never be delivered)
UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL
  AND slug IN ('kempinski-hotel-gold-coast-city', 'movenpick-ambassador-hotel-accra', 'polo-beach-club');

-- Every feature starts as Unknown
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown'
FROM venues v CROSS JOIN features f
WHERE v.slug IN ('kempinski-hotel-gold-coast-city', 'movenpick-ambassador-hotel-accra', 'polo-beach-club');

-- DEMONSTRATION feature data (not verified)
CREATE TEMPORARY TABLE demo (slug VARCHAR(170), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO demo VALUES
('kempinski-hotel-gold-coast-city','wheelchairEntrance','available'),
('kempinski-hotel-gold-coast-city','ramps','available'),
('kempinski-hotel-gold-coast-city','elevator','available'),
('kempinski-hotel-gold-coast-city','accessibleToilet','available'),
('kempinski-hotel-gold-coast-city','parking','available'),
('kempinski-hotel-gold-coast-city','wideDoors','available'),
('kempinski-hotel-gold-coast-city','tactileGuidance','unavailable'),
('movenpick-ambassador-hotel-accra','wheelchairEntrance','available'),
('movenpick-ambassador-hotel-accra','ramps','available'),
('movenpick-ambassador-hotel-accra','elevator','available'),
('movenpick-ambassador-hotel-accra','accessibleToilet','available'),
('movenpick-ambassador-hotel-accra','parking','available'),
('movenpick-ambassador-hotel-accra','brailleSignage','unavailable'),
('polo-beach-club','wheelchairEntrance','available'),
('polo-beach-club','parking','available'),
('polo-beach-club','accessibleToilet','unavailable'),
('polo-beach-club','ramps','unavailable');

UPDATE venue_features vf
JOIN venues v   ON v.id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN demo d     ON d.slug = v.slug AND d.fkey = f.feature_key
SET vf.status = d.status, vf.notes = 'Demonstration data, not verified';

DROP TEMPORARY TABLE demo;

-- ---------- Page content, photo and TikTok ----------
-- Photos: save a still from each TikTok video (the way the other 9 were
-- done) into assets/venues/ with these exact names:
--   kempinski-hotel-gold-coast-city.jpg
--   movenpick-ambassador-hotel-accra.jpg
--   polo-beach-club.jpg
INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit, tiktok_url)
SELECT id,
 'Kempinski Hotel Gold Coast City opened in 2015 in the Ministries area of central Accra, close to the Independence Arch and the National Theatre. Its restaurants include Asana Bar & Kitchen, which serves a modern take on Ghanaian dishes, alongside an all-day restaurant known for its breakfast buffet, a bakery café and poolside dining.',
 'Modern Ghanaian dishes at Asana, international buffet breakfast, grills, pastries from the bakery café, cocktails and poolside dining',
 'assets/venues/kempinski-hotel-gold-coast-city.jpg',
 'Photo: TikTok (@_tryphosa)',
 'https://www.tiktok.com/@_tryphosa/video/7513247624539950342'
FROM venues WHERE slug = 'kempinski-hotel-gold-coast-city'
ON DUPLICATE KEY UPDATE history = VALUES(history), offerings = VALUES(offerings),
  hero_image = VALUES(hero_image), hero_credit = VALUES(hero_credit), tiktok_url = VALUES(tiktok_url);

INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit, tiktok_url)
SELECT id,
 'Mövenpick Ambassador Hotel Accra stands on the site of the historic Ambassador Hotel, which was built for Ghana''s independence celebrations in 1957. The new hotel opened in 2011 on Independence Avenue in Ridge, surrounded by gardens. Its main restaurant, The Phoenix, was relaunched with a new menu and is popular for its daily breakfast and lunch buffets, and the hotel also hosts weekly movie nights.',
 'Breakfast and lunch buffets at The Phoenix, international and Ghanaian dishes and drinks by the pool',
 'assets/venues/movenpick-ambassador-hotel-accra.jpg',
 'Photo: TikTok (@gh.bucketlist)',
 'https://www.tiktok.com/@gh.bucketlist/video/7401608488972979461'
FROM venues WHERE slug = 'movenpick-ambassador-hotel-accra'
ON DUPLICATE KEY UPDATE history = VALUES(history), offerings = VALUES(offerings),
  hero_image = VALUES(hero_image), hero_credit = VALUES(hero_credit), tiktok_url = VALUES(tiktok_url);

INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit, tiktok_url)
SELECT id,
 'Polo Beach Club is a beachfront restaurant and lounge on Labadi Beach in Accra. Guests can eat by the pool or walk straight onto the sand. Entry is free on normal days, with tickets only for special events. It is known for seafood, creative cocktails and lively weekend nights that run late.',
 'Seafood platters, grilled prawns and grouper, kelewele, desserts, cocktails, a pool and direct beach access',
 'assets/venues/polo-beach-club.jpg',
 'Photo: TikTok (@zubzz.com)',
 'https://www.tiktok.com/@zubzz.com/video/7220053544164986118'
FROM venues WHERE slug = 'polo-beach-club'
ON DUPLICATE KEY UPDATE history = VALUES(history), offerings = VALUES(offerings),
  hero_image = VALUES(hero_image), hero_credit = VALUES(hero_credit), tiktok_url = VALUES(tiktok_url);

DROP TEMPORARY TABLE keep_restaurants;

-- ---------- Check: every restaurant and whether it is shown ----------
SELECT v.name,
       IF(v.is_active = 1, 'shown', 'hidden') AS state,
       IF(vc.tiktok_url IS NULL OR vc.tiktok_url = '', 'no', 'yes') AS has_tiktok,
       COALESCE(SUM(CASE WHEN vf.status = 'available' THEN f.weight END), 0) AS score
FROM venues v
LEFT JOIN venue_content vc ON vc.venue_id = v.id
LEFT JOIN venue_features vf ON vf.venue_id = v.id
LEFT JOIN features f ON f.id = vf.feature_id
WHERE v.category_id = @cat
GROUP BY v.id, v.name, v.is_active, vc.tiktok_url
ORDER BY v.is_active DESC, v.name;

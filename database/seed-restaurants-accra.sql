USE accessable;

-- Greater Accra restaurants. Run AFTER seed-tourist-sites.sql.
SET @cat := (SELECT id FROM categories WHERE slug = 'restaurant' LIMIT 1);

INSERT IGNORE INTO venues (name, slug, category_id, description, address, city, region, is_active) VALUES
('The Buka Restaurant', 'the-buka-restaurant', @cat, 'Popular restaurant serving Ghanaian and Nigerian dishes, known as a busy lunch spot.', 'Osu', 'Accra', 'Greater Accra', 1),
('Santoku Restaurant & Bar', 'santoku-restaurant-bar', @cat, 'Japanese restaurant and bar in Airport Residential, often listed among Accra''s best.', 'Airport Residential Area', 'Accra', 'Greater Accra', 1),
('La Chaumiere', 'la-chaumiere', @cat, 'Well-known restaurant in Airport Residential.', 'Airport Residential Area', 'Accra', 'Greater Accra', 1),
('Il Cavaliere Pazzo', 'il-cavaliere-pazzo', @cat, 'Italian restaurant in Airport Residential overlooking the Polo Club.', 'Airport Residential Area', 'Accra', 'Greater Accra', 1),
('Bistro 22', 'bistro-22', @cat, 'Popular restaurant in Labone, winner of the Ghana Tourism Authority restaurant of the year.', 'Labone', 'Accra', 'Greater Accra', 1),
('Captain Hook''s Restaurant', 'captain-hooks-restaurant', @cat, 'Seafood restaurant in Cantonments near the Goethe-Institut.', 'Cantonments, near the Goethe-Institut', 'Accra', 'Greater Accra', 1),
('Le Magellan Restaurant', 'le-magellan-restaurant', @cat, 'Restaurant blending European and African cooking.', 'Accra', 'Accra', 'Greater Accra', 1),
('Bella Afrik', 'bella-afrik', @cat, 'Italian restaurant, recently relocated to Presidential Drive.', 'Presidential Drive', 'Accra', 'Greater Accra', 1),
('Maquis Tante Marie', 'maquis-tante-marie', @cat, 'Restaurant with an original Labone branch and a branch at Accra Mall.', 'Labone', 'Accra', 'Greater Accra', 1),
('Chez Afrique', 'chez-afrique', @cat, 'Restaurant known for live bands, including highlife musicians.', 'Accra', 'Accra', 'Greater Accra', 1),
('Katawodieso', 'katawodieso', @cat, 'Ghanaian restaurant listed among Accra''s best for local food.', 'Accra', 'Accra', 'Greater Accra', 1),
('The Vine Lounge', 'the-vine-lounge', @cat, 'Restaurant inside the Best Western Premier Accra hotel.', 'Best Western Premier Accra, Airport Residential', 'Accra', 'Greater Accra', 1),
('XO Restaurant & Cocktail Bar', 'xo-restaurant-cocktail-bar', @cat, 'Restaurant and cocktail bar in Accra.', 'Accra', 'Accra', 'Greater Accra', 1),
('Green Eats Salad Bar', 'green-eats-salad-bar', @cat, 'Salad bar near Osu Ako Adjei Park, described as Accra''s first fully stocked salad bar.', 'Osu, near Osu Ako Adjei Park', 'Accra', 'Greater Accra', 1),
('Starbites East Legon', 'starbites-east-legon', @cat, 'African, international and contemporary restaurant in East Legon.', 'East Legon', 'Accra', 'Greater Accra', 1),
('Papa''s Pizza Ghana', 'papas-pizza-ghana', @cat, 'Pizza restaurant in Accra.', 'Accra', 'Accra', 'Greater Accra', 1),
('The Living Room Restaurant', 'the-living-room-restaurant', @cat, 'African restaurant in Accra.', 'Accra', 'Accra', 'Greater Accra', 1),
('Le Tandem', 'le-tandem', @cat, 'Restaurant in a quiet East Cantonments location, popular with diplomats and officials.', 'East Cantonments', 'Accra', 'Greater Accra', 1),
('Mamma Mia', 'mamma-mia', @cat, 'Restaurant recommended by Time Out Accra.', 'Accra', 'Accra', 'Greater Accra', 1),
('Azmera Restaurant', 'azmera-restaurant', @cat, 'Popular restaurant in Accra.', 'Accra', 'Accra', 'Greater Accra', 1),
('Restaurant Chez Clarisse Mama Africa', 'chez-clarisse-mama-africa', @cat, 'African restaurant in Accra.', 'Accra', 'Accra', 'Greater Accra', 1),
('Le Petit Oiseau', 'le-petit-oiseau', @cat, 'Stylish restaurant in Osu.', 'Osu', 'Accra', 'Greater Accra', 1),
('Big Joseph T', 'big-joseph-t', @cat, 'All-day sports-focused chop bar in Airport Residential, also with an East Legon branch.', 'Airport Residential Area', 'Accra', 'Greater Accra', 1),
('Skybar 25 Restaurant & Bar', 'skybar-25', @cat, 'Rooftop restaurant and bar with views over the city and the airport.', 'Accra', 'Accra', 'Greater Accra', 1),
('Planet Kebab', 'planet-kebab', @cat, 'Kebab restaurant on Oxford Street, Osu.', 'Oxford Street, Osu', 'Accra', 'Greater Accra', 1),
('Pomona', 'pomona', @cat, 'Italian restaurant in Osu.', 'Osu', 'Accra', 'Greater Accra', 1),
('Labadi Beach Hotel Restaurant', 'labadi-beach-hotel-restaurant', @cat, 'Restaurant at the Labadi Beach Hotel.', 'Labadi Beach Hotel', 'Accra', 'Greater Accra', 1),
('Rhapsody''s', 'rhapsodys', @cat, 'International restaurant in Airport Residential, known for smoothies and salads.', 'Airport Residential Area', 'Accra', 'Greater Accra', 1),
('Branche', 'branche', @cat, 'International restaurant in Airport Residential.', 'Airport Residential Area', 'Accra', 'Greater Accra', 1);

-- Prototype contact emails (.example can never be delivered)
UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL;

-- Every feature starts as Unknown
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown' FROM venues v CROSS JOIN features f WHERE v.category_id = @cat;

-- DEMONSTRATION feature data (not verified), set by "tier"
CREATE TEMPORARY TABLE tier_of (slug VARCHAR(170), tier CHAR(1));
INSERT INTO tier_of VALUES
('santoku-restaurant-bar','A'),('la-chaumiere','A'),('il-cavaliere-pazzo','A'),('labadi-beach-hotel-restaurant','A'),('the-vine-lounge','A'),
('the-buka-restaurant','B'),('bistro-22','B'),('captain-hooks-restaurant','B'),('le-magellan-restaurant','B'),('starbites-east-legon','B'),('rhapsodys','B'),('branche','B'),
('bella-afrik','C'),('maquis-tante-marie','C'),('le-tandem','C'),('papas-pizza-ghana','C'),('the-living-room-restaurant','C'),('xo-restaurant-cocktail-bar','C'),('green-eats-salad-bar','C'),
('chez-afrique','D'),('katawodieso','D'),('planet-kebab','D'),('big-joseph-t','D'),('le-petit-oiseau','D'),
('azmera-restaurant','E'),('chez-clarisse-mama-africa','E'),('skybar-25','E');

CREATE TEMPORARY TABLE tier_features (tier CHAR(1), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO tier_features VALUES
('A','wheelchairEntrance','available'),('A','ramps','available'),('A','accessibleToilet','available'),('A','parking','available'),('A','wideDoors','available'),('A','elevator','unavailable'),
('B','wheelchairEntrance','available'),('B','ramps','available'),('B','parking','available'),('B','accessibleToilet','unavailable'),
('C','wheelchairEntrance','available'),('C','parking','available'),('C','ramps','unavailable'),('C','accessibleToilet','unavailable'),
('D','parking','available'),('D','wheelchairEntrance','unavailable'),('D','ramps','unavailable'),
('E','wheelchairEntrance','available'),('E','accessibleToilet','available');

UPDATE venue_features vf
JOIN venues v ON v.id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN tier_of t ON t.slug = v.slug
JOIN tier_features tf ON tf.tier = t.tier AND tf.fkey = f.feature_key
SET vf.status = tf.status, vf.notes = 'Demonstration data, not verified';

DROP TEMPORARY TABLE tier_of;
DROP TEMPORARY TABLE tier_features;
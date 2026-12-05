USE accessable;

-- Restaurants outside Greater Accra. Run AFTER seed-restaurants-accra.sql.
SET @cat := (SELECT id FROM categories WHERE slug = 'restaurant' LIMIT 1);

INSERT IGNORE INTO venues (name, slug, category_id, description, address, city, region, website, is_active) VALUES
('Noble House', 'noble-house-kumasi', @cat, 'Chinese and Indian restaurant in Kumasi.', 'Georgia K Kusi Avenue', 'Kumasi', 'Ashanti', 'http://www.noblehouseghana.com/', 1),
('Moti Mahal', 'moti-mahal', @cat, 'Formal Indian restaurant, one of the best-loved in Kumasi.', 'Kumasi', 'Kumasi', 'Ashanti', NULL, 1),
('Casa Restaurant', 'casa-restaurant-kumasi', @cat, 'Restaurant in Kumasi.', '213 Ofori Kuragu Avenue', 'Kumasi', 'Ashanti', 'https://www.casaashanti.com/', 1),
('Tiawaah Restaurant', 'tiawaah-restaurant', @cat, 'Ghanaian restaurant in Adum, Kumasi.', 'Adum', 'Kumasi', 'Ashanti', NULL, 1),
('Kentish Kitchen', 'kentish-kitchen', @cat, 'Ghanaian restaurant near the Kejetia Circle.', 'Kejetia Circle area', 'Kumasi', 'Ashanti', NULL, 1),
('Pizzaman Chickenman', 'pizzaman-chickenman', @cat, 'Casual restaurant in Kumasi, listed in a 2026 top five guide.', 'Kumasi', 'Kumasi', 'Ashanti', NULL, 1),
('Lemon Lounge', 'lemon-lounge', @cat, 'Restaurant and bar serving African and continental dishes and pizza in Cape Coast.', 'Commercial Street', 'Cape Coast', 'Central', 'https://www.lemonlounge.vip/', 1),
('Junction Lounge', 'junction-lounge', @cat, 'Restaurant in Cape Coast.', 'Nana Mbra IV Avenue', 'Cape Coast', 'Central', NULL, 1),
('Becky Kay Restaurant and Bar', 'becky-kay-restaurant-bar', @cat, 'Restaurant and bar in Cape Coast.', 'Cape Coast', 'Cape Coast', 'Central', NULL, 1),
('Castle Beach Restaurant', 'castle-beach-restaurant', @cat, 'Restaurant near Cape Coast Castle, popular with tourists.', 'Near Cape Coast Castle', 'Cape Coast', 'Central', NULL, 1),
('Gramsddel J', 'gramsddel-j', @cat, 'Popular local restaurant in Elmina for visiting tourists and business travellers.', 'Elmina', 'Elmina', 'Central', NULL, 1),
('Captain Hook''s Takoradi', 'captain-hooks-takoradi', @cat, 'Seafood restaurant in Takoradi.', 'Takoradi', 'Takoradi', 'Western', NULL, 1),
('The Gold Coast Restaurant & Cocktail Bar', 'the-gold-coast-restaurant', @cat, 'Restaurant and cocktail bar in the Western Region.', 'Takoradi', 'Takoradi', 'Western', NULL, 1),
('God Is Love Chop Bar', 'god-is-love-chop-bar', @cat, 'Chop bar serving traditional Ghanaian food in Takoradi.', 'Cape Coast-Takoradi Road', 'Takoradi', 'Western', NULL, 1),
('Asempa African Hut Restaurant', 'asempa-african-hut', @cat, 'African restaurant at the Kwame Nkrumah Roundabout in Takoradi.', 'Kwame Nkrumah Roundabout, opposite the AGIP filling station', 'Takoradi', 'Western', NULL, 1),
('Oasis Lounge Bar and Restaurant', 'oasis-lounge-tamale', @cat, 'African restaurant and bar in Tamale.', 'Tamale', 'Tamale', 'Northern', NULL, 1),
('Wooden Bakery & Coffee Shop', 'wooden-bakery-coffee-shop', @cat, 'Bakery and coffee shop in Tamale known for its coffee.', 'Tamale', 'Tamale', 'Northern', NULL, 1),
('Crest Restaurant', 'crest-restaurant-tamale', @cat, 'Hilltop restaurant in Tamale with rooftop views and curry dishes.', 'Tamale', 'Tamale', 'Northern', NULL, 1),
('Linda Dor Restaurant', 'linda-dor-restaurant', @cat, 'Restaurant at Linda Dor Plaza in Koforidua.', 'N. O. Hwedie Street, Linda Dor Plaza', 'Koforidua', 'Eastern', NULL, 1),
('Peduase Chop House', 'peduase-chop-house', @cat, 'Chop house in the Eastern Region.', 'Peduase', 'Peduase', 'Eastern', NULL, 1);

-- Prototype contact emails (.example can never be delivered)
UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL;

-- Every feature starts as Unknown
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown' FROM venues v CROSS JOIN features f WHERE v.category_id = @cat;

-- DEMONSTRATION feature data (not verified), set by "tier"
CREATE TEMPORARY TABLE tier_of (slug VARCHAR(170), tier CHAR(1));
INSERT INTO tier_of VALUES
('noble-house-kumasi','A'),('moti-mahal','A'),
('casa-restaurant-kumasi','B'),('lemon-lounge','B'),('captain-hooks-takoradi','B'),('oasis-lounge-tamale','B'),('linda-dor-restaurant','B'),
('pizzaman-chickenman','C'),('junction-lounge','C'),('castle-beach-restaurant','C'),('the-gold-coast-restaurant','C'),('crest-restaurant-tamale','C'),('wooden-bakery-coffee-shop','C'),
('tiawaah-restaurant','D'),('kentish-kitchen','D'),('god-is-love-chop-bar','D'),('asempa-african-hut','D'),('gramsddel-j','D'),
('becky-kay-restaurant-bar','E'),('peduase-chop-house','E');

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
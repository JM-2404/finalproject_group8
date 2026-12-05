USE accessable;

-- Recreation venues in Ghana. Run AFTER seed-airports-demo-features.sql.
SET @cat := (SELECT id FROM categories WHERE slug = 'recreation' LIMIT 1);

INSERT IGNORE INTO venues (name, slug, category_id, description, address, city, region, website, is_active) VALUES
('Bliss Family Entertainment', 'bliss-family-entertainment', @cat,
 'Large indoor and outdoor family activity centre at the Aviation Social Centre.',
 'Aviation Social Centre, Airport Bypass Road', 'Accra', 'Greater Accra', 'https://blissfamilyentertainment.com', 1),
('Lakeside Marina Park', 'lakeside-marina-park', @cat,
 'Recreational park around Lake Kalmoni at Lakeside Estates, open since 2003.',
 'Lake Kalmoni, Lakeside Estates', 'Accra', 'Greater Accra', NULL, 1),
('Legon Botanical Gardens and Playground', 'legon-botanical-gardens-playground', @cat,
 'Outdoor garden and playground in Accra, known as a popular outdoor recreational space.',
 'Legon Botanical Gardens and Playground', 'Accra', 'Greater Accra', NULL, 1),
('Efua Sutherland Children''s Park', 'efua-sutherland-childrens-park', @cat,
 'Public children''s park opposite the National Theatre in Accra.',
 'Opposite the National Theatre, West Ridge', 'Accra', 'Greater Accra', NULL, 1),
('Accra Leisure and Recreational Park (Geese Park)', 'accra-leisure-recreational-park', @cat,
 'Park near Osu Castle with a children''s playground, mini zoo and event centre, commissioned in January 2025.',
 'Adjacent to Asomdwee Park, near Osu Castle', 'Accra', 'Greater Accra', NULL, 1),
('Rufus Green Parks', 'rufus-green-parks', @cat,
 'Park on 20 acres of green space in Ashiyie, off Dodowa Road.',
 'Ashiyie, off Dodowa Road', 'Accra', 'Greater Accra', NULL, 1),
('Splash & Play Ghana', 'splash-and-play-ghana', @cat,
 'Leisure park in Ashiyie, off Dodowa Road, near Adenta.',
 'Ashiyie, off Dodowa Road, near Adenta', 'Accra', 'Greater Accra', NULL, 1),
('Rattray Park', 'rattray-park', @cat,
 'Recreational and amusement park in Kumasi with an artificial lake, a dancing fountain, a children''s playground and an outdoor gym.',
 'Rattray Park, Kumasi', 'Kumasi', 'Ashanti', 'http://rattrayparkkumasi.com/', 1);

-- Prototype contact emails (.example can never be delivered)
UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL;

-- Every feature starts as Unknown
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown' FROM venues v CROSS JOIN features f WHERE v.category_id = @cat;

-- DEMONSTRATION feature data (not verified), set from a small temporary table
CREATE TEMPORARY TABLE demo (slug VARCHAR(170), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO demo VALUES
('bliss-family-entertainment','wheelchairEntrance','available'),
('bliss-family-entertainment','ramps','available'),
('bliss-family-entertainment','accessibleToilet','available'),
('bliss-family-entertainment','parking','available'),
('bliss-family-entertainment','wideDoors','available'),
('bliss-family-entertainment','elevator','unavailable'),
('rattray-park','wheelchairEntrance','available'),
('rattray-park','ramps','available'),
('rattray-park','accessibleToilet','available'),
('rattray-park','parking','available'),
('accra-leisure-recreational-park','wheelchairEntrance','available'),
('accra-leisure-recreational-park','ramps','available'),
('accra-leisure-recreational-park','accessibleToilet','available'),
('lakeside-marina-park','wheelchairEntrance','available'),
('lakeside-marina-park','ramps','available'),
('lakeside-marina-park','parking','available'),
('lakeside-marina-park','accessibleToilet','unavailable'),
('splash-and-play-ghana','wheelchairEntrance','available'),
('splash-and-play-ghana','parking','available'),
('splash-and-play-ghana','accessibleToilet','unavailable'),
('legon-botanical-gardens-playground','wheelchairEntrance','available'),
('legon-botanical-gardens-playground','parking','available'),
('legon-botanical-gardens-playground','ramps','unavailable'),
('efua-sutherland-childrens-park','wheelchairEntrance','available'),
('efua-sutherland-childrens-park','ramps','available'),
('efua-sutherland-childrens-park','parking','unavailable'),
('efua-sutherland-childrens-park','accessibleToilet','unavailable'),
('rufus-green-parks','parking','available'),
('rufus-green-parks','wheelchairEntrance','unavailable'),
('rufus-green-parks','ramps','unavailable');

UPDATE venue_features vf
JOIN venues v ON v.id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN demo d ON d.slug = v.slug AND d.fkey = f.feature_key
SET vf.status = d.status, vf.notes = 'Demonstration data, not verified';

DROP TEMPORARY TABLE demo;
-- Deon Recreational Centre (added later; safe to run again)
INSERT IGNORE INTO venues (name, slug, category_id, description, address, city, region, website, is_active) VALUES
('Deon Recreational Centre', 'deon-recreational-centre',
 (SELECT id FROM categories WHERE slug = 'recreation' LIMIT 1),
 'Recreational centre in Lashibi popular with families and groups, with activities such as go-karting, kayaking, swimming, roller skating and horse riding.',
 'Lashibi', 'Accra', 'Greater Accra', NULL, 1);

UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL;

INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown' FROM venues v CROSS JOIN features f
WHERE v.slug = 'deon-recreational-centre';

-- DEMONSTRATION feature data (not verified)
CREATE TEMPORARY TABLE demo (slug VARCHAR(170), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO demo VALUES
('deon-recreational-centre','wheelchairEntrance','available'),
('deon-recreational-centre','parking','available'),
('deon-recreational-centre','accessibleToilet','available'),
('deon-recreational-centre','ramps','unavailable');

UPDATE venue_features vf
JOIN venues v ON v.id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN demo d ON d.slug = v.slug AND d.fkey = f.feature_key
SET vf.status = d.status, vf.notes = 'Demonstration data, not verified';

DROP TEMPORARY TABLE demo;
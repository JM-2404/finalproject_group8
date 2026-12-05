USE accessable;

-- Airports in Ghana (managed by Ghana Airports Company Limited).
-- Needs migration-explore.sql and migration-explore-2.sql imported first.
SET @cat := (SELECT id FROM categories WHERE slug = 'airports' LIMIT 1);

INSERT IGNORE INTO venues (name, slug, category_id, description, address, city, region, is_active) VALUES
('Kotoka International Airport', 'kotoka-international-airport', @cat,
 'International airport in Accra, operated by Ghana Airports Company Limited.',
 'Kotoka International Airport, Accra', 'Accra', 'Greater Accra', 1),
('Prempeh I International Airport', 'prempeh-i-international-airport', @cat,
 'Airport serving Kumasi, the capital of the Ashanti Region.',
 'Kumasi Airport, Kumasi', 'Kumasi', 'Ashanti', 1),
('Tamale International Airport', 'tamale-international-airport', @cat,
 'Airport serving Tamale, in the Northern Region.',
 'Tamale Airport, Tamale', 'Tamale', 'Northern', 1),
('Sunyani Airport', 'sunyani-airport', @cat,
 'Airport serving Sunyani, the capital of the Bono Region.',
 'Sunyani Airport, Sunyani', 'Sunyani', 'Bono', 1),
('Takoradi Airport', 'takoradi-airport', @cat,
 'Airport serving Sekondi-Takoradi, in the Western Region.',
 'Takoradi Airport, Sekondi-Takoradi', 'Sekondi-Takoradi', 'Western', 1),
('Wa Airport', 'wa-airport', @cat,
 'Airport serving Wa, the capital of the Upper West Region.',
 'Wa Airport, Wa', 'Wa', 'Upper West', 1),
('Ho Airport', 'ho-airport', @cat,
 'Airport serving Ho, in the Volta Region.',
 'Ho Airport, Ho', 'Ho', 'Volta', 1);

-- Prototype contact emails (.example can never be delivered)
UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL;

-- Every feature starts as Unknown
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown' FROM venues v CROSS JOIN features f WHERE v.category_id = @cat;

-- DEMONSTRATION feature data (not verified). Kotoka highest, then Kumasi, Tamale, Takoradi, Sunyani, Wa, Ho.
CREATE TEMPORARY TABLE demo (slug VARCHAR(170), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO demo VALUES
('kotoka-international-airport','wheelchairEntrance','available'),
('kotoka-international-airport','ramps','available'),
('kotoka-international-airport','elevator','available'),
('kotoka-international-airport','accessibleToilet','available'),
('kotoka-international-airport','parking','available'),
('kotoka-international-airport','wideDoors','available'),
('prempeh-i-international-airport','wheelchairEntrance','available'),
('prempeh-i-international-airport','ramps','available'),
('prempeh-i-international-airport','elevator','available'),
('prempeh-i-international-airport','accessibleToilet','available'),
('prempeh-i-international-airport','parking','available'),
('tamale-international-airport','wheelchairEntrance','available'),
('tamale-international-airport','ramps','available'),
('tamale-international-airport','accessibleToilet','available'),
('tamale-international-airport','parking','available'),
('tamale-international-airport','wideDoors','available'),
('tamale-international-airport','elevator','unavailable'),
('takoradi-airport','wheelchairEntrance','available'),
('takoradi-airport','ramps','available'),
('takoradi-airport','accessibleToilet','available'),
('takoradi-airport','wideDoors','available'),
('takoradi-airport','elevator','unavailable'),
('sunyani-airport','wheelchairEntrance','available'),
('sunyani-airport','ramps','available'),
('sunyani-airport','parking','available'),
('sunyani-airport','elevator','unavailable'),
('wa-airport','wheelchairEntrance','available'),
('wa-airport','parking','available'),
('wa-airport','elevator','unavailable'),
('wa-airport','accessibleToilet','unavailable'),
('ho-airport','ramps','available'),
('ho-airport','wheelchairEntrance','unavailable'),
('ho-airport','elevator','unavailable'),
('ho-airport','accessibleToilet','unavailable');

UPDATE venue_features vf
JOIN venues v ON v.id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN demo d ON d.slug = v.slug AND d.fkey = f.feature_key
SET vf.status = d.status, vf.notes = 'Demonstration data, not verified';

DROP TEMPORARY TABLE demo;
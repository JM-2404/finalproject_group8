USE accessable;

-- Tourist sites in Ghana. Run AFTER seed-recreation.sql.
SET @cat := (SELECT id FROM categories WHERE slug = 'heritage' LIMIT 1);

INSERT IGNORE INTO venues (name, slug, category_id, description, address, city, region, is_active) VALUES
('Kakum National Park', 'kakum-national-park', @cat,
 'National park in the Assin Attandanso Reserve, known for its canopy walkway.',
 'Kakum National Park', 'Cape Coast', 'Central', 1),
('Bunso Arboretum', 'bunso-arboretum', @cat,
 'Eco park known for its canopy walkway and nature trails.',
 'Bunso Arboretum', 'Bunso', 'Eastern', 1),
('Cape Coast Castle', 'cape-coast-castle', @cat,
 'UNESCO World Heritage Site and one of the main sites connected to the trans-Atlantic slave trade.',
 'Cape Coast Castle', 'Cape Coast', 'Central', 1),
('Manhyia Palace Museum', 'manhyia-palace-museum', @cat,
 'Museum in Kumasi telling the story of the Ashanti Kingdom and its kings.',
 'Manhyia Palace Museum', 'Kumasi', 'Ashanti', 1),
('Kumasi Zoo', 'kumasi-zoo', @cat,
 'Zoo in Kumasi, home to more than 40 animal species.',
 'Kumasi Zoo', 'Kumasi', 'Ashanti', 1),
('Accra Zoo', 'accra-zoo', @cat,
 'Zoo in Accra, one of the most visited tourist sites in Ghana.',
 'Accra Zoo', 'Accra', 'Greater Accra', 1),
('Elmina Castle', 'elmina-castle', @cat,
 'UNESCO World Heritage Site built by the Portuguese in 1482, the oldest European building in Ghana.',
 'Elmina Castle', 'Elmina', 'Central', 1),
('Shai Hills Resource Reserve', 'shai-hills-resource-reserve', @cat,
 'Resource reserve near Accra and one of the most visited sites in Ghana.',
 'Shai Hills Resource Reserve', 'Shai Hills', 'Greater Accra', 1),
('Aburi Botanical Gardens', 'aburi-botanical-gardens', @cat,
 'Botanical gardens in the Eastern Region with tall trees, flowers and walking paths.',
 'Aburi Botanical Gardens', 'Aburi', 'Eastern', 1),
('Mole National Park', 'mole-national-park', @cat,
 'National park known for its elephants and other wildlife.',
 'Mole National Park', 'Damongo', 'Savannah', 1),
('Wli Waterfalls', 'wli-waterfalls', @cat,
 'Waterfalls in the Volta Region.',
 'Wli Waterfalls', 'Wli', 'Volta', 1),
('Boti Falls', 'boti-falls', @cat,
 'Waterfall near Koforidua in the Eastern Region, known for its umbrella rock.',
 'Boti Falls, near Koforidua', 'Boti', 'Eastern', 1),
('Nzulezu', 'nzulezu', @cat,
 'Stilt village built over water in the Western Region.',
 'Nzulezu', 'Beyin', 'Western', 1),
('Paga Crocodile Pond', 'paga-crocodile-pond', @cat,
 'Crocodile pond in Paga, in the Upper East Region.',
 'Paga Crocodile Pond', 'Paga', 'Upper East', 1),
('Tafi Atome Monkey Sanctuary', 'tafi-atome-monkey-sanctuary', @cat,
 'Monkey sanctuary in the Volta Region.',
 'Tafi Atome Monkey Sanctuary', 'Tafi Atome', 'Volta', 1),
('W.E.B. Du Bois Memorial Centre', 'web-du-bois-memorial-centre', @cat,
 'Memorial centre in Accra.',
 'W.E.B. Du Bois Memorial Centre', 'Accra', 'Greater Accra', 1),
('National Museum of Ghana', 'national-museum-of-ghana', @cat,
 'National museum in Accra.',
 'National Museum of Ghana', 'Accra', 'Greater Accra', 1);

-- Prototype contact emails (.example can never be delivered)
UPDATE venues SET contact_email = CONCAT(slug, '@prototype.accessable.example')
WHERE contact_email IS NULL;

-- Every feature starts as Unknown
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT v.id, f.id, 'unknown' FROM venues v CROSS JOIN features f WHERE v.category_id = @cat;

-- DEMONSTRATION feature data (not verified)
CREATE TEMPORARY TABLE demo (slug VARCHAR(170), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO demo VALUES
('national-museum-of-ghana','wheelchairEntrance','available'),
('national-museum-of-ghana','ramps','available'),
('national-museum-of-ghana','elevator','available'),
('national-museum-of-ghana','accessibleToilet','available'),
('national-museum-of-ghana','parking','available'),
('national-museum-of-ghana','wideDoors','available'),
('web-du-bois-memorial-centre','wheelchairEntrance','available'),
('web-du-bois-memorial-centre','ramps','available'),
('web-du-bois-memorial-centre','accessibleToilet','available'),
('web-du-bois-memorial-centre','parking','available'),
('web-du-bois-memorial-centre','wideDoors','available'),
('aburi-botanical-gardens','wheelchairEntrance','available'),
('aburi-botanical-gardens','ramps','available'),
('aburi-botanical-gardens','accessibleToilet','available'),
('aburi-botanical-gardens','parking','available'),
('manhyia-palace-museum','wheelchairEntrance','available'),
('manhyia-palace-museum','ramps','available'),
('manhyia-palace-museum','accessibleToilet','available'),
('manhyia-palace-museum','parking','available'),
('manhyia-palace-museum','elevator','unavailable'),
('mole-national-park','wheelchairEntrance','available'),
('mole-national-park','ramps','available'),
('mole-national-park','accessibleToilet','available'),
('mole-national-park','parking','available'),
('kumasi-zoo','wheelchairEntrance','available'),
('kumasi-zoo','ramps','available'),
('kumasi-zoo','parking','available'),
('kumasi-zoo','accessibleToilet','unavailable'),
('kakum-national-park','wheelchairEntrance','available'),
('kakum-national-park','accessibleToilet','available'),
('kakum-national-park','parking','available'),
('kakum-national-park','ramps','unavailable'),
('accra-zoo','wheelchairEntrance','available'),
('accra-zoo','parking','available'),
('accra-zoo','accessibleToilet','unavailable'),
('accra-zoo','ramps','unavailable'),
('bunso-arboretum','parking','available'),
('bunso-arboretum','accessibleToilet','available'),
('bunso-arboretum','wheelchairEntrance','unavailable'),
('elmina-castle','accessibleToilet','available'),
('elmina-castle','parking','available'),
('elmina-castle','elevator','unavailable'),
('elmina-castle','ramps','unavailable'),
('cape-coast-castle','accessibleToilet','available'),
('cape-coast-castle','parking','available'),
('cape-coast-castle','ramps','unavailable'),
('cape-coast-castle','wheelchairEntrance','unavailable'),
('paga-crocodile-pond','parking','available'),
('paga-crocodile-pond','wheelchairEntrance','available'),
('wli-waterfalls','parking','available'),
('wli-waterfalls','wheelchairEntrance','unavailable'),
('wli-waterfalls','ramps','unavailable'),
('shai-hills-resource-reserve','parking','available'),
('shai-hills-resource-reserve','accessibleToilet','unavailable'),
('shai-hills-resource-reserve','wheelchairEntrance','unavailable'),
('tafi-atome-monkey-sanctuary','parking','available'),
('tafi-atome-monkey-sanctuary','wheelchairEntrance','unavailable'),
('boti-falls','parking','available'),
('boti-falls','wheelchairEntrance','unavailable'),
('boti-falls','ramps','unavailable'),
('boti-falls','accessibleToilet','unavailable'),
('nzulezu','wheelchairEntrance','unavailable'),
('nzulezu','ramps','unavailable'),
('nzulezu','parking','unavailable');

UPDATE venue_features vf
JOIN venues v ON v.id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN demo d ON d.slug = v.slug AND d.fkey = f.feature_key
SET vf.status = d.status, vf.notes = 'Demonstration data, not verified';

DROP TEMPORARY TABLE demo;
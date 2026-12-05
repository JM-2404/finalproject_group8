USE accessable;

-- DEMONSTRATION data for the prototype. Not verified.
-- Run AFTER seed-airports.sql. Safe to run more than once.
SET @cat := (SELECT id FROM categories WHERE slug = 'airports' LIMIT 1);

-- Reset all airport features to Unknown first
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id
SET vf.status = 'unknown', vf.notes = NULL
WHERE v.category_id = @cat;

-- Kotoka International Airport: all six available
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'kotoka-international-airport'
  AND f.feature_key IN ('wheelchairEntrance','ramps','elevator','accessibleToilet','parking','wideDoors');

-- Prempeh I International Airport (Kumasi)
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'prempeh-i-international-airport'
  AND f.feature_key IN ('wheelchairEntrance','ramps','elevator','accessibleToilet','parking');

-- Tamale International Airport
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'tamale-international-airport'
  AND f.feature_key IN ('wheelchairEntrance','ramps','accessibleToilet','parking','wideDoors');
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'unavailable', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'tamale-international-airport' AND f.feature_key IN ('elevator');

-- Takoradi Airport
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'takoradi-airport'
  AND f.feature_key IN ('wheelchairEntrance','ramps','accessibleToilet','wideDoors');
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'unavailable', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'takoradi-airport' AND f.feature_key IN ('elevator');

-- Sunyani Airport
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'sunyani-airport'
  AND f.feature_key IN ('wheelchairEntrance','ramps','parking');
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'unavailable', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'sunyani-airport' AND f.feature_key IN ('elevator');

-- Wa Airport
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'wa-airport' AND f.feature_key IN ('wheelchairEntrance','parking');
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'unavailable', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'wa-airport' AND f.feature_key IN ('elevator','accessibleToilet');

-- Ho Airport
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'available', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'ho-airport' AND f.feature_key IN ('ramps');
UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id JOIN features f ON f.id = vf.feature_id
SET vf.status = 'unavailable', vf.notes = 'Demonstration data, not verified'
WHERE v.slug = 'ho-airport' AND f.feature_key IN ('wheelchairEntrance','elevator','accessibleToilet');
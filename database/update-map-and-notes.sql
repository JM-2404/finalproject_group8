-- =====================================================================
-- AccessAble: map location + sample feature notes
-- Safe to run on the live database. Run it once.
--
-- 1. Puts Ashesi University Campus on the map. Buildings on the campus
--    use the campus pin until they get their own coordinates.
-- 2. Adds sample notes to the STEM Building features (only where a feature
--    has no notes yet). You are in the building: please replace them with
--    what you actually see, e.g.
--      UPDATE venue_features vf JOIN venues v ON v.id = vf.venue_id
--        JOIN features f ON f.id = vf.feature_id
--         SET vf.notes = 'your note'
--       WHERE v.slug = 'ashesi-stem-building' AND f.feature_key = 'ramps';
-- =====================================================================

START TRANSACTION;

-- 1. Campus location (approximate centre of the Ashesi campus, Berekuso)
UPDATE venues SET latitude = 5.7597, longitude = -0.2197
 WHERE slug = 'ashesi-university-campus' AND latitude IS NULL;

-- 2. Sample notes for STEM Building
UPDATE venue_features vf
  JOIN venues   v ON v.id = vf.venue_id
  JOIN features f ON f.id = vf.feature_id
  JOIN (
        SELECT 'wheelchairEntrance' AS k, 'Level entrance at the main doors facing the courtyard.' AS note
  UNION ALL SELECT 'ramps',            'Gentle ramp from the main walkway to the entrance, with handrails on both sides.'
  UNION ALL SELECT 'elevator',         'Lift beside the main stairwell serves every floor.'
  UNION ALL SELECT 'accessibleToilet', 'Accessible toilet on the ground floor near the lift.'
  UNION ALL SELECT 'parking',          'Accessible bays in the car park closest to the building.'
  UNION ALL SELECT 'wideDoors',        'Lecture hall and lab doors are wide enough for a wheelchair.'
  UNION ALL SELECT 'tactileGuidance',  'Tactile paving at the top and bottom of the entrance ramp.'
  ) n ON n.k = f.feature_key
   SET vf.notes = n.note
 WHERE v.slug = 'ashesi-stem-building' AND (vf.notes IS NULL OR vf.notes = '');

COMMIT;

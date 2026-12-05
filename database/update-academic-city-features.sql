-- =====================================================================
-- AccessAble: sample accessibility features for Academic City (+ Ashesi Gym)
-- Safe to run on the live database. Run it once.
--
-- Gives each venue a mix of available / not available / not yet verified,
-- with a short note for each feature, like the Ashesi venues. A feature is
-- only changed while it is still "unknown", so anything you have already
-- set by hand is kept.
--
-- These are SAMPLE values for the prototype, not a survey of the campus.
--
-- Resulting scores:
--   academic-city-university-college     85/100
--   academic-city-library                83/100
--   academic-city-dining                 60/100
--   academic-city-sports                 50/100
--   academic-city-innovation-centre      75/100
--   off-campus-housing-academic-city     20/100
--   ashesi-gym                           70/100
-- =====================================================================

START TRANSACTION;

INSERT INTO venue_features (venue_id, feature_id, status, notes)
SELECT v.id, f.id, d.st, d.note
  FROM (
        SELECT 'academic-city-university-college' AS slug, 'wheelchairEntrance' AS k, 'available' AS st, 'Step-free entry at the main gate and the main academic block.' AS note
  UNION ALL SELECT 'academic-city-university-college', 'ramps', 'available', 'Ramps link the main walkways between buildings.'
  UNION ALL SELECT 'academic-city-university-college', 'elevator', 'available', 'Lifts in the main academic block serve the upper floors.'
  UNION ALL SELECT 'academic-city-university-college', 'accessibleToilet', 'available', 'Accessible toilets in the main academic block.'
  UNION ALL SELECT 'academic-city-university-college', 'parking', 'available', 'Accessible bays near the main entrance car park.'
  UNION ALL SELECT 'academic-city-university-college', 'wideDoors', 'available', 'Main doors and lecture rooms have wide doorways.'
  UNION ALL SELECT 'academic-city-university-college', 'tactileGuidance', 'unknown', NULL
  UNION ALL SELECT 'academic-city-university-college', 'brailleSignage', 'unavailable', 'No braille on campus signs yet.'
  UNION ALL SELECT 'academic-city-library', 'wheelchairEntrance', 'available', 'Level entrance with automatic doors.'
  UNION ALL SELECT 'academic-city-library', 'ramps', 'available', 'Short ramp from the walkway to the library doors.'
  UNION ALL SELECT 'academic-city-library', 'elevator', 'available', 'Lift to the upper reading rooms.'
  UNION ALL SELECT 'academic-city-library', 'accessibleToilet', 'available', 'Accessible toilet on the ground floor.'
  UNION ALL SELECT 'academic-city-library', 'parking', 'unavailable', 'No marked accessible bays close to the library; nearest are at the main car park.'
  UNION ALL SELECT 'academic-city-library', 'wideDoors', 'available', 'Study room doors are wide enough for a wheelchair.'
  UNION ALL SELECT 'academic-city-library', 'tactileGuidance', 'available', 'Tactile paving at the entrance and by the lift.'
  UNION ALL SELECT 'academic-city-library', 'brailleSignage', 'unknown', NULL
  UNION ALL SELECT 'academic-city-dining', 'wheelchairEntrance', 'available', 'Step-free entrance from the main walkway.'
  UNION ALL SELECT 'academic-city-dining', 'ramps', 'available', 'Ramp at the side entrance.'
  UNION ALL SELECT 'academic-city-dining', 'elevator', 'unavailable', 'No lift; the upper seating area is reached by stairs only.'
  UNION ALL SELECT 'academic-city-dining', 'accessibleToilet', 'available', 'Accessible toilet next to the main hall.'
  UNION ALL SELECT 'academic-city-dining', 'parking', 'available', 'Accessible bays in the car park beside the dining hall.'
  UNION ALL SELECT 'academic-city-dining', 'wideDoors', 'unavailable', 'The serving area door is narrow.'
  UNION ALL SELECT 'academic-city-dining', 'tactileGuidance', 'unknown', NULL
  UNION ALL SELECT 'academic-city-dining', 'brailleSignage', 'unavailable', 'Menus and signs are not available in braille.'
  UNION ALL SELECT 'academic-city-sports', 'wheelchairEntrance', 'unavailable', 'A step at the main gym entrance; the side gate is level but often locked.'
  UNION ALL SELECT 'academic-city-sports', 'ramps', 'available', 'Ramp from the car park down to the pitch side.'
  UNION ALL SELECT 'academic-city-sports', 'elevator', 'unavailable', 'Single-level facility, no lift.'
  UNION ALL SELECT 'academic-city-sports', 'accessibleToilet', 'available', 'Accessible toilet in the changing block.'
  UNION ALL SELECT 'academic-city-sports', 'parking', 'available', 'Accessible bays next to the sports area.'
  UNION ALL SELECT 'academic-city-sports', 'wideDoors', 'available', 'Changing room doors are wide.'
  UNION ALL SELECT 'academic-city-sports', 'tactileGuidance', 'unavailable', 'No tactile paving around the pitch.'
  UNION ALL SELECT 'academic-city-sports', 'brailleSignage', 'unavailable', 'No braille signs.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'wheelchairEntrance', 'available', 'Level entrance with a push-button door.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'ramps', 'available', 'Gentle ramp from the walkway.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'elevator', 'available', 'Lift to every floor.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'accessibleToilet', 'unavailable', 'No accessible toilet in the building; the nearest is in the library.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'parking', 'unknown', NULL
  UNION ALL SELECT 'academic-city-innovation-centre', 'wideDoors', 'available', 'Workshop and meeting room doors are wide.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'tactileGuidance', 'available', 'Tactile paving at the entrance.'
  UNION ALL SELECT 'academic-city-innovation-centre', 'brailleSignage', 'available', 'Braille on lift buttons and room labels.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'wheelchairEntrance', 'unavailable', 'Most hostels have steps at the entrance.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'ramps', 'unavailable', 'No ramps at the hostels visited.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'elevator', 'unavailable', 'Hostels are low-rise with stairs only.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'accessibleToilet', 'unavailable', 'Shared bathrooms are small, with no grab rails.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'parking', 'available', 'Parking space in the hostel compounds.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'wideDoors', 'available', 'Room doors are reasonably wide.'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'tactileGuidance', 'unknown', NULL
  UNION ALL SELECT 'off-campus-housing-academic-city', 'brailleSignage', 'unavailable', 'No braille signs.'
  UNION ALL SELECT 'ashesi-gym', 'wheelchairEntrance', 'available', 'Level entrance to the gym.'
  UNION ALL SELECT 'ashesi-gym', 'ramps', 'available', 'Ramp from the sports centre path.'
  UNION ALL SELECT 'ashesi-gym', 'elevator', 'unavailable', 'Single-level gym, no lift.'
  UNION ALL SELECT 'ashesi-gym', 'accessibleToilet', 'available', 'Accessible toilet in the sports centre.'
  UNION ALL SELECT 'ashesi-gym', 'parking', 'available', 'Parking beside the sports centre.'
  UNION ALL SELECT 'ashesi-gym', 'wideDoors', 'available', 'Wide doors to the gym floor.'
  UNION ALL SELECT 'ashesi-gym', 'tactileGuidance', 'unavailable', 'No tactile paving around the sports centre.'
  UNION ALL SELECT 'ashesi-gym', 'brailleSignage', 'unknown', NULL
  ) d
  JOIN venues   v ON v.slug = d.slug
  JOIN features f ON f.feature_key = d.k
ON DUPLICATE KEY UPDATE
  notes  = IF(venue_features.status = 'unknown', VALUES(notes), venue_features.notes),
  status = IF(venue_features.status = 'unknown', VALUES(status), venue_features.status);

COMMIT;

-- =====================================================================
-- AccessAble: ALL the Academic City + Engineering sample data in one file
--
-- HOW TO RUN (phpMyAdmin):
--   1. Click your AccessAble database in the left-hand list FIRST
--      (the same database the site uses, see config/env.php DB_NAME).
--   2. Open the SQL tab, paste this whole file, click Go.
--   3. Scroll to the bottom: the two result tables show the review counts
--      and scores. Then reload the venue pages.
--
-- Safe to run more than once: every step skips work that is already done.
-- It replaces running these separately:
--   update-academic-city.sql, update-academic-city-features.sql,
--   update-acity-reviews-and-engineering.sql
-- All values are SAMPLE data for the prototype.
-- =====================================================================

-- 1. Sample reviewers --------------------------------------------------
START TRANSACTION;

-- Sample reviewers (skipped if they already exist). They cannot log in.
INSERT IGNORE INTO users (full_name, email, password_hash, role, is_active) VALUES
('Kofi Boateng',    'kofi.boateng@accessable.test',    'no-login', 'user', 0),
('Abena Darko',     'abena.darko@accessable.test',     'no-login', 'user', 0),
('Yaw Ofori',       'yaw.ofori@accessable.test',       'no-login', 'user', 0),
('Akosua Agyemang', 'akosua.agyemang@accessable.test', 'no-login', 'user', 0),
('Kwesi Appiah',    'kwesi.appiah@accessable.test',    'no-login', 'user', 0),
('Nana Yeboah',     'nana.yeboah@accessable.test',     'no-login', 'user', 0);

COMMIT;

-- 2. Academic City map pin + opening hours ------------------------------
START TRANSACTION;

-- 1. Campus location
UPDATE venues SET latitude = 5.6903, longitude = -0.2100
 WHERE slug = 'academic-city-university-college' AND latitude IS NULL;

-- 2. Opening hours (sample values, Ghana time)
UPDATE venues SET opening_hours = 'Mon-Fri 08:00-22:00; Sat 09:00-17:00; Sun closed' WHERE slug = 'academic-city-library'           AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Fri 07:00-20:00; Sat-Sun 08:00-18:00'         WHERE slug = 'academic-city-dining'            AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Sat 06:00-20:00; Sun closed'                  WHERE slug = 'academic-city-sports'            AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Fri 08:00-18:00; Sat-Sun closed'              WHERE slug = 'academic-city-innovation-centre' AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Sat 06:00-21:00; Sun 08:00-18:00'             WHERE slug = 'ashesi-gym'                      AND opening_hours IS NULL;

COMMIT;

-- 3. Academic City features and notes -----------------------------------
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

-- 4. Academic City reviews + Engineering Building -----------------------
START TRANSACTION;

-- 1. Academic City reviews ------------------------------------------------
INSERT IGNORE INTO reviews (venue_id, user_id, rating, accessibility_rating, title, comment, visit_date, status)
SELECT v.id, u.id, d.rating, d.acc, d.title, d.comment, d.visit, 'approved'
  FROM (
        SELECT 'academic-city-university-college' AS slug, 'akosua.agyemang@accessable.test' AS email, 5 AS rating, 4 AS acc, 'Easy campus to move around' AS title, 'Ramps link the buildings and the main block has lifts. Braille signs are the one thing missing.' AS comment, '2026-11-14' AS visit
  UNION ALL SELECT 'academic-city-university-college', 'kwesi.appiah@accessable.test', 4, 4, 'Good overall', 'Accessible parking near the entrance and accessible toilets in the main block.', '2026-11-20'
  UNION ALL SELECT 'academic-city-library', 'kofi.boateng@accessable.test', 5, 5, 'Quiet and easy to get around', 'Automatic doors, a lift to the reading rooms and tactile paving by the entrance. Parking is a short walk away.', '2026-10-20'
  UNION ALL SELECT 'academic-city-library', 'abena.darko@accessable.test', 4, 4, 'Great study space', 'Everything inside is step-free. I wish there were accessible bays closer to the door.', '2026-11-03'
  UNION ALL SELECT 'academic-city-library', 'reviewer3@accessable.test', 5, 4, 'Lift works well', 'The lift to the upper floor worked every time I visited.', '2026-11-12'
  UNION ALL SELECT 'academic-city-dining', 'yaw.ofori@accessable.test', 4, 3, 'Good food, stairs to upstairs seating', 'Easy to get in by the side ramp, but the upper seating area is stairs only.', '2026-10-15'
  UNION ALL SELECT 'academic-city-dining', 'akosua.agyemang@accessable.test', 3, 3, 'Tight at the counter', 'The door to the serving area is narrow, so I needed help at lunchtime.', '2026-11-06'
  UNION ALL SELECT 'academic-city-dining', 'reviewer2@accessable.test', 4, 3, 'Handy parking', 'Accessible parking right beside the hall, and the accessible toilet is close by.', '2026-11-18'
  UNION ALL SELECT 'academic-city-sports', 'kwesi.appiah@accessable.test', 4, 2, 'Hard to get into the gym', 'There is a step at the main gym door and the level side gate was locked.', '2026-10-11'
  UNION ALL SELECT 'academic-city-sports', 'reviewer3@accessable.test', 4, 3, 'Good changing rooms', 'Changing rooms have wide doors and an accessible toilet. The ramp down to the pitch helps.', '2026-11-01'
  UNION ALL SELECT 'academic-city-innovation-centre', 'nana.yeboah@accessable.test', 5, 4, 'Modern and step-free', 'Lift to every floor and braille on the room labels. No accessible toilet in the building though.', '2026-10-24'
  UNION ALL SELECT 'academic-city-innovation-centre', 'kofi.boateng@accessable.test', 4, 4, 'Great space for projects', 'Wide doors in the workshops. I had to go to the library for the toilet.', '2026-11-09'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'abena.darko@accessable.test', 3, 1, 'Not accessible', 'Steps at every hostel I visited, and the bathrooms are too small for a wheelchair.', '2026-10-07'
  UNION ALL SELECT 'off-campus-housing-academic-city', 'yaw.ofori@accessable.test', 3, 2, 'Check before you book', 'Parking is fine, but there are no ramps and the rooms are behind steps.', '2026-10-29'
  ) d
  JOIN venues v ON v.slug  = d.slug
  JOIN users  u ON u.email = d.email;

-- 2. Engineering Building: moved to fix-engineering-academic-city.sql

COMMIT;

-- ---------------------------------------------------------------------
-- CHECK: what you should see after running this file
-- ---------------------------------------------------------------------
-- Reviews per Academic City venue (each should be 2 or 3)
SELECT v.slug, COUNT(r.id) AS reviews
  FROM venues v LEFT JOIN reviews r ON r.venue_id = v.id AND r.status = 'approved'
 WHERE v.slug LIKE 'academic-city%' OR v.slug = 'off-campus-housing-academic-city'
 GROUP BY v.slug;

-- Accessibility score per venue
SELECT v.slug, COALESCE(SUM(CASE WHEN vf.status = 'available' THEN f.weight END), 0) AS score
  FROM venues v
  LEFT JOIN venue_features vf ON vf.venue_id = v.id
  LEFT JOIN features f ON f.id = vf.feature_id
 WHERE v.slug LIKE 'academic-city%' OR v.slug IN ('off-campus-housing-academic-city', 'ashesi-gym')
 GROUP BY v.slug;

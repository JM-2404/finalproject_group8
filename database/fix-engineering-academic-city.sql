-- =====================================================================
-- AccessAble: boost the ACADEMIC CITY Engineering Building
--             and put the ASHESI Engineering Building back as it was
--
-- HOW TO RUN (phpMyAdmin): click your AccessAble database on the left first,
-- open the SQL tab, paste this whole file, click Go. Safe to run again.
-- The table at the bottom shows the result.
--
-- The Academic City building is found by name ("Engineering") and by being
-- part of Academic City, so its exact slug does not matter.
-- All values are SAMPLE data for the prototype.
-- =====================================================================

START TRANSACTION;

-- Which venue is the Academic City Engineering Building? -----------------
CREATE TEMPORARY TABLE IF NOT EXISTS tmp_acity_eng (id INT UNSIGNED PRIMARY KEY);
DELETE FROM tmp_acity_eng;
INSERT IGNORE INTO tmp_acity_eng (id)
SELECT v.id
  FROM venues v
  LEFT JOIN venues p ON p.id = v.parent_id
 WHERE v.name LIKE '%Engineering%'
   AND v.slug <> 'ashesi-engineering-building'
   AND (p.slug = 'academic-city-university-college'
        OR v.slug LIKE '%academic-city%' OR v.slug LIKE '%acity%');

-- A. ACADEMIC CITY Engineering Building: 92/100 ------------------------
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT t.id, f.id, 'unknown' FROM tmp_acity_eng t CROSS JOIN features f;

UPDATE venue_features vf
  JOIN tmp_acity_eng t ON t.id = vf.venue_id
  JOIN features f ON f.id = vf.feature_id
  JOIN (
        SELECT 'wheelchairEntrance' AS k, 'available' AS st, 'Level main entrance with a wide double door.' AS note
  UNION ALL SELECT 'ramps',            'available',   'Ramps connect the entrance, the labs and the workshop yard.'
  UNION ALL SELECT 'elevator',         'available',   'Lift serves every lab floor.'
  UNION ALL SELECT 'accessibleToilet', 'available',   'Accessible toilet with grab rails on the ground floor, next to the lift.'
  UNION ALL SELECT 'parking',          'available',   'Accessible bays right outside the main entrance.'
  UNION ALL SELECT 'wideDoors',        'available',   'Lab and workshop doors have plenty of room for a wheelchair.'
  UNION ALL SELECT 'tactileGuidance',  'unavailable', 'No tactile paving at the entrance yet.'
  UNION ALL SELECT 'brailleSignage',   'available',   'Braille on the lift buttons and lab room labels.'
  ) d ON d.k = f.feature_key
   SET vf.status = d.st, vf.notes = d.note;

-- Sample reviewers (skipped if they already exist; they cannot log in)
INSERT IGNORE INTO users (full_name, email, password_hash, role, is_active) VALUES
('Kofi Boateng', 'kofi.boateng@accessable.test', 'no-login', 'user', 0),
('Yaw Ofori',    'yaw.ofori@accessable.test',    'no-login', 'user', 0),
('Nana Yeboah',  'nana.yeboah@accessable.test',  'no-login', 'user', 0);

INSERT IGNORE INTO reviews (venue_id, user_id, rating, accessibility_rating, title, comment, visit_date, status)
SELECT t.id, u.id, d.rating, d.acc, d.title, d.comment, d.visit, 'approved'
  FROM (
        SELECT 'kofi.boateng@accessable.test' AS email, 5 AS rating, 5 AS acc,
               'Lift to every lab' AS title,
               'I use a wheelchair and could reach every lab on my own. The lift is right by the entrance.' AS comment,
               '2026-11-04' AS visit
  UNION ALL SELECT 'yaw.ofori@accessable.test', 5, 4,
               'Workshops are easy to move around',
               'Wide doors and plenty of turning space in the workshops. Accessible toilet next to the lift.',
               '2026-11-13'
  UNION ALL SELECT 'nana.yeboah@accessable.test', 4, 4,
               'Very accessible, one small gap',
               'Ramps, braille on the room labels and parking right outside. Tactile paving at the entrance would make it perfect.',
               '2026-11-21'
  ) d
  JOIN users u ON u.email = d.email
  CROSS JOIN tmp_acity_eng t;

-- B. ASHESI Engineering Building: back to the original 70/100 -----------
UPDATE venue_features vf
  JOIN venues   v ON v.id = vf.venue_id
  JOIN features f ON f.id = vf.feature_id
  JOIN (
        SELECT 'wheelchairEntrance' AS k, 'available' AS st
  UNION ALL SELECT 'ramps',            'available'
  UNION ALL SELECT 'elevator',         'available'
  UNION ALL SELECT 'accessibleToilet', 'unavailable'
  UNION ALL SELECT 'parking',          'available'
  UNION ALL SELECT 'wideDoors',        'available'
  UNION ALL SELECT 'tactileGuidance',  'unavailable'
  UNION ALL SELECT 'brailleSignage',   'unavailable'
  ) d ON d.k = f.feature_key
   SET vf.status = d.st, vf.notes = NULL
 WHERE v.slug = 'ashesi-engineering-building';

-- Original review text
UPDATE reviews r JOIN venues v ON v.id = r.venue_id
   SET r.comment = 'The lift reaches every lab floor. Only issue is there is no accessible toilet in the building.'
 WHERE v.slug = 'ashesi-engineering-building' AND r.title = 'Lift makes the labs reachable';

UPDATE reviews r JOIN venues v ON v.id = r.venue_id
   SET r.title = 'Fine apart from the toilets', r.accessibility_rating = 3,
       r.comment = 'Wide doors and ramps throughout, but I had to go to another building for an accessible toilet.'
 WHERE v.slug = 'ashesi-engineering-building' AND r.title = 'Ramps and wide doors throughout';

-- Remove the three sample reviews only if an earlier script put them on Ashesi
DELETE r FROM reviews r
  JOIN venues v ON v.id = r.venue_id
  JOIN users  u ON u.id = r.user_id
 WHERE v.slug = 'ashesi-engineering-building'
   AND (u.email, r.title) IN (('kofi.boateng@accessable.test', 'Lift to every lab'),
                              ('yaw.ofori@accessable.test',    'Workshops are easy to move around'),
                              ('nana.yeboah@accessable.test',  'Very accessible, one small gap'));

COMMIT;

-- CHECK: Academic City should be 92 with 3+ reviews, Ashesi 70 with 3 reviews.
-- If no Academic City row appears, its Engineering Building is not linked to
-- Academic City: send me the result of
--   SELECT id, name, slug, parent_id FROM venues WHERE name LIKE '%Engineering%';
SELECT v.id, v.name, COALESCE(p.name, '(no parent)') AS part_of,
       (SELECT COALESCE(SUM(f.weight), 0) FROM venue_features vf JOIN features f ON f.id = vf.feature_id
         WHERE vf.venue_id = v.id AND vf.status = 'available') AS score,
       (SELECT COUNT(*) FROM reviews r WHERE r.venue_id = v.id AND r.status = 'approved') AS reviews
  FROM venues v LEFT JOIN venues p ON p.id = v.parent_id
 WHERE v.name LIKE '%Engineering%';

USE accessable;

-- =====================================================================
-- Fix shown venues stuck at an accessibility score of 0 because every
-- feature is still "not yet verified" (for example Pomona and the
-- Academic City Lecture Hall).
--
-- BACK UP FIRST: phpMyAdmin > accessable > Export > Go.
--
-- For each such venue it:
--   1. sets SAMPLE feature statuses that suit its type of place
--      (marked "Demonstration data, not verified", like the others)
--   2. rewrites its sample reviews that said "information missing",
--      so the reviews agree with the new features
-- Venues that already have any verified feature are not touched.
-- Safe to run more than once. Check table at the bottom.
-- =====================================================================

-- Venues where nothing is verified yet (counted before any change)
CREATE TEMPORARY TABLE tmp_fix (venue_id INT UNSIGNED PRIMARY KEY, kind VARCHAR(20));
INSERT INTO tmp_fix (venue_id, kind)
SELECT v.id,
       CASE WHEN c.slug = 'restaurant' THEN 'restaurant'
            WHEN c.slug = 'academic'   THEN 'academic'
            ELSE 'other' END
FROM venues v
LEFT JOIN categories c ON c.id = v.category_id
WHERE v.is_active = 1
  AND NOT EXISTS (SELECT 1 FROM venue_features vf
                   WHERE vf.venue_id = v.id AND vf.status <> 'unknown');

-- Make sure every feature row exists
INSERT IGNORE INTO venue_features (venue_id, feature_id, status)
SELECT t.venue_id, f.id, 'unknown' FROM tmp_fix t CROSS JOIN features f;

-- Sample statuses by type of place
CREATE TEMPORARY TABLE tmp_set (kind VARCHAR(20), fkey VARCHAR(50), status VARCHAR(12));
INSERT INTO tmp_set VALUES
-- Restaurant (score 45): step-free with a ramp and wide doors, but no accessible toilet or parking
('restaurant', 'wheelchairEntrance', 'available'),
('restaurant', 'ramps',              'available'),
('restaurant', 'wideDoors',          'available'),
('restaurant', 'accessibleToilet',   'unavailable'),
('restaurant', 'parking',            'unavailable'),
-- Lecture hall or other academic building (score 60)
('academic', 'wheelchairEntrance', 'available'),
('academic', 'ramps',              'available'),
('academic', 'accessibleToilet',   'available'),
('academic', 'wideDoors',          'available'),
('academic', 'elevator',           'unavailable'),
-- Anything else (score 30)
('other', 'wheelchairEntrance', 'available'),
('other', 'parking',            'available'),
('other', 'ramps',              'unavailable');

UPDATE venue_features vf
JOIN tmp_fix t  ON t.venue_id = vf.venue_id
JOIN features f ON f.id = vf.feature_id
JOIN tmp_set s  ON s.kind = t.kind AND s.fkey = f.feature_key
SET vf.status = s.status, vf.notes = 'Demonstration data, not verified';

-- Rewrite the "information missing" sample reviews so they match
CREATE TEMPORARY TABLE tmp_text (
  kind VARCHAR(20), old_title VARCHAR(120), rating INT, acc INT, title VARCHAR(120), comment TEXT
);
INSERT INTO tmp_text VALUES
('restaurant', 'Call ahead about access', 4, 3, 'Easy to get in',
 'Step-free entrance with a small ramp and wide doors. The toilet is not accessible, so plan ahead.'),
('restaurant', 'Nice place, ask first', 4, 3, 'Parking is the hard part',
 'Inside there is enough room for a wheelchair, but parking nearby is difficult. Ask to be dropped at the door.'),
('restaurant', 'Ask before you visit', 4, 3, 'Easy to get in',
 'Step-free entrance with a small ramp and wide doors. The toilet is not accessible, so plan ahead.'),
('restaurant', 'Information still missing', 4, 3, 'Parking is the hard part',
 'Inside there is enough room for a wheelchair, but parking nearby is difficult. Ask to be dropped at the door.'),
('academic', 'Ask before you visit', 4, 4, 'Easy hall to reach',
 'Level entrance with a ramp, wide doors and an accessible toilet close by. There is no lift to the upper floor.'),
('academic', 'Information still missing', 4, 4, 'Good for wheelchair users',
 'I could get to the wheelchair space at the front easily. Classes upstairs are harder, as there is no lift.'),
('other', 'Ask before you visit', 4, 3, 'Easy entrance',
 'Parking was close and the entrance is level, but some areas have steps with no ramp.'),
('other', 'Information still missing', 4, 3, 'Some steps inside',
 'Getting in was fine. A few parts have steps and no ramp, so ask staff which areas you can reach.');

UPDATE reviews r
JOIN tmp_fix t  ON t.venue_id = r.venue_id
JOIN tmp_text x ON x.kind = t.kind AND x.old_title = r.title
SET r.rating = x.rating, r.accessibility_rating = x.acc, r.title = x.title, r.comment = x.comment;

-- Check: the venues that were fixed and their new score
SELECT v.name, t.kind,
       (SELECT COALESCE(SUM(f.weight), 0) FROM venue_features vf JOIN features f ON f.id = vf.feature_id
         WHERE vf.venue_id = v.id AND vf.status = 'available') AS new_score,
       (SELECT GROUP_CONCAT(r.title SEPARATOR ' | ') FROM reviews r WHERE r.venue_id = v.id) AS reviews
FROM tmp_fix t JOIN venues v ON v.id = t.venue_id
ORDER BY v.name;

DROP TEMPORARY TABLE tmp_text;
DROP TEMPORARY TABLE tmp_set;
DROP TEMPORARY TABLE tmp_fix;

-- After a second run this table is empty: nothing is left at 0.

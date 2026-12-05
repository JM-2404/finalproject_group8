-- =====================================================================
-- AccessAble: opening hours + reviews for EVERY Academic City venue
--
-- Finds all venues that belong to Academic City University College (and the
-- campus itself), so venues added later are included too. For each one:
--   - Opening hours are added only if it has none yet (based on its category).
--   - If it has fewer than 2 reviews, 2 sample reviews are added. Their tone
--     follows the venue's accessibility score, so they agree with its features.
--
-- HOW TO RUN (phpMyAdmin): click your AccessAble database on the left first,
-- open the SQL tab, paste this whole file, click Go. Safe to run again.
-- All values are SAMPLE data for the prototype.
-- =====================================================================

START TRANSACTION;

-- Academic City venues and their current score / review count ----------
CREATE TEMPORARY TABLE IF NOT EXISTS tmp_acity (
    id INT UNSIGNED PRIMARY KEY, cat VARCHAR(80), score INT, reviews INT
);
DELETE FROM tmp_acity;
INSERT INTO tmp_acity (id, cat, score, reviews)
SELECT v.id, c.slug,
       (SELECT COALESCE(SUM(f.weight), 0) FROM venue_features vf JOIN features f ON f.id = vf.feature_id
         WHERE vf.venue_id = v.id AND vf.status = 'available'),
       (SELECT COUNT(*) FROM reviews r WHERE r.venue_id = v.id AND r.status = 'approved')
  FROM venues v
  LEFT JOIN venues p     ON p.id = v.parent_id
  LEFT JOIN categories c ON c.id = v.category_id
 WHERE v.slug = 'academic-city-university-college'
    OR p.slug = 'academic-city-university-college';

-- 1. Opening hours by category (only where none are saved) ---------------
UPDATE venues v JOIN tmp_acity t ON t.id = v.id
   SET v.opening_hours = CASE
         WHEN v.slug = 'academic-city-university-college' THEN 'Mon-Fri 07:00-21:00; Sat 08:00-17:00; Sun closed'
         WHEN t.cat = 'academic'   THEN 'Mon-Fri 07:30-21:00; Sat 09:00-15:00; Sun closed'
         WHEN t.cat = 'dining'     THEN 'Mon-Fri 07:00-20:00; Sat-Sun 08:00-18:00'
         WHEN t.cat = 'sports'     THEN 'Mon-Sat 06:00-20:00; Sun closed'
         WHEN t.cat = 'residence'  THEN 'Daily 24 hours'
         WHEN t.cat = 'events'     THEN 'Daily 08:00-22:00'
         WHEN t.cat = 'innovation' THEN 'Mon-Fri 08:00-18:00; Sat-Sun closed'
         ELSE 'Mon-Fri 08:00-18:00; Sat 09:00-13:00; Sun closed'
       END
 WHERE v.opening_hours IS NULL OR v.opening_hours = '';

-- 2. Sample reviewers (skipped if they already exist; they cannot log in)
INSERT IGNORE INTO users (full_name, email, password_hash, role, is_active) VALUES
('Kofi Boateng',    'kofi.boateng@accessable.test',    'no-login', 'user', 0),
('Abena Darko',     'abena.darko@accessable.test',     'no-login', 'user', 0),
('Yaw Ofori',       'yaw.ofori@accessable.test',       'no-login', 'user', 0),
('Akosua Agyemang', 'akosua.agyemang@accessable.test', 'no-login', 'user', 0),
('Kwesi Appiah',    'kwesi.appiah@accessable.test',    'no-login', 'user', 0),
('Nana Yeboah',     'nana.yeboah@accessable.test',     'no-login', 'user', 0);

-- Reviewers numbered 0-5, so each venue gets a different pair
CREATE TEMPORARY TABLE IF NOT EXISTS tmp_reviewers (n INT PRIMARY KEY, email VARCHAR(190));
DELETE FROM tmp_reviewers;
INSERT INTO tmp_reviewers VALUES
(0, 'kofi.boateng@accessable.test'), (1, 'abena.darko@accessable.test'),
(2, 'yaw.ofori@accessable.test'),    (3, 'akosua.agyemang@accessable.test'),
(4, 'kwesi.appiah@accessable.test'), (5, 'nana.yeboah@accessable.test');

-- Two review texts for each score band: high (70+), mid (50-69), low (under 50)
CREATE TEMPORARY TABLE IF NOT EXISTS tmp_templates (
    band VARCHAR(4), slot INT, rating INT, acc INT, title VARCHAR(120), comment TEXT
);
DELETE FROM tmp_templates;
INSERT INTO tmp_templates VALUES
('high', 0, 5, 4, 'Easy to get around',     'Step-free and well laid out. I had no trouble getting in and moving around.'),
('high', 1, 4, 4, 'Good access overall',    'Most of what I needed was there. The feature notes on this page were accurate for my visit.'),
('mid',  0, 4, 3, 'Mostly accessible',      'Getting in was fine, but a few areas were harder to reach. Check the feature list before you go.'),
('mid',  1, 4, 3, 'Okay, with some gaps',   'Some features are missing, so plan ahead and ask the venue if you need something specific.'),
('low',  0, 3, 2, 'Hard to get around',     'Several features I needed were missing. I would not visit without checking first.'),
('low',  1, 3, 2, 'Needs improvement',      'Steps and tight spaces made this place difficult. Send the venue a request about what you need.');

-- 3. Add 2 reviews to every Academic City venue with fewer than 2 ------------
INSERT IGNORE INTO reviews (venue_id, user_id, rating, accessibility_rating, title, comment, visit_date, status)
SELECT t.id, u.id, tp.rating, tp.acc, tp.title, tp.comment,
       DATE_ADD('2026-10-01', INTERVAL ((t.id * 7 + tp.slot * 11) % 55) DAY), 'approved'
  FROM tmp_acity t
  JOIN tmp_templates tp
    ON tp.band = CASE WHEN t.score >= 70 THEN 'high' WHEN t.score >= 50 THEN 'mid' ELSE 'low' END
  JOIN tmp_reviewers rv ON rv.n = (t.id + tp.slot * 3) % 6
  JOIN users u ON u.email = rv.email
 WHERE t.reviews < 2;

COMMIT;

-- CHECK: every Academic City venue should have opening hours and 2+ reviews
SELECT v.id, v.name, v.opening_hours,
       (SELECT COUNT(*) FROM reviews r WHERE r.venue_id = v.id AND r.status = 'approved') AS reviews,
       t.score
  FROM tmp_acity t JOIN venues v ON v.id = t.id
 ORDER BY v.name;

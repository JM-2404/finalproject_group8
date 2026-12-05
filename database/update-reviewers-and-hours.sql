-- =====================================================================
-- AccessAble: real-looking reviewer names + opening hours
-- Safe to run on the live database. Run it once, then check the site.
--
-- 1. Renames the three demo reviewer accounts (only if they still have
--    their demo names, so real accounts are never touched).
-- 2. Adds six more sample reviewers and moves some sample reviews to them,
--    so each venue shows different names. Each review is matched by its
--    venue, its demo author and its exact title, so real reviews are not moved.
--    The new accounts cannot log in (no usable password, is_active = 0).
-- 3. Fills in opening hours for the Ashesi venues, only where none are saved.
--    These hours are sample values: please correct them where you know better.
-- =====================================================================

START TRANSACTION;

-- 1. Rename the demo reviewers -----------------------------------------
UPDATE users SET full_name = 'Ama Owusu'
 WHERE email = 'user@accessable.test'      AND full_name = 'Demo User';
UPDATE users SET full_name = 'Kwame Asante'
 WHERE email = 'reviewer2@accessable.test' AND full_name = 'Demo Reviewer Two';
UPDATE users SET full_name = 'Efua Mensah'
 WHERE email = 'reviewer3@accessable.test' AND full_name = 'Demo Reviewer Three';

-- 2. More sample reviewers ----------------------------------------------
-- 'no-login' is not a valid password hash, so nobody can sign in as these.
INSERT IGNORE INTO users (full_name, email, password_hash, role, is_active) VALUES
('Kofi Boateng',    'kofi.boateng@accessable.test',    'no-login', 'user', 0),
('Abena Darko',     'abena.darko@accessable.test',     'no-login', 'user', 0),
('Yaw Ofori',       'yaw.ofori@accessable.test',       'no-login', 'user', 0),
('Akosua Agyemang', 'akosua.agyemang@accessable.test', 'no-login', 'user', 0),
('Kwesi Appiah',    'kwesi.appiah@accessable.test',    'no-login', 'user', 0),
('Nana Yeboah',     'nana.yeboah@accessable.test',     'no-login', 'user', 0);

-- Move one sample review to a new reviewer:
-- (venue slug, current demo author email, review title, new author email)
UPDATE reviews r
  JOIN venues v  ON v.id = r.venue_id
  JOIN users  au ON au.id = r.user_id
  JOIN (
        SELECT 'ashesi-library' AS slug, 'reviewer2@accessable.test' AS from_email, 'Good, but upstairs is hard' AS title, 'kofi.boateng@accessable.test' AS to_email
  UNION ALL SELECT 'ashesi-engineering-building', 'reviewer3@accessable.test', 'Spacious workshops',            'abena.darko@accessable.test'
  UNION ALL SELECT 'ashesi-cafeteria',            'reviewer2@accessable.test', 'Good food, tight seating',      'yaw.ofori@accessable.test'
  UNION ALL SELECT 'ashesi-amphitheatre',         'user@accessable.test',      'Great events, steps to seats',  'akosua.agyemang@accessable.test'
  UNION ALL SELECT 'ashesi-amphitheatre',         'reviewer3@accessable.test', 'Lovely venue',                  'kwesi.appiah@accessable.test'
  UNION ALL SELECT 'ashesi-sports-field',         'reviewer2@accessable.test', 'Fun but hard to reach',         'nana.yeboah@accessable.test'
  UNION ALL SELECT 'ashesi-on-campus-housing',    'reviewer3@accessable.test', 'No lift to upper floors',       'kofi.boateng@accessable.test'
  UNION ALL SELECT 'berekuso-off-campus-housing', 'reviewer2@accessable.test', 'Affordable but not accessible', 'abena.darko@accessable.test'
  UNION ALL SELECT 'ashesi-stem-building',        'reviewer2@accessable.test', 'Fully accessible',              'yaw.ofori@accessable.test'
  UNION ALL SELECT 'ashesi-stem-building',        'reviewer3@accessable.test', 'Very good',                     'akosua.agyemang@accessable.test'
  UNION ALL SELECT 'ashesi-the-hive',             'user@accessable.test',      'Welcoming space',               'kwesi.appiah@accessable.test'
  UNION ALL SELECT 'rose-garden-restaurant',      'reviewer3@accessable.test', 'Ask about the toilets',         'nana.yeboah@accessable.test'
  UNION ALL SELECT 'kwame-nkrumah-memorial-park', 'reviewer2@accessable.test', 'Museum upstairs is harder',     'kofi.boateng@accessable.test'
  ) m ON m.slug = v.slug AND m.from_email = au.email AND m.title = r.title
  JOIN users nu ON nu.email = m.to_email
   SET r.user_id = nu.id;

-- 3. Opening hours (sample values, Ghana time) --------------------------
-- Format: "Mon-Fri 07:00-22:00; Sat 08:00-18:00; Sun closed"
--         "Daily 06:00-19:00", "Daily 24 hours", "Mon,Wed 09:00-12:00,14:00-17:00"
UPDATE venues SET opening_hours = 'Mon-Fri 07:00-23:00; Sat 09:00-18:00; Sun 13:00-22:00' WHERE slug = 'ashesi-library'              AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Fri 07:00-21:00; Sat 08:00-14:00; Sun closed'      WHERE slug = 'ashesi-engineering-building' AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Fri 06:30-21:00; Sat-Sun 07:30-20:00'              WHERE slug = 'ashesi-cafeteria'            AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Daily 07:00-22:00'                                     WHERE slug = 'ashesi-amphitheatre'         AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Daily 06:00-19:00'                                     WHERE slug = 'ashesi-sports-field'         AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Daily 24 hours'                                        WHERE slug = 'ashesi-on-campus-housing'    AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Fri 07:00-22:00; Sat 08:00-18:00; Sun closed'      WHERE slug = 'ashesi-stem-building'        AND opening_hours IS NULL;
UPDATE venues SET opening_hours = 'Mon-Fri 08:00-20:00; Sat 10:00-16:00; Sun closed'      WHERE slug = 'ashesi-the-hive'             AND opening_hours IS NULL;

COMMIT;

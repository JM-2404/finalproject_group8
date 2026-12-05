-- =====================================================================
-- AccessAble: Academic City sample reviews + a better Engineering Building
-- Safe to run on the live database. Run it once, AFTER
-- update-reviewers-and-hours.sql and update-academic-city-features.sql.
--
-- 1. Adds 14 sample reviews to the Academic City venues, written by the
--    sample reviewers. Each review matches that venue's sample features.
--    A reviewer who already reviewed a venue is skipped (INSERT IGNORE).
-- 2. (Engineering Building changes now live in fix-engineering-academic-city.sql)
-- All of this is SAMPLE data for the prototype.
-- =====================================================================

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

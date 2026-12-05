-- =====================================================================
-- AccessAble: Academic City (and Ashesi Gym) get the same extras
-- Safe to run on the live database. Run it once, after the earlier scripts.
--
-- 1. Puts Academic City University College on the map. Its buildings use
--    the campus pin until they get their own coordinates.
--    Source: unirank.org map of Academic City University College.
-- 2. Opening hours for the Academic City venues and the Ashesi Gym,
--    only where none are saved. These are SAMPLE hours: please correct them.
--
-- Not included on purpose:
--  - Feature notes: every Academic City feature is still "Not yet verified",
--    so notes describing ramps or lifts there would be made up.
--  - Reviews: Academic City has no sample reviews to rename or spread out.
-- =====================================================================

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

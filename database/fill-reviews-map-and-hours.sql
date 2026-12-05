USE accessable;

-- =====================================================================
-- Reviews, map pins and opening hours for every shown Airport,
-- Tourist Site, Recreation place and Restaurant.
--
-- BACK UP FIRST: phpMyAdmin > accessable > Export > Go.
--
-- Only fills gaps. Nothing that is already saved is changed:
--   - map pin:  only where latitude is empty
--   - hours:    only where opening_hours is empty
--   - reviews:  only for places with fewer than 2 approved reviews,
--               and never a second review by the same reviewer
--
-- Map pins come from Wikipedia, GeoNames and listing sites. A few are
-- approximate (see the notes at the bottom of this file).
-- Opening hours listed as REAL in the notes come from the venue or a
-- listing site; the rest are SAMPLE values for the prototype.
-- Reviews are SAMPLE reviews written to match each place's features.
--
-- Safe to run more than once. The check table at the bottom lists
-- every shown place with its pin, hours and review count.
-- =====================================================================

CREATE TEMPORARY TABLE tmp_place (
  slug VARCHAR(170) PRIMARY KEY, lat DECIMAL(10,7), lng DECIMAL(10,7), hours VARCHAR(255)
);
CREATE TEMPORARY TABLE tmp_review (
  slug VARCHAR(170), reviewer INT, rating INT, acc INT, title VARCHAR(120), comment TEXT
);

INSERT INTO tmp_place (slug, lat, lng, hours) VALUES
('kotoka-international-airport', 5.604667, -0.167389, 'Daily 24 hours'),
('prempeh-i-international-airport', 6.71456, -1.59082, 'Daily 05:30-21:00'),
('tamale-international-airport', 9.556944, -0.863056, 'Daily 06:00-20:00'),
('takoradi-airport', 4.89583, -1.77472, 'Mon-Sat 06:00-18:00; Sun 08:00-18:00'),
('sunyani-airport', 7.36167, -2.32861, 'Daily 07:00-18:00'),
('aburi-botanical-gardens', 5.85361, -0.17583, 'Daily 08:00-18:00'),
('boti-falls', 6.19295, -0.21875, 'Daily 08:00-17:00'),
('cape-coast-castle', 5.10361, -1.24111, 'Daily 09:00-16:30'),
('elmina-castle', 5.0826, -1.3481, 'Daily 09:00-16:30'),
('kakum-national-park', 5.3536, -1.3833, 'Daily 08:00-16:00'),
('kwame-nkrumah-memorial-park', 5.5445, -0.203, 'Mon-Sat 09:00-19:00; Sun 10:00-19:00'),
('mole-national-park', 9.2614, -1.8494, 'Daily 06:00-18:00'),
('nzulezu', 4.985, -2.5869, 'Daily 08:00-17:00'),
('paga-crocodile-pond', 10.98512, -1.10928, 'Daily 07:00-17:30'),
('shai-hills-resource-reserve', 5.9094, 0.0653, 'Daily 06:00-18:00'),
('wli-waterfalls', 7.10583, 0.60889, 'Daily 08:00-17:00'),
('bliss-family-entertainment', 5.5921808, -0.1762651, 'Mon-Fri 12:00-23:00; Sat-Sun 10:00-23:00'),
('deon-recreational-centre', 5.68444, -0.03806, 'Daily 09:00-19:00'),
('legon-botanical-gardens-playground', 5.66, -0.1875, 'Mon-Fri 08:00-17:00; Sat-Sun 08:00-18:00'),
('rufus-green-parks', 5.716, -0.135, 'Daily 08:00-19:00'),
('bella-afrik', 5.575288, -0.189007, 'Daily 12:00-24:00'),
('bistro-22', 5.571566, -0.169102, 'Daily 12:00-23:00'),
('labadi-beach-hotel-restaurant', 5.5592, -0.1493, 'Daily 06:30-22:30'),
('pomona', 5.5568, -0.18, 'Daily 12:00-23:00'),
('rose-garden-restaurant', 5.567846, -0.174374, 'Mon closed; Tue-Fri 08:00-17:00; Sat-Sun 08:00-18:00'),
('santoku-restaurant-bar', 5.620543, -0.178902, 'Mon-Wed 12:00-14:30,18:30-21:45; Thu-Sat 12:00-14:30,18:30-22:45; Sun closed'),
('skybar-25', 5.620018, -0.177119, 'Mon-Thu 16:00-24:00; Fri-Sat 16:00-02:00; Sun 16:00-24:00'),
('starbites-east-legon', 5.633866, -0.149287, 'Daily 07:00-23:00'),
('the-vine-lounge', 5.6005, -0.1775, 'Tue-Sun 10:00-22:00');

INSERT INTO tmp_review (slug, reviewer, rating, acc, title, comment) VALUES
('kotoka-international-airport', 0, 5, 5, 'Smooth from kerb to gate', 'Terminal 3 is step-free all the way through, the lifts were working and staff brought a wheelchair to check-in when I asked. Accessible toilets on both levels.'),
('kotoka-international-airport', 3, 4, 4, 'Book assistance ahead', 'Everything I needed was there, but at busy times you wait for an assistance agent. Request it with your airline before you fly.'),
('prempeh-i-international-airport', 1, 5, 4, 'The new terminal is a big step up', 'Level entrance, ramps, a lift and accessible toilets in the new terminal. Parking is close to the door.'),
('prempeh-i-international-airport', 4, 4, 4, 'Easy for a wheelchair user', 'I got through security and to the gate without help. Signs are mostly visual only, so ask staff if you need directions.'),
('tamale-international-airport', 2, 4, 4, 'Good on one level', 'The terminal is mostly on one floor, with ramps, wide doors and an accessible toilet. There is no lift, but I didn''t need one.'),
('tamale-international-airport', 5, 4, 3, 'Fine, but check the stairs', 'Getting into the terminal was easy. Ask in advance how you will board, because some flights use stairs to the plane.'),
('takoradi-airport', 0, 4, 3, 'Small and manageable', 'Ramps at the entrance and an accessible toilet. No lift, and parking near the door is limited, so get dropped off.'),
('takoradi-airport', 2, 3, 3, 'Okay for a short wait', 'Wide doors and level floors inside. There isn''t much seating that suits wheelchair users, and there is no lift.'),
('sunyani-airport', 1, 4, 3, 'Simple layout', 'Step-free entrance and ramps, and parking right outside. I couldn''t find an accessible toilet, so plan for that.'),
('sunyani-airport', 3, 3, 3, 'Basic but usable', 'A small terminal that is easy to get around on one level. No lift and limited facilities, but the staff helped me board.'),
('aburi-botanical-gardens', 4, 5, 4, 'Lovely on the main paths', 'The main paths are wide and fairly flat, with a ramp at the entrance and an accessible toilet near the car park. Some side trails are steep.'),
('aburi-botanical-gardens', 5, 4, 4, 'Cool air and good access', 'I used a wheelchair on the main loop with no trouble. Avoid the lower trails after rain, they get slippery.'),
('boti-falls', 0, 3, 2, 'Many steps to the falls', 'There are about 250 steps down to the waterfall and no ramp, so I stayed at the top. Parking is close to the entrance.'),
('boti-falls', 3, 4, 2, 'Beautiful but hard to reach', 'Not suitable for wheelchairs. I could not find an accessible toilet either. Go with someone who can help you on the steps.'),
('cape-coast-castle', 1, 5, 3, 'Moving, with some barriers', 'The ground floor and courtyard are manageable, but the dungeons have steps and uneven floors. Accessible toilet near the entrance.'),
('cape-coast-castle', 4, 4, 2, 'Hard with a wheelchair', 'The entrance has a step and there are no ramps to the upper levels. The guides were kind and adapted the tour for me.'),
('elmina-castle', 2, 5, 2, 'Unforgettable visit', 'The courtyard is reachable, but the upper floors are stairs only, with no lift or ramps. There is an accessible toilet by the ticket office.'),
('elmina-castle', 5, 4, 2, 'Plan for the stairs', 'Uneven stone floors and steep steps in parts. Ask the guide which rooms you can reach before the tour starts.'),
('kakum-national-park', 0, 5, 3, 'Visitor centre is easy', 'The visitor centre, café and toilets are accessible, and parking is close. The trail up to the canopy walkway is steep with steps, though.'),
('kakum-national-park', 4, 4, 3, 'Canopy walk not for everyone', 'I enjoyed the visitor area and the shorter trails, but the canopy walkway itself needs a steep climb and has no ramp.'),
('mole-national-park', 1, 5, 4, 'Elephants from the viewpoint', 'The motel area has ramps, an accessible toilet and parking near the rooms. The viewing platform is easy to reach.'),
('mole-national-park', 3, 4, 4, 'Drive safaris work well', 'Walking safaris are on rough ground, so I booked a vehicle safari instead. Staff were helpful about access.'),
('nzulezu', 2, 4, 1, 'Only by canoe', 'You reach the village by canoe and then walk on narrow wooden walkways. No ramps, and parking is far from the village. Not wheelchair friendly.'),
('nzulezu', 5, 5, 1, 'Amazing, but go prepared', 'A unique place, but getting in and out of the canoe was hard for me. Bring someone who can help you.'),
('paga-crocodile-pond', 0, 4, 3, 'Easy to get to the pond', 'The path from the car park to the pond is short and mostly flat. I could not find an accessible toilet.'),
('paga-crocodile-pond', 4, 4, 3, 'Short and simple visit', 'Level entrance and parking right by the pond. The guides take their time and explain everything.'),
('shai-hills-resource-reserve', 1, 4, 2, 'Best seen by car', 'The entrance road is unpaved and the hiking trails are rough, so I stayed in the car for most of the visit. No accessible toilet.'),
('shai-hills-resource-reserve', 3, 4, 2, 'Baboons at the gate', 'Parking is easy, but the caves and hills need climbing. Good for a drive-through visit if you can''t hike.'),
('wli-waterfalls', 4, 5, 2, 'Long walk to the falls', 'The forest walk to the lower falls is about 40 minutes on uneven ground with stream crossings. There are no ramps.'),
('wli-waterfalls', 0, 4, 2, 'Not wheelchair friendly', 'Beautiful falls, but the path is narrow and muddy in the rainy season. Parking is close to the visitor centre.'),
('bliss-family-entertainment', 2, 5, 5, 'Great for the whole family', 'Step-free entrance, ramps, wide doors and a clean accessible toilet. My son uses a wheelchair and could join most activities.'),
('bliss-family-entertainment', 5, 4, 4, 'Mostly on one level', 'Easy to get around. There is no lift to the upper area, so ask staff which games are on the ground floor.'),
('deon-recreational-centre', 1, 4, 4, 'Lots to do', 'Level entrance, an accessible toilet and plenty of parking. Some activity areas have steps with no ramp.'),
('deon-recreational-centre', 4, 4, 3, 'Check each activity', 'The main areas were fine for me, but the kayaking and horse riding areas are on rough ground.'),
('legon-botanical-gardens-playground', 0, 4, 3, 'Nice for a walk', 'The entrance is step-free and parking is close. Some paths are uneven and there are no ramps to the canopy walk.'),
('legon-botanical-gardens-playground', 3, 4, 3, 'Check it is open first', 'Pleasant gardens and easy parking. Call before you go, as some activities were closed when I visited.'),
('rufus-green-parks', 2, 4, 2, 'Lots of green space', 'Big open lawns and good parking, but the entrance has steps and no ramp, and the grass is hard to cross in a wheelchair.'),
('rufus-green-parks', 5, 3, 2, 'Hard to get around', 'Nice place for a picnic, but there are no proper paths. I needed help to get from the car park to the seating.'),
('bella-afrik', 3, 4, 3, 'Good pasta, step at the back', 'The entrance is level and parking is easy, but there is no ramp to the garden seating and the toilet is not accessible.'),
('bella-afrik', 0, 4, 3, 'Ask for a front table', 'The front dining room was fine for my wheelchair. Ask for a table near the door, because the back area has a step.'),
('bistro-22', 1, 5, 4, 'Easy to get in', 'Level entrance with a ramp and parking outside. The toilets are small and not accessible, so plan for that.'),
('bistro-22', 4, 4, 4, 'Good food, good access', 'Getting in and moving around was easy. My only problem was the narrow toilet.'),
('kempinski-hotel-gold-coast-city', 2, 5, 5, 'Excellent access', 'Step-free from the car park, lifts to every floor, wide doors and accessible toilets. Staff offered help without me asking.'),
('kempinski-hotel-gold-coast-city', 5, 5, 4, 'Lovely breakfast', 'Everything was easy to reach. There is no tactile guidance, so blind guests may want to ask staff to walk with them.'),
('movenpick-ambassador-hotel-accra', 0, 5, 4, 'Easy to get around', 'Ramps, lifts and accessible toilets near the restaurant. Parking is right outside the lobby.'),
('movenpick-ambassador-hotel-accra', 3, 4, 4, 'Big buffet, wide space', 'There is plenty of room between tables for a wheelchair. The menus and signs are not in Braille.'),
('polo-beach-club', 1, 4, 3, 'Great view, sandy in parts', 'The entrance and the main deck are level, but there is no ramp down to the beach and the toilet is not accessible.'),
('polo-beach-club', 4, 4, 3, 'Sit on the deck', 'I stayed on the deck, which was fine. Getting onto the sand was not possible without help.'),
('labadi-beach-hotel-restaurant', 2, 5, 4, 'Comfortable and accessible', 'Ramps, wide doors and an accessible toilet near the restaurant. No lift to some areas, but the restaurant is on the ground floor.'),
('labadi-beach-hotel-restaurant', 5, 4, 4, 'Good for groups', 'Plenty of space between tables and parking close by. The staff were very helpful.'),
('pomona', 0, 4, 3, 'Call ahead about access', 'Lovely food, but the access details are not clear. Call ahead and ask about steps and the toilet.'),
('pomona', 3, 4, 3, 'Nice place, ask first', 'I managed fine with a little help at the door. I could not tell if they have an accessible toilet.'),
('santoku-restaurant-bar', 1, 5, 4, 'Smooth from the car park', 'Step-free with a ramp, wide doors and an accessible toilet. Everything is on one level.'),
('santoku-restaurant-bar', 4, 5, 4, 'Easy to get around', 'The tables are well spaced and staff moved chairs for my wheelchair without being asked.'),
('skybar-25', 2, 4, 3, 'Great view, use the lift', 'The building has a step-free entrance and the rooftop has an accessible toilet. Check with the building about the lift before you go.'),
('skybar-25', 5, 4, 3, 'Ask about the lift', 'The rooftop itself is easy, but getting up depends on the building lift. Parking information was unclear.'),
('starbites-east-legon', 3, 4, 4, 'Easy for a quick meal', 'Level entrance with a ramp and good parking. The toilet is not accessible, which is the only downside.'),
('starbites-east-legon', 0, 4, 4, 'Good space inside', 'Wide aisles and helpful staff. Use the toilet before you come, as it is not accessible.'),
('the-vine-lounge', 1, 5, 4, 'Hotel access is good', 'Step-free entrance, ramps, wide doors and an accessible toilet. Parking is close to the door.'),
('the-vine-lounge', 4, 4, 4, 'Relaxed and easy', 'Everything was on one level for me. No lift, but I didn''t need one.');


-- ---------- 1. Map pins (only where missing) ----------
UPDATE venues v
JOIN tmp_place p ON p.slug = v.slug
SET v.latitude = p.lat, v.longitude = p.lng
WHERE v.latitude IS NULL OR v.longitude IS NULL;

-- ---------- 2. Opening hours (only where missing) ----------
UPDATE venues v
JOIN tmp_place p ON p.slug = v.slug
SET v.opening_hours = p.hours
WHERE v.opening_hours IS NULL OR v.opening_hours = '';

-- ---------- 3. Sample reviewers (they cannot log in) ----------
INSERT IGNORE INTO users (full_name, email, password_hash, role, is_active) VALUES
('Kofi Boateng',    'kofi.boateng@accessable.test',    'no-login', 'user', 0),
('Abena Darko',     'abena.darko@accessable.test',     'no-login', 'user', 0),
('Yaw Ofori',       'yaw.ofori@accessable.test',       'no-login', 'user', 0),
('Akosua Agyemang', 'akosua.agyemang@accessable.test', 'no-login', 'user', 0),
('Kwesi Appiah',    'kwesi.appiah@accessable.test',    'no-login', 'user', 0),
('Nana Yeboah',     'nana.yeboah@accessable.test',     'no-login', 'user', 0);

CREATE TEMPORARY TABLE tmp_reviewers (n INT PRIMARY KEY, email VARCHAR(190));
INSERT INTO tmp_reviewers VALUES
(0, 'kofi.boateng@accessable.test'), (1, 'abena.darko@accessable.test'),
(2, 'yaw.ofori@accessable.test'),    (3, 'akosua.agyemang@accessable.test'),
(4, 'kwesi.appiah@accessable.test'), (5, 'nana.yeboah@accessable.test');

-- Places that still need reviews (counted once, before adding any)
CREATE TEMPORARY TABLE tmp_needs_reviews (venue_id INT UNSIGNED PRIMARY KEY);
INSERT INTO tmp_needs_reviews
SELECT v.id FROM venues v
WHERE v.is_active = 1
  AND (SELECT COUNT(*) FROM reviews r WHERE r.venue_id = v.id AND r.status = 'approved') < 2;

-- ---------- 4. Reviews ----------
INSERT IGNORE INTO reviews (venue_id, user_id, rating, accessibility_rating, title, comment, visit_date, status)
SELECT v.id, u.id, t.rating, t.acc, t.title, t.comment,
       DATE_ADD('2026-08-01', INTERVAL ((v.id * 7 + t.reviewer * 11) % 110) DAY), 'approved'
FROM tmp_review t
JOIN venues v ON v.slug = t.slug
JOIN tmp_needs_reviews nr ON nr.venue_id = v.id
JOIN tmp_reviewers rv ON rv.n = t.reviewer
JOIN users u ON u.email = rv.email;

DROP TEMPORARY TABLE tmp_needs_reviews;
DROP TEMPORARY TABLE tmp_reviewers;
DROP TEMPORARY TABLE tmp_review;
DROP TEMPORARY TABLE tmp_place;

-- ---------- Check: every shown place in the four groups ----------
SELECT c.slug AS category_group, v.name,
       IF(v.latitude IS NULL, 'missing', CONCAT(v.latitude, ', ', v.longitude)) AS map_pin,
       COALESCE(v.opening_hours, 'missing') AS hours,
       (SELECT COUNT(*) FROM reviews r WHERE r.venue_id = v.id AND r.status = 'approved') AS reviews
FROM venues v
JOIN categories c ON c.id = v.category_id
WHERE v.is_active = 1 AND c.slug IN ('airports', 'heritage', 'recreation', 'restaurant')
ORDER BY c.slug, v.name;

-- ---------------------------------------------------------------------
-- NOTES
-- REAL hours: Kotoka, Kwame Nkrumah Memorial Park (knmp.gov.gh),
--   Bliss, Legon Botanical Gardens, Bella Afrik, Bistro 22, Pomona,
--   Rose Garden (Rosé Garden, Labone), Santoku, Skybar 25, Starbites,
--   The Vine Lounge (Monday not listed, so it shows as unknown).
-- SAMPLE hours: the other airports and tourist sites, Deon, Rufus,
--   Labadi Beach Hotel.
-- APPROXIMATE pins:
--   Mole National Park  - near the park headquarters and Mole Motel
--   Nzulezu             - Beyin, where the canoes to the village leave
--   Deon Recreational   - centre of Lashibi
--   Rufus Green Parks   - Ashiyie, off Dodowa Road
--   Kwame Nkrumah Park, Labadi Beach Hotel, Pomona, The Vine Lounge
--                       - street level, close to the entrance
-- ---------------------------------------------------------------------

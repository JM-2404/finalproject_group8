USE accessable;

-- =====================================================================
-- Trim the Airports, Recreation and Tourist Sites lists, and add page
-- content (history, photo, video) for Elmina Castle, Shai Hills and
-- Wli Waterfalls.
--
-- BACK UP FIRST: phpMyAdmin > accessable > Export > Go.
--
-- Venues are HIDDEN (is_active = 0), not deleted. Their reviews,
-- favourites, reports and features stay in the database, and every
-- page already skips hidden venues. To bring one back:
--   UPDATE venues SET is_active = 1 WHERE slug = 'accra-zoo';
--
-- Safe to run more than once. The check table at the bottom shows
-- what is visible in each of the three groups afterwards.
-- =====================================================================

-- ---------- Airports: hide Ho and Wa ----------
UPDATE venues v
JOIN categories c ON c.id = v.category_id AND c.slug = 'airports'
SET v.is_active = 0
WHERE v.slug IN ('ho-airport', 'wa-airport')
   OR v.name IN ('Ho Airport', 'Wa Airport');

-- ---------- Recreation: keep only Bliss, Deon, Rufus, Legon Botanical ----------
UPDATE venues v
JOIN categories c ON c.id = v.category_id AND c.slug = 'recreation'
SET v.is_active = 0
WHERE v.name NOT LIKE 'Bliss%'
  AND v.name NOT LIKE 'Deon%'
  AND v.name NOT LIKE 'Rufus%'
  AND v.name NOT LIKE 'Legon Botanical%';

UPDATE venues v
JOIN categories c ON c.id = v.category_id AND c.slug = 'recreation'
SET v.is_active = 1
WHERE v.name LIKE 'Bliss%'
   OR v.name LIKE 'Deon%'
   OR v.name LIKE 'Rufus%'
   OR v.name LIKE 'Legon Botanical%';

-- ---------- Tourist Sites: hide the seven Prince listed ----------
UPDATE venues v
JOIN categories c ON c.id = v.category_id AND c.slug = 'heritage'
SET v.is_active = 0
WHERE v.slug IN ('national-museum-of-ghana', 'web-du-bois-memorial-centre',
                 'manhyia-palace-museum', 'kumasi-zoo', 'accra-zoo',
                 'bunso-arboretum', 'tafi-atome-monkey-sanctuary')
   OR v.name LIKE 'National Museum%'
   OR v.name LIKE '%Du Bois%'
   OR v.name LIKE 'Manhyia%'
   OR v.name LIKE 'Kumasi Zoo%'
   OR v.name LIKE 'Accra Zoo%'
   OR v.name LIKE 'Bunso%'
   OR v.name LIKE 'Tafi%';

-- Make sure the three kept sites are visible
UPDATE venues
SET is_active = 1
WHERE slug IN ('elmina-castle', 'shai-hills-resource-reserve', 'wli-waterfalls');

-- ---------- Elmina Castle ----------
-- Photo: save the Commons file as assets/venues/elmina-castle.jpg
-- https://commons.wikimedia.org/wiki/File:Castle_Elmina.jpg
INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit, youtube_id)
SELECT id,
 'Elmina Castle was built by the Portuguese in 1482 as São Jorge da Mina, the castle of St George of the Mine. It was the first European trading post on the Gulf of Guinea and is the oldest European building still standing south of the Sahara. It was first used for the gold trade, which gave the Gold Coast its name, and later became one of the main holding places of the transatlantic slave trade. Enslaved Africans were kept in its dungeons and led through the "Door of No Return" onto ships bound for the Americas. The Dutch captured the castle in 1637 and held it until 1872, when it passed to the British. Together with Cape Coast Castle and the other forts and castles of the coast, it became a UNESCO World Heritage Site in 1979. Today it is a museum and a place of remembrance for visitors from Ghana and the African diaspora.',
 'Guided tours of the dungeons, the Door of No Return, the courtyards and the governor''s quarters, a museum and views over Elmina''s fishing harbour',
 'assets/venues/elmina-castle.jpg',
 'Photo: Ace Shogun, CC BY-SA 4.0, via Wikimedia Commons',
 'zJi9OBWsMSI'
FROM venues WHERE slug = 'elmina-castle'
ON DUPLICATE KEY UPDATE
  history = VALUES(history), offerings = VALUES(offerings),
  hero_image = VALUES(hero_image), hero_credit = VALUES(hero_credit),
  youtube_id = VALUES(youtube_id);

-- ---------- Shai Hills Resource Reserve ----------
-- Photo: save the Commons file as assets/venues/shai-hills-resource-reserve.jpg
-- https://commons.wikimedia.org/wiki/File:Shai_Hills,_Shai-Osudoku_(P1100078).jpg
INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit, youtube_id)
SELECT id,
 'Shai Hills Resource Reserve lies in the Shai Osudoku District of the Greater Accra Region, about 57 km from Accra on the Tema-Akosombo road. The Shai people lived on these hills until the British forced them out in 1892, and traces of their settlements can still be found in the reserve. The area was set aside in 1962, became a game production reserve in 1971 and was extended in 1973 to about 51 square kilometres. Its grassland, dry forest and rocky hills are home to olive baboons, kob antelopes, duikers, green monkeys, pythons, bats and zebras brought in from South Africa. It is also an Important Bird Area, with species such as the violet turaco and the red-billed hornbill.',
 'Game viewing, guided nature walks, bird watching, hiking, rock climbing and picnics',
 'assets/venues/shai-hills-resource-reserve.jpg',
 'Photo: Matti Blume, CC BY-SA 4.0, via Wikimedia Commons',
 'Wt8Eiulfczs'
FROM venues WHERE slug = 'shai-hills-resource-reserve'
ON DUPLICATE KEY UPDATE
  history = VALUES(history), offerings = VALUES(offerings),
  hero_image = VALUES(hero_image), hero_credit = VALUES(hero_credit),
  youtube_id = VALUES(youtube_id);

-- ---------- Wli Waterfalls ----------
-- Photo: save the Commons file as assets/venues/wli-waterfalls.jpg
-- https://commons.wikimedia.org/wiki/File:Wli-falls.jpg
-- (copy the author and licence from that page into hero_credit below)
INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit, youtube_id)
SELECT id,
 'Wli Waterfalls, known locally as Agumatsa, meaning "allow me to flow", is in the Hohoe Municipality of the Volta Region, about 20 km from Hohoe. It is the highest waterfall in Ghana and one of the tallest in West Africa, with an upper fall of about 80 metres and a lower fall of about 65 metres. Local tradition says hunters first found the falls when they mistook the sound of the water for a talking drum. The falls sit inside the Agumatsa Wildlife Sanctuary, where the forest walk passes butterflies, birds and monkeys, and a large colony of fruit bats lives on the cliffs. The water is strongest in the rainy season from May to October, while the dry season brings clearer water and easier paths.',
 'Forest walk to the lower falls, a steeper hike to the upper falls, swimming at the base, bird and bat watching, and photography',
 'assets/venues/wli-waterfalls.jpg',
 'Photo: Wikimedia Commons',
 'WgcfAYm5Ad0'
FROM venues WHERE slug = 'wli-waterfalls'
ON DUPLICATE KEY UPDATE
  history = VALUES(history), offerings = VALUES(offerings),
  hero_image = VALUES(hero_image), hero_credit = VALUES(hero_credit),
  youtube_id = VALUES(youtube_id);

-- ---------- Check: what is visible now ----------
SELECT c.slug AS category_group,
       v.name,
       IF(v.is_active = 1, 'shown', 'hidden') AS state,
       IF(vc.youtube_id IS NULL, '', vc.youtube_id) AS video,
       IF(vc.hero_image IS NULL, '', vc.hero_image) AS photo
FROM venues v
JOIN categories c ON c.id = v.category_id
LEFT JOIN venue_content vc ON vc.venue_id = v.id
WHERE c.slug IN ('airports', 'recreation', 'heritage')
ORDER BY c.slug, v.is_active DESC, v.name;

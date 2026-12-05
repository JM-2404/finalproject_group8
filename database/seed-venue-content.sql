USE accessable;

-- Venue page content (history, what it offers, photos, video).
-- Run AFTER migration-explore-3.sql. Safe to run more than once.

-- ===== Cape Coast Castle =====
INSERT INTO venue_content (venue_id, history, offerings, hero_image)
SELECT id,
 'Cape Coast Castle began as a Portuguese trading post called Cabo Corso, meaning "Short Cape", in 1555. In 1653 the Swedish Africa Company built a timber fort on the site and named it Carolusborg after King Charles X Gustav. The fort changed hands between Danish, Dutch and Swedish traders before the British took it in 1664 and renamed it Cape Coast Castle. The British rebuilt it in stone, with major work in 1699 and again between 1760 and 1790, which gave it its present shape. Over the centuries the castle became a major holding place in the transatlantic slave trade, where enslaved Africans were held in dungeons before being shipped across the Atlantic. From 1821 it was for a time the seat of government of the British Gold Coast colony, until the capital moved to Accra in 1877. The castle became a UNESCO World Heritage Site in 1979 and is now a museum that welcomes visitors from across Ghana and the African diaspora.',
 'Guided tours of the castle, its dungeons and Dalzel Tower, a museum and a gift shop',
 'assets/venues/cape-coast-castle/cape-coast-castle.webp'
FROM venues WHERE slug = 'cape-coast-castle'
ON DUPLICATE KEY UPDATE history = VALUES(history), offerings = VALUES(offerings), hero_image = VALUES(hero_image);

UPDATE venue_content
SET hero_credit = 'Image: worldplacesexplained.com (found via web search, rights belong to the owner, temporary)'
WHERE venue_id = (SELECT id FROM venues WHERE slug = 'cape-coast-castle');

-- ===== Kwame Nkrumah Memorial Park =====
INSERT INTO venue_content (venue_id, history, offerings, hero_image)
SELECT id,
 'Kwame Nkrumah Memorial Park stands on the former British colonial Polo Grounds in Accra, the spot where Kwame Nkrumah declared Ghana''s independence on 6 March 1957. After his death, Nkrumah was first buried in Guinea and later in his hometown of Nkroful in the Western Region. In 1992 his remains were brought to Accra and laid to rest in a marble mausoleum at the park, which opened to the public the same year. The mausoleum, designed by Dr. E. G. A. Don Arthur, also holds the remains of his wife, Fathia Nkrumah. A bronze statue of Nkrumah stands in front of it, and a museum holds photographs, books, gifts and personal belongings that tell the story of his life and of the struggle for independence. The park covers about 5.3 acres. It was redeveloped between 2022 and 2023, with an expanded museum, a presidential library and a refurbished mausoleum, and was commissioned on 4 July 2023.',
 'Mausoleum, museum, bronze statue of Nkrumah, presidential library and green gardens',
 'assets/venues/kwame-nkrumah-memorial-park/kwame-nkrumah-memorial-park.avif'
FROM venues WHERE name = 'Kwame Nkrumah Memorial Park'
ON DUPLICATE KEY UPDATE history = VALUES(history), offerings = VALUES(offerings), hero_image = VALUES(hero_image);


INSERT INTO venue_content (venue_id, history, offerings, hero_image)
SELECT id,
 'Mole National Park is located in the Savannah Region of northern Ghana, near Damongo. The area was first set aside as a wildlife reserve in 1958 and was officially designated a National Park in 1971. It is Ghana''s largest national park, covering approximately 4,577 square kilometres. The park lies within the Guinea savanna ecosystem, with open grasslands, woodland and forests along rivers and streams. It is home to a wide variety of wildlife, including elephants, buffaloes, antelopes, baboons and more than 300 recorded bird species. The park also has historical significance because ancient caravan routes used for trade and the transportation of enslaved people passed through the area.',
 'Wildlife viewing, guided walking safaris, elephant watching, bird watching, nature walks and scenic views of the savanna landscape',
 'assets/venues/mole-national-park.jpg'
FROM venues
WHERE name = 'Mole National Park'
ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image);


    INSERT INTO venue_content (venue_id, history, offerings, hero_image)
SELECT id,
 'Boti Falls is a popular natural attraction located near Boti in the Eastern Region of Ghana. The waterfall is surrounded by lush vegetation and rocky landscapes, making it a beautiful destination for nature lovers and tourists. It is widely known for its two waterfalls, traditionally referred to as the male and female falls. During the rainy season, the two waterfalls flow strongly and meet at the bottom, creating a spectacular natural sight. The area also has other attractions, including the famous Umbrella Rock and the Three-Headed Palm Tree. Visitors can enjoy the scenery, explore the surrounding forest and learn about the cultural stories associated with the falls.',
 'Waterfall viewing, guided nature walks, hiking, photography, sightseeing and visits to nearby attractions such as Umbrella Rock',
 'assets/venues/boti-falls-ghana.jpg'
FROM venues
WHERE name = 'Boti Falls'
ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image); 



INSERT INTO venue_content
    (venue_id, history, offerings, hero_image, hero_credit, youtube_id)

SELECT id,
 'Nzulezu is a traditional stilt village located near Beyin in the Western Region of Ghana. The village is built on Lake Tadane, with houses, walkways and other structures supported by wooden stilts above the water. The name Nzulezu means surface of water. According to local tradition, the ancestors of the community migrated to the area after following a snail. The village is known for its unique way of life, where residents depend on the lake for transportation, fishing and other daily activities. Nzulezu is an important cultural and tourist attraction in Ghana.',
 'Boat tours, cultural experiences, guided village visits, photography, sightseeing and learning about traditional life on the lake',
 'assets/venues/nzulezu.webp',
 'Photo: Cultural Creatives',
 'zHijlzQEklU'

FROM venues
WHERE name = 'Nzulezu'

ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image),
    hero_credit = VALUES(hero_credit),
    youtube_id = VALUES(youtube_id);



INSERT INTO venue_content (venue_id, history, offerings, hero_image)
SELECT id,
 'Legon Botanical Gardens is a popular nature and recreation centre located in Haatso, near the University of Ghana in Accra. The gardens provide a green and peaceful environment where visitors can enjoy nature and outdoor activities away from the busy city. The site features natural vegetation, trees and open spaces that support relaxation, recreation and environmental education. It has become a popular destination for families, students, tourists and nature lovers looking for outdoor experiences in Accra.',
 'Canopy walk, bird watching, nature walks, cycling, kayaking, children''s playground, picnics, outdoor recreation and family activities',
 'assets/venues/legon-botanical-gardens.webp'
FROM venues
WHERE name = 'Legon Botanical Gardens'
ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image);



INSERT INTO venue_content (venue_id, history, offerings, hero_image, hero_credit)
SELECT id,
 'Santoku is an upscale Japanese restaurant located in Accra, Ghana. It is known for its modern Japanese dining experience, stylish atmosphere and carefully prepared dishes. The restaurant combines traditional Japanese culinary influences with contemporary presentation, creating a unique dining experience for guests. It is a popular destination for people looking for quality Japanese cuisine, special occasions and fine dining.',
 'Japanese cuisine, sushi, sashimi, ramen, teppanyaki, grilled dishes, cocktails, drinks and fine dining experiences',
 'assets/venues/santoku.jpeg',
 'Photo: TikTok'
FROM venues
WHERE name = 'Santoku'
ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image),
    hero_credit = VALUES(hero_credit);



INSERT INTO venue_content
(venue_id, history, offerings, hero_image, hero_credit)
VALUES (
    73,
    'Pomona is a restaurant in Accra, Ghana, known for its Italian-inspired dining experience. It provides a welcoming atmosphere where guests can enjoy carefully prepared meals, quality ingredients and a relaxed dining environment. It is a popular choice for dining out and social occasions.',
    'Italian cuisine, pasta, pizza, salads, desserts, wines, cocktails and other beverages',
    'assets/venues/Pomona.jpg',
    'Photo: TikTok'
)
ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image),
    hero_credit = VALUES(hero_credit);


INSERT INTO venue_content
(venue_id, history, offerings, hero_image, hero_credit)
VALUES (
    74,
    'Labadi Beach Hotel Restaurant is part of the Labadi Beach Hotel in Accra, Ghana. It offers guests a dining experience in a well-established beachfront hotel setting. The restaurant provides a welcoming environment for hotel guests, visitors and people looking to enjoy meals and refreshments.',
    'Local Ghanaian cuisine, international dishes, seafood, buffet dining, breakfast, lunch, dinner, desserts and beverages',
    'assets/venues/labadi-beach-hotel.jpg',
    'Photo: TikTok'
)
ON DUPLICATE KEY UPDATE
    history = VALUES(history),
    offerings = VALUES(offerings),
    hero_image = VALUES(hero_image),
    hero_credit = VALUES(hero_credit);
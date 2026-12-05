USE accessable;

-- Content for the venue pages. Run AFTER migration-explore-2.sql. Run once.

-- One row per venue: history, what it offers, background photo and video
CREATE TABLE IF NOT EXISTS venue_content (
  venue_id INT UNSIGNED NOT NULL PRIMARY KEY,
  history TEXT NULL,
  offerings VARCHAR(255) NULL,       -- type of food (restaurants) or what the place offers
  hero_image VARCHAR(255) NULL,      -- background photo path, e.g. assets/venues/kakum/hero.jpg
  hero_credit VARCHAR(255) NULL,     -- photographer / licence line
  youtube_id VARCHAR(20) NULL,       -- only the video id, e.g. dQw4w9WgXcQ
  CONSTRAINT fk_vc_venue FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Many rows per venue: the photo gallery
CREATE TABLE IF NOT EXISTS venue_images (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  venue_id INT UNSIGNED NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  caption VARCHAR(255) NULL,
  credit VARCHAR(255) NULL,
  sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0,
  INDEX idx_vi_venue (venue_id, sort_order),
  CONSTRAINT fk_vi_venue FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE CASCADE
) ENGINE=InnoDB;

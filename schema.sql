-- RoomGuard — MySQL schema (XAMPP / phpMyAdmin: import this file).
-- Two related tables, as the UAS rubric asks:
--   samples     = the 2,000-row dataset (1,500 UCI + 500 Phyphox)
--   predictions = every prediction made on the web, linked to the dataset
--                 row with the same readings through sample_id (FK).
-- Deleting a sample keeps its predictions: the link is cleared (SET NULL).

CREATE DATABASE IF NOT EXISTS roomguard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roomguard;

CREATE TABLE IF NOT EXISTS samples (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    light_lux        DECIMAL(10, 2) NOT NULL,
    sound_db         DECIMAL(10, 2) NOT NULL,
    occupancy        VARCHAR(10) NOT NULL,
    occupancy_binary TINYINT(1) NOT NULL,
    source           VARCHAR(50) NOT NULL,
    session          VARCHAR(100) NOT NULL DEFAULT '',
    recorded_at      DATETIME NULL,
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_light_sound (light_lux, sound_db)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS predictions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sample_id   INT UNSIGNED NULL,
    light_lux   DECIMAL(10, 2) NOT NULL,
    sound_db    DECIMAL(10, 2) NOT NULL,
    result      VARCHAR(10) NOT NULL,
    probability DECIMAL(5, 4) NOT NULL,
    note        VARCHAR(200) NOT NULL DEFAULT '',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_predictions_sample
        FOREIGN KEY (sample_id) REFERENCES samples (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB;

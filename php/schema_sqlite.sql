-- RoomGuard — SQLite schema (used automatically on first run).
-- Same three tables as schema.sql (MySQL), with the same relation:
--   samples     = the 2,000-row dataset (1,500 UCI + 500 Phyphox)
--   predictions = every prediction made on the web, linked to the dataset
--                 row with the same readings through sample_id (FK).
--   media       = Record live videos and photos uploaded to the server.
-- Deleting a sample keeps its predictions: the link is cleared (SET NULL).
-- The app runs these statements itself the first time it connects
-- (see rg_init_sqlite_schema() in config.php), so you only need this
-- file if you want to create the database by hand.

CREATE TABLE IF NOT EXISTS samples (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    light_lux        REAL NOT NULL,
    sound_db         REAL NOT NULL,
    occupancy        TEXT NOT NULL,
    occupancy_binary INTEGER NOT NULL,
    source           TEXT NOT NULL,
    session          TEXT NOT NULL DEFAULT '',
    recorded_at      TEXT NULL,
    created_at       TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS predictions (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    sample_id   INTEGER NULL REFERENCES samples(id) ON DELETE SET NULL ON UPDATE CASCADE,
    light_lux   REAL NOT NULL,
    sound_db    REAL NOT NULL,
    result      TEXT NOT NULL,
    probability REAL NOT NULL,
    note        TEXT NOT NULL DEFAULT '',
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_light_sound ON samples (light_lux, sound_db);

CREATE TABLE IF NOT EXISTS media (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    kind        TEXT NOT NULL,
    filename    TEXT NOT NULL,
    mime        TEXT NOT NULL,
    size_bytes  INTEGER NOT NULL,
    light_lux   REAL NOT NULL,
    sound_db    REAL NOT NULL,
    occupancy   TEXT NOT NULL,
    recorded_at TEXT NULL,
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

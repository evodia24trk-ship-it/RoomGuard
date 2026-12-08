<?php
// RoomGuard — database connection (PDO).
//
// Default: SQLite. The file roomguard.db is created automatically on the
// first run, so the app works out of the box with the built-in server:
//     php -S localhost:8000 -t php
// To use MySQL instead (XAMPP), set the environment variable
// ROOMGUARD_DB_DRIVER=mysql before starting Apache, or set it in
// .htaccess / your server config. MySQL settings below (or the
// ROOMGUARD_DB_* environment variables) are only used in that case.
declare(strict_types=1);

define('DB_DRIVER', getenv('ROOMGUARD_DB_DRIVER') ?: 'sqlite');
define('DB_HOST', getenv('ROOMGUARD_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('ROOMGUARD_DB_NAME') ?: 'roomguard');
define('DB_USER', getenv('ROOMGUARD_DB_USER') ?: 'root');
define('DB_PASS', getenv('ROOMGUARD_DB_PASS') ?: '');
define('DB_SQLITE_FILE', __DIR__ . '/roomguard.db');

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        if (DB_DRIVER === 'mysql') {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } else {
            $pdo = new PDO(
                'sqlite:' . DB_SQLITE_FILE,
                null,
                null,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            // Foreign keys are off by default in SQLite — switch them on,
            // otherwise ON DELETE SET NULL on predictions.sample_id would
            // silently do nothing.
            $pdo->exec('PRAGMA foreign_keys = ON');
            rg_init_sqlite_schema($pdo);
        }
    }
    return $pdo;
}

/** Create the tables for SQLite (same shape as schema.sql). */
function rg_init_sqlite_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS samples (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            light_lux REAL NOT NULL,
            sound_db REAL NOT NULL,
            occupancy TEXT NOT NULL,
            occupancy_binary INTEGER NOT NULL,
            source TEXT NOT NULL,
            session TEXT NOT NULL DEFAULT '',
            recorded_at TEXT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS predictions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            sample_id INTEGER NULL REFERENCES samples(id) ON DELETE SET NULL ON UPDATE CASCADE,
            light_lux REAL NOT NULL,
            sound_db REAL NOT NULL,
            result TEXT NOT NULL,
            probability REAL NOT NULL,
            note TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS media (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            kind TEXT NOT NULL,
            filename TEXT NOT NULL,
            mime TEXT NOT NULL,
            size_bytes INTEGER NOT NULL,
            light_lux REAL NOT NULL,
            sound_db REAL NOT NULL,
            occupancy TEXT NOT NULL,
            recorded_at TEXT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_light_sound ON samples (light_lux, sound_db)');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

function esc(mixed $value): string
{
    // Accepts numbers too: SQLite returns REAL columns as floats,
    // while MySQL returns them as strings.
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

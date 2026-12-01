# RoomGuard — PHP version

The same RoomGuard app as the Flask version in `../app/`, rebuilt in plain PHP
so it matches the UAS rubric: **"Implementasi CRUD dan Integrasi PHP dengan
Database" (40%)** — PHP connected to a database, using a relation between
tables, and full add / view / edit / delete through the web.

What stays the same: the Decision Tree model (gini, max_depth=5,
min_samples_leaf=10), the 2,000-row dataset, all metrics (test accuracy
95.33%), the validation ranges (Light 0–600 Lux, Sound 25–85 dB), the
recommendation texts, the pages, and the English UI. Only the backend
language and database change: Flask + SQLite → PHP + database (SQLite by
default, MySQL on XAMPP).

## How the model runs in PHP

There is no Python on the web server. The trained tree was ported to
if/else rules in `model.php` (`predict_tree()`), generated directly from
`models/decision_tree_roomguard.pkl` — every threshold and every leaf
probability is the trained model's, so a prediction in PHP gives the same
label and the same confidence as the Flask app and the Colab notebook.

## Tables (see `schema.sql` for MySQL, `schema_sqlite.sql` for SQLite)

- `samples` — the 2,000-row dataset (Light, Sound, Occupancy, Source, Session).
- `predictions` — every prediction made on the web, with `sample_id` as a
  foreign key to `samples` (the dataset row with the same readings, when one
  exists). History and Dataset pages show the link with a JOIN; deleting a
  sample clears the link (`ON DELETE SET NULL`) instead of deleting history.

## Run it — quickest way (no setup)

From the project folder:

```
cd roomguard/php
php -S localhost:8000
```

Then open `http://localhost:8000`. The SQLite database file
(`roomguard.db`) is created on its own the first time a page opens. To load
the 2,000-row dataset into it, run once:

```
php import_dataset.php
```

## Run it — XAMPP on Windows (with MySQL)

1. Copy this `php/` folder to `C:\xampp\htdocs\roomguard\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`), go to Import, and import
   `schema.sql` — this creates the `roomguard` database and both tables.
4. Tell the app to use MySQL: set the environment variable
   `ROOMGUARD_DB_DRIVER=mysql` before starting Apache (or add
   `SetEnv ROOMGUARD_DB_DRIVER mysql` in `.htaccess`). If MySQL needs a
   password or a different database name, set `ROOMGUARD_DB_HOST`,
   `ROOMGUARD_DB_NAME`, `ROOMGUARD_DB_USER`, `ROOMGUARD_DB_PASS` the same way.
   The default MySQL user is `root` with an empty password.
5. Import the dataset (one time, in a terminal):
   ```
   cd C:\xampp\htdocs\roomguard
   php import_dataset.php
   ```
   It reads `../data/processed/dataset_roomguard_2000.csv`, so keep the
   `roomguard/` project folder structure, or copy the CSV next to the script
   and adjust the path in the file.
6. Open `http://localhost/roomguard/` — Home, Predict, History, Dataset,
   Model, About. The API is `api.php?action=predict`
   (`POST {"Light_Lux": 180, "Sound_dB": 58}`).

## Record live → private dataset (api.php?action=record)

The static web demo (GitHub Pages) cannot write to GitHub or Google Drive by
itself — it has no server. To save Record live results into the private
dataset, this backend must be running (XAMPP or `php -S`), and the demo posts
each finished recording here:

```
curl -X POST "http://localhost:8000/api.php?action=record" \
  -H "Content-Type: application/json" \
  -d '{"light": 180, "sound": 58, "label": "Terisi", "recorded_at": "2026-12-01 14:20:00"}'
```

- `light` 0–600 Lux, `sound` 25–85 dB, `label` Terisi / Kosong (Occupied /
  Empty are accepted too — the English demo sends those). `recorded_at` is
  optional; when missing, the server time is used. `session` is optional.
- Invalid input is rejected with HTTP 400 and nothing is saved.
- A valid recording is saved as a new row in `samples` with Source
  "Private (Record live)". The reply also includes the model's prediction
  for those readings, so the demo can show Occupied / Empty right away.
- CORS is open (`Access-Control-Allow-Origin: *`), so the demo can post from
  any origin (GitHub Pages, localhost) to this backend.

## Export the private dataset (CSV)

`export_private.php` downloads every Private row — the 500 Phyphox rows plus
all Record live recordings — as a CSV with the same columns as
`data/processed/dataset_private_500.csv`
(`timestamp,Light_Lux,Sound_dB,Occupancy,Source,Session`):

```
curl -o dataset_private.csv "http://localhost:8000/export_private.php"
```

Or click "Download private dataset (CSV)" on the Dataset page. From there the
file can be pushed to GitHub (`data/private/`) or uploaded to Google Drive.
The public UCI rows are never included in this export.

## Quick test (after setup)

| Input | Expected |
| --- | --- |
| 180 Lux, 58 dB | Occupied, ~100% confidence |
| 10 Lux, 36 dB | Empty, 100% confidence |
| 35 Lux, 62 dB | Occupied |
| Light 700 or Sound 10 | Error message, nothing saved |

Then check History (the prediction is there, with its dataset link), change
its Light/Sound values (the result is worked out again from the new values),
delete it (a confirmation appears first), and on the Dataset page add / edit /
delete a sample.

## Files

- `config.php` — database connection (PDO): SQLite by default, MySQL when
  `ROOMGUARD_DB_DRIVER=mysql`; creates the SQLite tables on first run
- `model.php` — the ported Decision Tree, validation, recommendations
- `layout.php` — shared header/footer
- `index.php`, `predict.php`, `history.php`, `dataset.php`, `model_page.php`, `about.php`
- `api.php` — JSON API (`?action=predict`, same shape as Flask `/api/predict`;
  `?action=record` saves a Record live recording into the private dataset);
  `api_predict.php` is a short alias kept for old links
- `export_private.php` — downloads the private dataset as CSV (Phyphox rows
  + Record live recordings, same columns as `dataset_private_500.csv`)
- `schema.sql`, `schema_sqlite.sql`, `import_dataset.php`,
  `assets/style.css` (cream + dark green, same look as the web demo)

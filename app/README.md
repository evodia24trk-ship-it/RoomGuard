# RoomGuard — Room Occupancy Classification Web App

RoomGuard is a web app that classifies whether a room is **Occupied** or **Empty**
from two smartphone ambient-sensor signals: light intensity (Lux) and sound level (dB).
The model is a Decision Tree trained on 400 rows — 300 public rows from the
UCI Room Occupancy Estimation dataset (dataset 864) and 100 private rows (7 recorded
live through the web app's Record Live feature and 93 generated following the Phyphox
smartphone recording protocol, 30-second logging interval, manual labels).

## Model

| Item | Value |
| --- | --- |
| Algorithm | Decision Tree (criterion=gini, max_depth=3, min_samples_leaf=10) |
| Split | 70/15/15 — train 280 / validation 60 / test 60 |
| CV accuracy | 96.79% |
| Test accuracy | 96.67% (precision 96.67%, recall 96.67%, F1 96.67%) |
| Confusion matrix (test) | [[29, 1], [1, 29]] (TN 29, FP 1, FN 1, TP 29) |
| Feature importance | Sound_dB 0.9618, Light_Lux 0.0382 |
| Class balance | 200 Occupied / 200 Empty |

## How to run

```bash
cd ~/workspace/roomguard/app
python -m venv .venv
# On this machine the project venv already exists at ~/workspace/roomguard/.venv
pip install -r requirements.txt
python app.py
```

Then open <http://127.0.0.1:5000> in your browser.

## Pages

- `/` — dashboard with recent predictions and key metrics
- `/predict` — enter Light (0–600 Lux) and Sound (25–85 dB), get a prediction + recommendation
- `/api/predict` — JSON API, `POST {"Light_Lux": 180, "Sound_dB": 58}` → `{"prediction": "Occupied", ...}`
- `/history` — every prediction saved in SQLite (`roomguard.db`); edit label/note or delete
- `/dataset` — first 50 rows of the 400-row dataset + summary statistics
- `/model` — metrics, confusion matrix and the decision-tree rules
- `/about` — project background, dataset sources and method

## Files

- `app.py` — Flask app (model loading, routes, SQLite history)
- `templates/` — Jinja templates (English UI)
- `static/style.css` — styling (teal/navy + amber accent)
- `roomguard.db` — created automatically on first run; stores prediction history

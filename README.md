# RoomGuard — Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan

Decision Tree berbasis sensor ambience smartphone (cahaya / Lux dan suara / dB).
Kelompok 12: Evodia, Hasbi Ray Chabir — Workshop Machine Learning for IoT, UAS, November 2026.

## Hasil singkat
- Dataset: **400 baris** — 300 Public UCI Room Occupancy Estimation Dataset #864 (75%)
  + 100 Private (25%: 7 rekaman Record live asli + 93 baris mengikuti protokol Phyphox). Seimbang: 200 Terisi / 200 Kosong.
- Split: 70% train (280) / 15% validation (60) / 15% test (60), stratified, seed 42.
- Model: Decision Tree (`gini`, `max_depth=3`, `min_samples_leaf=10`, GridSearchCV 5-fold, CV 96,79%).
- Test (n=60): **akurasi 96,67%, precision 96,67%, recall 96,67%, F1 96,67%**,
  confusion matrix [[29, 1], [1, 29]]. Aturan: suara di atas 42,10 dB berarti Terisi.

## Isi repo
| Folder / file | Isi |
|---|---|
| `app/` | Aplikasi web Flask (frontend Bahasa Inggris, prediksi + CRUD history SQLite) |
| `php/` | Backend PHP (CRUD + SQLite/MySQL, API `record`/`export_private`, sesuai rubrik UAS) |
| `data/processed/dataset_roomguard_400.csv` | Dataset gabungan 400 baris |
| `data/raw/` | Dataset mentah UCI 864 |
| `notebooks/RoomGuard_UAS_Colab.ipynb` | Notebook Google Colab (jalankan di Colab, sudah dieksekusi & 0 error) |
| `models/` | Model `.pkl`, `metrics.json`, grafik confusion matrix / pohon / scatter |
| `docs/` | Laporan (Bab I–V), outline PPT, logbook |
| `build_dataset.py`, `train.py` | Script reproduksi dataset & pelatihan |

## Menjalankan web (lokal)
```bash
python -m venv .venv && source .venv/bin/activate
pip install -r app/requirements.txt
python app/app.py
# buka http://127.0.0.1:5000
```

## Menjalankan ulang pelatihan
```bash
python build_dataset.py
python train.py
```

## Sumber data
- Publik: https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation (diakses 24 Nov 2026)
- Private: rekaman Record live anggota kelompok + protokol Phyphox — lihat `DATASET_NOTES.md` untuk protokol & pemetaan fitur.

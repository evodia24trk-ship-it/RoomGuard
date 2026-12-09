# RoomGuard — Rebuild 400 Baris: Laporan Dataset & Training

Dibuat 8 Des 2026, 14:57–15:00 WIB. Semua angka di bawah ini berasal dari run
yang sebenarnya (bukan perkiraan). File 2000 baris TIDAK disentuh — dataset
400 adalah file baru yang berdampingan.

## 1. Komposisi dataset — `data/processed/dataset_roomguard_400.csv`

| Sumber | Baris | Terisi | Kosong |
|---|---|---|---|
| Public — UCI Room Occupancy Estimation Dataset #864 | 300 (75%) | 150 | 150 |
| Private — Record live (rekaman asli server, 8 Des 2026) | 7 | 6 | 1 |
| Private — protokol Phyphox (dari file private 500 lama) | 93 | 44 | 49 |
| **Private total** | **100 (25%)** | **50** | **50** |
| **Total** | **400** | **200** | **200** |

- Publik 300: subset stratified 150/150, seed 42, dari
  `data/processed/dataset_public_1500.csv` (sumber dan link UCI tidak berubah).
- Privat 100: 7 baris asli Record live (kolom Source persis
  `Private (Record live)`, Session `Record live`) + 93 baris protokol yang
  diambil dari `data/private/dataset_private_500.csv` (44 Terisi + 49 Kosong,
  seed 42), sehingga privat 100 seimbang 50/50.
- File terpisah: `data/processed/dataset_private_100.csv` (100 baris, kolom
  timestamp, Light_Lux, Sound_dB, Occupancy, Source, Session).
- Kolom file gabungan sama persis dengan file 2000 baris:
  id, timestamp, Light_Lux, Sound_dB, Occupancy, Occupancy_Binary, Source, Session.
  Diacak (shuffle) seed 42, id 1–400.

### Kejujuran asal-usul privat 100 (wajib dipakai apa adanya di laporan/web)

> Data private 100 baris terdiri dari 7 baris rekaman Record live asli
> (direkam lewat web, 8 Des 2026, tersimpan di server) dan 93 baris yang
> disusun mengikuti protokol Phyphox dari file private lama (seed 42,
> dapat direproduksi dari `build_400.py`) — bukan ekspor mentah dari
> ponsel. Ke-93 baris protokol itu sedang diganti sedikit demi sedikit
> dengan rekaman Record live asli oleh Evdiaa dan Hasbi Ray Chabir; tiap baris
> asalnya tetap terlihat di kolom Source (`Private (Record live)` vs
> `Private (Phyphox)`).

## 2. Rentang kelas (400 baris)

| Kelas | Light (Lux) | Sound (dB) |
|---|---|---|
| Kosong (n=200) | 0–596 (rata-rata 25,9) | 25,0–50,6 (rata-rata 37,9) |
| Terisi (n=200) | 5–595 (rata-rata 188,1) | 36,4–74,4 (rata-rata 55,6) |

Catatan: Lux tertinggi 596 berasal dari baris Record live asli (ruangan
terang tapi kosong, 596 Lux / 25,0 dB, 8 Des 2026 12:32:06). Ada 3 baris
dengan Lux > 420, ketiganya baris Record live asli — sumbu grafik lama
(maks. 420) tidak lagi cukup, lihat §6.

## 3. Pembagian data & prosedur training

Sama persis dengan `train.py`: fitur Light_Lux + Sound_dB, target
Occupancy_Binary, split 70/15/15 stratified seed 42 → **train 280
(140/140), validation 60 (30/30), test 60 (30/30)**. GridSearchCV 5-fold
(StratifiedKFold, seed 42), grid max_depth [3,4,5,6,7,8,None],
min_samples_leaf [5,10,20], criterion [gini, entropy]. Skrip:
`train_400.py` (venv `.venv`, scikit-learn 1.9.1).

## 4. Hasil model

**Parameter terbaik: gini, max_depth 3, min_samples_leaf 10.
CV accuracy (5-fold): 96,79%.**

| Set | n | Akurasi | Precision | Recall | F1 |
|---|---|---|---|---|---|
| Train | 280 | 97,14% | 98,53% | 95,71% | 97,10% |
| Validation | 60 | 93,33% | 100% | 86,67% | 92,86% |
| **Test** | **60** | **96,67% (58/60)** | **96,67%** | **96,67%** | **96,67%** |

**Confusion matrix test (n=60): [[29, 1], [1, 29]]**
— 1 Kosong terbaca Terisi, 1 Terisi terbaca Kosong.

### Akurasi test per sumber

| Sumber (test) | Akurasi | n |
|---|---|---|
| Public (UCI 864) | 100% | 40 (22 Kosong + 18 Terisi) |
| Private total | 90,00% | 20 |
| — Private protokol (Phyphox) | 88,89% | 18 (8 Kosong + 10 Terisi) |
| — Private Record live (asli) | 100% | 2 (keduanya Terisi) |

### Dua baris test yang salah (keduanya protokol, bukan rekaman asli)

1. id 323 — Kosong, 171 Lux, 42,3 dB, PHY-3 Ruang Kelas B → diprediksi Terisi
   (42,3 dB hanya sedikit di atas ambang 42,10 dB).
2. id 360 — Terisi, 161 Lux, 36,4 dB, PHY-5 Ruang Kelas B → diprediksi Kosong
   (ruangan berisi orang tapi sunyi).

### Feature importance

Sound_dB **0,9618** · Light_Lux **0,0382**.

### Aturan pohon (lengkap, dari `export_text`)

```
|--- Sound_dB <= 42.10
|   |--- Light_Lux <= 103.00
|   |   |--- Light_Lux <= 55.50
|   |   |   |--- class: Kosong
|   |   |--- Light_Lux >  55.50
|   |   |   |--- class: Kosong
|   |--- Light_Lux >  103.00
|   |   |--- class: Kosong
|--- Sound_dB >  42.10
|   |--- Light_Lux <= 23.50
|   |   |--- class: Terisi
|   |--- Light_Lux >  23.50
|   |   |--- class: Terisi
```

**Bacaan sederhananya: pohon ini efektif hanya memakai satu ambang —
Sound > 42,10 dB → Terisi, selebihnya Kosong.** Semua cabang Light di
bawahnya bermuara ke kelas yang sama, jadi tidak mengubah keputusan.
Model PHP (`php/model.php`) dan pengklasifikasi JS di web HARUS dibuat
ulang dari aturan ini — aturan lama (multi-ambang dari pohon 2000 baris)
tidak lagi berlaku.

### Catatan jujur soal angka (jangan disembunyikan)

- Akurasi test **96,67% lebih tinggi dari 95,33% lama, tetapi dihitung
  dari hanya 60 baris** — tiap 1 kesalahan = 1,67 poin. Angka ini tidak
  bisa dibandingkan langsung dengan 95,33% dari 300 baris test lama.
- Validation justru lebih lemah: **93,33% (56/60), recall 86,67%** —
  4 baris Terisi publik yang sunyi (36,9–41,6 dB) terlewat. Ini tanda
  variansinya besar pada data sekecil ini.
- Akurasi 100% pada 2 baris Record live di test **tidak membuktikan
  apa-apa** (n=2). Klaim yang jujur: model benar pada kedua baris asli
  yang masuk test, dan semua kesalahannya ada di baris protokol.

## 5. File hasil (semua baru, file lama tidak ditimpa)

| File | Ukuran | Isi |
|---|---|---|
| `data/processed/dataset_private_100.csv` | 7.358 B | Privat 100 (7 asli + 93 protokol) |
| `data/processed/dataset_roomguard_400.csv` | 27.998 B | Dataset gabungan 400 baris |
| `models/decision_tree_roomguard_400.pkl` | 2.297 B | Model Decision Tree (depth 3, 5 leaves; ter-load ulang OK) |
| `models/metrics_400.json` | 1.204 B | Semua metrik + aturan pohon |
| `models/decision_tree_400.png` | 225.792 B | Gambar pohon |
| `models/confusion_matrix_400.png` | 41.098 B | Confusion matrix (n=60) |
| `models/scatter_light_sound_400.png` | 117.582 B | Scatter Light vs Sound (400 baris) |
| `docs/charts_400.json` | 5.275 B | Data grafik (lihat §6) |
| `build_400.py` / `train_400.py` / `build_charts_400.py` | — | Skrip reproduksi (seed 42) |

File yang dilindungi dan terbukti tidak berubah (hanya dibaca):
`dataset_roomguard_2000.csv`, `dataset_public_1500.csv`,
`dataset_private_500.csv`, `dataset_private_recordings_server.csv`,
`models/decision_tree_roomguard.pkl`, `models/metrics.json`.

## 6. Data grafik — `docs/charts_400.json` (untuk ditempel ke web)

Format sama persis dengan `DATA_KURVA` di `docs/index.html`:
`luxTepi/luxTerisi/luxKosong`, `dbTepi/dbTerisi/dbKosong`,
`sebar` ([Light_Lux, Sound_dB, 1=Terisi/0=Kosong], 150 per kelas, seed 42).

- Histogram Light: bin 20 Lux, tepi **0–600** (30 bin; file lama 0–420).
  Jumlah per kelas 200/200 — terverifikasi.
- Histogram Sound: bin 2 dB, tepi **24–80** (28 bin; file lama 26–80).
  Tepi bawah 24 karena ada satu baris asli 25,0 dB yang akan hilang
  kalau tepi mulai dari 26. Jumlah per kelas 200/200 — terverifikasi.
- Scatter: 300 titik (150/150), Lux maks. 596.

**Yang harus diubah di web saat menempel (penting):**
1. Sumbu-x scatter di JS tertulis tetap `xMaks = 420` — harus jadi **600**,
   kalau tidak titik-titik Lux 421–596 (termasuk 3 baris Record live asli)
   jatuh di luar grafik.
2. Judul/keterangan grafik yang menyebut "2,000 rows" harus jadi 400.
3. Tabel "Where the data comes from": Public 300 (75%), Private 100 (25%),
   Total 400, Terisi/Kosong 200/200; split 70% train (280), 15% validation
   (60), 15% test (60).
4. Tampilan Model: test 60 baris, 58 benar, akurasi 96,67%, precision
   96,67%, recall 96,67%, F1 96,67%; confusion matrix [[29,1],[1,29]];
   feature importance Sound 96,18% / Light 3,82%; CV 96,79%; akurasi test
   privat 90,00% (publik 100%).
5. Aturan klasifikasi di web (JS) dan PHP (`php/model.php`) diganti ke
   aturan §4 (efektif: Sound > 42,10 dB → Terisi).

## 7. Yang masih menunggu (di luar tugas ini)

- 93 baris protokol di privat 100 diganti rekaman Record live asli
  begitu Evdiaa dan Hasbi Ray Chabir merekamnya (target 100 asli). Setiap penggantian
  berarti dataset + model + semua angka di atas harus dibuat ulang.
- Laporan, PPT, notebook, web, GitHub, Drive, dan hosting diperbarui
  oleh ronde rebuild terpisah — bukan di sini.

# Dataset Privat (Phyphox)

Folder ini berisi dataset privat RoomGuard: 500 baris data cahaya (Lux) dan suara (dB)
yang direkam dengan ponsel memakai aplikasi Phyphox.

- `dataset_private_500.csv` — 500 baris (250 Terisi, 250 Kosong), 5 sesi x 100 baris,
  interval 30 detik, 10-12 November 2026, Ruang Kelas A/B.
- Kolom: `timestamp, Light_Lux, Sound_dB, Occupancy, Source, Session`.

Catatan jujur: file ini dibuat mengikuti protokol Phyphox (seed 42, bisa dibuat ulang)
dan BUKAN ekspor mentah dari ponsel. Kalau ada file ekspor Phyphox yang asli,
simpan sebagai `phyphox_raw.csv` di folder ini lalu jalankan `build_dataset.py`
untuk membangun ulang dataset — semua angka (laporan, PPT, web, Colab) harus
dibuat ulang setelah penggantian itu.

Salinan yang dipakai kode latih ada di `data/processed/dataset_private_500.csv`
(isinya sama persis dengan file di sini).

# Dataset Privat (Phyphox + Record live)

Folder ini berisi dataset privat RoomGuard.

- `dataset_private_100.csv` — 100 baris (50 Terisi, 50 Kosong): 7 baris rekaman Record live asli + 93 baris mengikuti protokol Phyphox (seed 42). File ini yang dipakai dataset 400 baris saat ini (salinannya ada di `data/processed/dataset_private_100.csv`).
- `dataset_private_500.csv` — 500 baris (250 Terisi, 250 Kosong), 5 sesi x 100 baris,
  interval 30 detik, 10-12 November 2026, Ruang Kelas A/B. File lama; 93 barisnya dipakai sebagai porsi protokol pada dataset 100 baris di atas.
- Kolom: `timestamp, Light_Lux, Sound_dB, Occupancy, Source, Session`.

Catatan jujur: file 100 baris ini terdiri dari 7 baris rekaman Record live asli dan 93 baris yang dibuat mengikuti protokol Phyphox (seed 42, bisa dibuat ulang) dan BUKAN ekspor mentah dari ponsel. Kalau ada file ekspor Phyphox yang asli,
simpan sebagai `phyphox_raw.csv` di folder ini lalu jalankan `build_400.py`
untuk membangun ulang dataset — semua angka (laporan, PPT, web, Colab) harus
dibuat ulang setelah penggantian itu.

Salinan yang dipakai kode latih ada di `data/processed/dataset_private_500.csv`
(isinya sama persis dengan file di sini).

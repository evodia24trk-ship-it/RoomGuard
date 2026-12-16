# Outline Presentasi UAS — RoomGuard

**Judul:** RoomGuard: Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan Menggunakan Decision Tree Berbasis Sensor Ambience Smartphone
**Kelompok 12:** Evodia Maribet Kristina Manalu (2456301015) & Hasbi Ray Chabir (2456301021) — Workshop Machine Learning for IoT, Politeknik Caltex Riau, 2026
**Dosen/PLP:** Warnia Nengsih, S.Kom., M.Kom. dan Dara Framini, S.Tr.T.
**File presentasi:** `presentasi-roomguard-patchwork.pptx` (19 slide, desain patchwork biru-merah dari template Canva pilihan kelompok; tersimpan di Google Drive folder Presentasi)
**Pembagian presenter:** Evodia slide 1–10, Hasbi slide 11–19
**Durasi yang disarankan:** 15–19 menit (sekitar 1 menit per slide) + tanya jawab

---

## Slide 1 — Cover

- Judul RoomGuard, judul lengkap proyek, Kelompok 12 (Evodia Maribet Kristina Manalu 2456301015, Hasbi Ray Chabir 2456301021), Dosen/PLP Warnia Nengsih dan Dara Framini, Program Studi Teknologi Rekayasa Komputer, Politeknik Caltex Riau, 2026.
- Poin bicara: sapa penguji, perkenalkan kelompok, sebutkan judul proyek.

## Slide 2 — Apa Itu RoomGuard?

- Penjelasan singkat bentuk paragraf: RoomGuard adalah sistem web yang mendeteksi keberadaan orang di dalam ruangan dari cahaya (Lux) dan suara (dB) yang dibaca ponsel. Model Decision Tree mengklasifikasikan ruangan sebagai Terisi atau Kosong, lalu web menampilkan rekomendasi hemat energi.
- Enam menu: Overview, Predict, Dataset & Curves, Model, Record Live, dan My Data. Record Live merekam langsung dari kamera dan mikrofon ponsel untuk menambah dataset.
- Tiga versi: aplikasi Flask lokal, demo GitHub Pages, dan hosting PHP di roomguard.great-site.net.
- Poin bicara: ini pemaparan awal supaya penguji langsung paham webnya sebelum masuk latar belakang.

## Slide 3 — Latar Belakang

- Lampu dan AC boros energi: lampu dan pendingin sering tetap menyala di ruangan kosong, membuang energi tanpa ada yang memakai.
- Sensor khusus gerak/CO₂ mahal: sensor keberadaan khusus harganya tinggi dan tidak tersedia di semua ruangan.
- Ponsel punya sensor cahaya dan mikrofon: dua sensor yang sudah ada di ponsel dapat dipakai membaca kondisi ruangan tanpa perangkat tambahan.
- Decision Tree dua fitur, aturan terbaca: model dari Lux dan dB menghasilkan aturan sederhana yang mudah dijelaskan.
- Web tanpa instalasi: cukup dibuka dari peramban, tidak perlu memasang aplikasi.
- Keluaran Terisi/Kosong dan rekomendasi: hasil klasifikasi disertai saran hemat energi untuk ruangan tersebut.
- Poin bicara: alasan utamanya hemat energi, bukan sekadar soal teknis.

## Slide 4 — Rumusan Masalah & Tujuan

- Tiga rumusan masalah: pengembangan model, integrasi frontend dan backend, serta evaluasi model dan pengujian fungsi aplikasi.
- Tiga tujuan yang sejalan dengan rumusan masalah.
- Poin bicara: bacakan singkat, jangan diulang kata per kata.

## Slide 5 — Dataset: 400 Baris

- Total 400 baris: 300 data publik UCI Room Occupancy Estimation Dataset #864 (CC BY 4.0, diakses 24 November 2026) + 100 data privat kelompok.
- Data privat: 50 Terisi + 50 Kosong. Rincian asal data privat dijelaskan lengkap di laporan (7 baris Record Live asli + 93 baris simulasi mengikuti protokol Phyphox, seed 42).
- Kelas seimbang: 200 Terisi dan 200 Kosong.
- Poin bicara: data publik memberi jumlah, data privat menguji kondisi ruangan kelompok sendiri.

## Slide 6 — Tahapan Proyek

- Diagram workflow delapan tahap berbahasa Inggris: pengumpulan data, pembersihan, preprocessing, pembagian data, pelatihan, evaluasi, pembangunan web, pengujian.
- Poin bicara: jelaskan alurnya dari kiri ke kanan secara singkat.

## Slide 7 — Preprocessing & Batas Nilai

- Light_Lux diambil dari nilai tertinggi empat sensor cahaya; Sound_dB dihitung dengan rumus 20·log10(suara tertinggi) + 60, dibatasi 25–85 dB.
- Batas validasi dari nilai terkecil dan terbesar 400 baris: cahaya 0–596 Lux dibulatkan menjadi 0–600 Lux; suara 25,0–74,4 dB diberi ruang menjadi 25–85 dB.
- Tidak ada normalisasi karena Decision Tree tidak membutuhkannya.
- Poin bicara: batas ini dipakai web untuk menolak masukan di luar rentang.

## Slide 8 — Model Decision Tree

- Gambar pohon keputusan.
- Pengaturan terbaik: gini, max_depth 3, min_samples_leaf 10; akurasi validasi silang 96,79%.
- Aturan utama: Sound > 42,10 dB berarti Terisi, selain itu Kosong.
- Kepentingan fitur: Sound_dB 0,9618 dan Light_Lux 0,0382.
- Poin bicara: suara jauh lebih menentukan daripada cahaya.

## Slide 9 — Hasil Evaluasi

- Pembagian data stratified 70/15/15 seed 42: latih 280, validasi 60, uji 60.
- Akurasi latih 97,14%, validasi 93,33%, uji 96,67% (58 dari 60 benar).
- Confusion matrix [[29, 1], [1, 29]]; precision, recall, F1, dan macro-F1 pada data uji masing-masing 96,67%.
- Poin bicara: satu kesalahan pada 60 data uji setara 1,67 poin persen, jadi angkanya dibaca dengan hati-hati.

## Slide 10 — Analisis Kesalahan & Per Sumber

- Dua kesalahan uji berada dekat ambang 42,10 dB (42,3 dB dan 36,4 dB).
- Akurasi per sumber: UCI 100%, simulasi 88,89%, Record Live 100%, privat gabungan 90,00%.
- Poin bicara: ruangan terisi yang sangat sunyi bisa terbaca Kosong; ini keterbatasan utama model.

## Slide 11 — Arsitektur Sistem

- Diagram FRONTEND ⇄ BACKEND → MODEL + DATA.
- Frontend HTML/CSS/JavaScript berbahasa Inggris; backend PHP dengan endpoint API; model Decision Tree yang sama dipakai di semua versi.
- Tiga versi web: Flask lokal, GitHub Pages, hosting PHP.
- Poin bicara: alurnya unggah atau rekam, validasi, inferensi, respons API, tampil di frontend.

## Slide 12 — Demo Web: Overview & Predict

- Screenshot Overview dan Predict.
- Overview menampilkan ringkasan dan grafik distribusi suara; Predict menerima Lux dan dB lalu menampilkan hasil Terisi/Kosong beserta rekomendasi.
- Poin bicara: tunjukkan contoh masukan dan hasilnya.

## Slide 13 — Demo Web: Dataset & Model

- Screenshot Dataset & Curves dan Model.
- Dataset & Curves menampilkan komposisi data dan kurva; Model menampilkan metrik dan aturan pohon.
- Poin bicara: angka di web sama dengan angka di laporan.

## Slide 14 — Record Live & My Data

- Screenshot Record Live dan My Data.
- Record Live membaca kamera dan mikrofon, merekam otomatis tiap 15/30/60 detik, menyimpan video dan foto sebagai bukti.
- My Data menampilkan baris hasil rekaman; rekaman di hosting tersinkron antarperangkat.
- Poin bicara: label rekaman berasal dari klasifikasi model dan perlu dicek terhadap observasi sebelum dipakai melatih ulang.

## Slide 15 — Pengujian Fungsional: Semua Lolos

- Skenario pengujian: masukan valid, unggahan kosong, berkas rusak, berkas melebihi batas ukuran, dan fungsi tambah, lihat, ubah, hapus data.
- 31 pemeriksaan otomatis lolos dengan media tiruan Chromium; pengujian di ponsel asli dilakukan terpisah.
- Poin bicara: sebutkan batas pengujiannya dengan jujur.

## Slide 16 — Kesimpulan & Saran

- Kesimpulan: model Decision Tree dari Lux dan dB mencapai akurasi uji 96,67% dan sudah terpasang di web tiga versi.
- Saran: ganti data simulasi dengan rekaman observasi, tambah ruangan dan kondisi, kalibrasi mikrofon, dan uji lebih banyak perangkat.
- Poin bicara: tutup dengan capaian utama, lalu saran pengembangan.

## Slide 17 — Referensi: Penentu Batas Ambang Lux & dB

Bahan acuan untuk menentukan batas ambang nilai Lux dan dB:

1. Singh, D. & Chaudhari, S. (2018). Room Occupancy Estimation [Dataset]. UCI Machine Learning Repository. Batas validasi 0–600 Lux dan 25–85 dB diambil dari nilai minimum–maksimum 400 baris dataset. https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation
2. Candanedo, L. M. & Feldheim, V. (2016). Accurate occupancy detection of an office room from light, temperature, humidity and CO2 measurements using statistical learning models. Energy and Buildings, 112, 28–39. Cahaya (Lux) sebagai penanda keberadaan orang. https://doi.org/10.1016/j.enbuild.2015.11.071
3. Badan Standardisasi Nasional (2020). SNI 6197:2020 Konservasi energi pada sistem pencahayaan. Pencahayaan ruang kelas 350 lux dan ruang kerja 300 lux sebagai acuan kewajaran nilai Lux. https://journal.untar.ac.id/index.php/baktimas/article/view/37947/24191
4. Skromule dkk. (2026). Buildings, 16(3), 545. Fitur audio (dB) membantu deteksi keberadaan orang. https://www.mdpi.com/2075-5309/16/3/545
5. National Institute on Deafness and Other Communication Disorders. Noise-Induced Hearing Loss. Bisikan sekitar 30 dB, ruangan sunyi 30–40 dB, percakapan normal 60–70 dBA; rentang ini mendukung ambang 42,10 dB. https://www.nidcd.nih.gov/health/noise-induced-hearing-loss

- Catatan pada slide: ambang akhir Sound > 42,10 dB ditentukan model Decision Tree dari data latih, bukan ditetapkan manual. Referensi di atas menjadi acuan kewajaran nilai, bukan penentu angka ambangnya.
- Poin bicara: jelaskan dasar batas Lux dan dB, lalu tegaskan ambang akhir dipelajari model dari data.

## Slide 18 — Referensi: Acuan Pendukung

6. Singh dkk. (2018). Room occupancy estimation using multivariate sensor nodes. IEEE Globecom Workshops. Estimasi keberadaan orang dengan node sensor multivariat.
7. Akkaya dkk. (2015). IoT-based occupancy monitoring techniques for energy-efficient smart buildings. IEEE WCNCW, 58–63. Pemantauan keberadaan berbasis IoT untuk gedung hemat energi.
8. Nguyen, T. A. & Aiello, M. (2012). Energy intelligent buildings based on user activity: A survey. PECCS. Pemantauan kehadiran dengan sensor sederhana.
9. Breiman, L., Friedman, J., Olshen, R. & Stone, C. (1984). Classification and Regression Trees. Wadsworth. Teori Decision Tree dan penentuan ambang dari data.
10. Pedregosa dkk. (2011). Scikit-learn: Machine learning in Python. Journal of Machine Learning Research, 12, 2825–2830. Pustaka pelatihan model yang dipakai. https://jmlr.org/papers/v12/pedregosa11a.html

- Poin bicara: sebutkan peran tiap acuan secara singkat, tidak perlu dibacakan satu per satu.

## Slide 19 — Terima Kasih

- Link web: https://roomguard.great-site.net/ dan demo https://evodia24trk-ship-it.github.io/RoomGuard/
- Link GitHub: https://github.com/evodia24trk-ship-it/RoomGuard
- Link Colab: https://colab.research.google.com/github/evodia24trk-ship-it/RoomGuard/blob/main/notebooks/RoomGuard_UAS_Colab.ipynb
- Poin bicara: ucapkan terima kasih dan persilakan pertanyaan.

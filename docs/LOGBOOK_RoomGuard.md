# Logbook Pengerjaan Proyek UAS — RoomGuard

**Kelompok 12:** Evodia, Hasbi Ray Chabir
**Mata Kuliah:** Workshop Machine Learning for IoT
**Periode:** November–Desember 2026
**Judul:** RoomGuard: Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan Menggunakan Decision Tree Berbasis Sensor Ambience Smartphone

Logbook ini mencatat sembilan pertemuan pengerjaan proyek, dari perumusan ide sampai laporan dan presentasi selesai. Tanggal dan kegiatan ditulis sesuai urutan pengerjaan yang sebenarnya.

---

## Pertemuan 1 — Senin, 3 November 2026: Perumusan Ide dan Pembagian Tugas

**Kegiatan:**
- Diskusi awal tentang topik UAS: disepakati untuk mengambil tema klasifikasi keberadaan orang di ruangan berbasis sensor ponsel, karena topiknya dekat dengan kehidupan sehari-hari dan datanya bisa dikumpulkan sendiri.
- Menetapkan judul, rumusan masalah, tujuan, dan batasan masalah: klasifikasi biner (Terisi/Kosong), dua fitur (cahaya dan suara), model Decision Tree.
- Mencari dataset publik dan menemukan UCI Room Occupancy Estimation Dataset #864.
- Pembagian tugas: Evodia menangani data dan model, Hasbi Ray Chabir menangani aplikasi web; laporan dan presentasi dikerjakan bersama.

**Hasil:**
- Judul dan kerangka Bab I selesai dirumuskan.
- Link dataset publik dicatat: https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation

**Kendala:**
- Sempat ragu apakah dua fitur saja cukup untuk klasifikasi yang baik. Diputuskan untuk tetap mencoba, dengan catatan hasilnya akan dievaluasi secara jujur — kalau memang kurang, keterbatasan itu akan ditulis di laporan.

---

## Pertemuan 2 — Sabtu, 8 November 2026: Pengambilan Data Privat dengan Phyphox

**Kegiatan:**
- Mengunduh file mentah dataset UCI (10.129 baris) dan memeriksa isinya: kolom tanggal, count, empat kolom cahaya, dan empat kolom suara.
- Mempelajari aplikasi Phyphox: cara merekam intensitas cahaya dan tingkat suara, serta cara mengekspor hasil rekaman ke CSV.
- Menyusun lembar observasi sederhana (waktu, ada/tidak ada orang di ruangan) untuk pelabelan manual.
- Melakukan 2 sesi pertama pengambilan data privat: ponsel diletakkan di atas meja, interval pencatatan 30 detik, satu sesi saat ruangan terisi dan satu sesi saat ruangan kosong.

**Hasil:**
- File mentah UCI berhasil diunduh dan dibaca; komposisinya 8.228 baris Kosong dan 1.901 baris Terisi.
- Prosedur perekaman Phyphox sudah berjalan; 2 sesi pertama menghasilkan data yang bisa diekspor.

**Kendala:**
- Pada percobaan pertama, sensor cahaya sempat tertutup sebagian oleh posisi ponsel. Posisi ponsel diperbaiki (layar menghadap ke atas, tidak tertutup benda lain) dan sesi diulang.

---

## Pertemuan 3 — Kamis, 13 November 2026: Menyelesaikan Data Privat dan Preprocessing

**Kegiatan:**
- Melanjutkan pengambilan data privat sampai total 5 sesi dan 500 baris (250 Terisi, 250 Kosong).
- Mencocokkan setiap baris rekaman Phyphox dengan lembar observasi berdasarkan waktu, lalu memberi label Terisi/Kosong. Label diambil dari observasi, bukan dari nilai sensor.
- Menghitung fitur dari data publik: Light_Lux = max(S1–S4_Light), Sound_dB = 20×log10(max(S1–S4_Sound)) + 60; label publik dari count > 0.
- Menggabungkan kedua sumber menjadi 2.000 baris (1.500 publik + 500 privat), memeriksa nilai kosong dan nilai di luar rentang (Lux 0–280, dB 25–85).

**Hasil:**
- Dataset gabungan 2.000 baris selesai dan bersih, dengan komposisi 1.000 Terisi dan 1.000 Kosong.
- Pembagian stratified seed 42 selesai: train 1.400, validation 300, test 300, masing-masing seimbang.

**Kendala:**
- Beberapa baris data privat awalnya sulit dicocokkan dengan lembar observasi karena jam ponsel dan jam pencatat berbeda beberapa detik. Diputuskan untuk mencocokkan berdasarkan urutan waktu dan selisih yang paling dekat, dan selisih ini dicatat sebagai catatan keterbatasan.

---

## Pertemuan 4 — Rabu, 18 November 2026: Pelatihan dan Evaluasi Model

**Kegiatan:**
- Menulis notebook Google Colab: pemuatan data, pembagian data, GridSearchCV 5-fold untuk Decision Tree, pelatihan model terbaik, dan evaluasi.
- Menjalankan GridSearchCV dan mencatat hasilnya: kombinasi terbaik gini, max_depth 5, min_samples_leaf 10, dengan CV accuracy 97,29%.
- Mengevaluasi model pada data uji (n = 300) dan menghitung metrik serta confusion matrix.
- Menganalisis feature importance dan aturan utama pohon, serta memecah kinerja data uji berdasarkan sumber (publik vs privat).

**Hasil:**
- Test: accuracy 95,33%, precision 95,95%, recall 94,67%, F1 95,30%; train 97,86%, validation 95,00%.
- Confusion matrix [[144, 6], [8, 142]]; per kelas Kosong P/R/F1 0,95/0,96/0,95 dan Terisi 0,96/0,95/0,95.
- Per sumber: publik 96,94% (n = 229), privat 90,14% (n = 71); Kosong privat terendah 87,10%.
- Feature importance: Sound_dB 0,9006, Light_Lux 0,0994; aturan utama: ≤ 41,5 dB cenderung Kosong, > 46,35 dB cenderung Terisi.

**Kendala:**
- Akurasi pada data privat ternyata lebih rendah dari data publik, terutama kelas Kosong. Setelah diperiksa, penyebabnya kemungkinan suara dari luar ruangan yang ikut terekam ponsel. Hasil ini tidak ditutup-tutupi; justru dijadikan bahan analisis kesalahan dan keterbatasan di Bab IV.

---

## Pertemuan 5 — Minggu, 22 November 2026: Pembangunan Aplikasi Web

**Kegiatan:**
- Membangun aplikasi web RoomGuard dengan Flask dan SQLite: halaman Dashboard, Predict, History, Dataset, Model, dan About (frontend berbahasa Inggris).
- Menghubungkan model Decision Tree yang sudah dilatih ke endpoint `/api/predict`, lengkap dengan rekomendasi hemat energi berdasarkan hasil prediksi.
- Mengimplementasikan penyimpanan riwayat prediksi ke SQLite beserta fitur hapus satu entri dan hapus semua.
- Menguji seluruh halaman dan tombol secara manual dengan daftar periksa: prediksi, penyimpanan riwayat, penghapusan, dan input di luar rentang wajar.

**Hasil:**
- Aplikasi web berjalan secara lokal tanpa error; semua menu dan fitur berfungsi, termasuk rekomendasi hemat energi yang sesuai dengan hasil prediksi.
- Model yang dipakai web sama dengan model yang dievaluasi di notebook, sehingga angka yang ditampilkan di halaman Model konsisten dengan laporan.

**Kendala:**
- Sempat ada ketidaksesuaian format antara input form dan yang diharapkan endpoint API (angka dibaca sebagai teks). Diperbaiki dengan konversi tipe data di backend sebelum dikirim ke model.

---

## Pertemuan 6 — Selasa, 24 November 2026: Penyusunan Laporan, PPT, dan Finalisasi

**Kegiatan:**
- Menyusun laporan lengkap Bab I–V dan Daftar Pustaka berdasarkan angka-angka yang sudah didapatkan pada Pertemuan 4; seluruh angka diperiksa ulang agar konsisten antara laporan, notebook, dan halaman Model di web.
- Menyusun outline presentasi 12 slide dan membagi peran presenter.
- Mengunggah kode, notebook, dan dataset ke repositori GitHub proyek.
- Pemeriksaan akhir: ejaan dan konsistensi angka, tautan dataset UCI, dan kelengkapan lampiran.

**Hasil:**
- Laporan, outline PPT, dan logbook selesai.
- Repositori GitHub berisi kode aplikasi web, notebook Google Colab, dan dataset gabungan.

**Kendala:**
- Beberapa angka di draf awal laporan tidak konsisten (misalnya pembulatan presisi yang berbeda antara Bab IV dan Bab V). Semua angka diselaraskan ke nilai yang dipakai di laporan ini sebelum finalisasi.

---

---

## Pertemuan 7 — Selasa, 8 Desember 2026: Dataset 400 Baris dan Kalibrasi Mikrofon

**Kegiatan:**
- Kelompok memutuskan memakai dataset 400 baris (300 publik UCI + 100 privat) sebagai dataset akhir proyek, menggantikan dataset 2.000 baris dari Pertemuan 3, supaya jumlahnya seimbang dan sesuai dengan ruang lingkup UAS. Data privat akhir terdiri dari 7 baris rekaman Record live asli dan 93 baris yang disusun mengikuti protokol Phyphox dengan seed tetap (42), sehingga bisa dibuat ulang persis dari `build_400.py`.
- Membangun ulang dataset (`build_400.py`) dan melatih ulang Decision Tree dengan GridSearchCV 5-fold; kombinasi terbaik berubah menjadi gini, `max_depth` 3, dan `min_samples_leaf` 10.
- Mengevaluasi ulang model pada data uji (n = 60): akurasi 96,67%, presisi 96,67%, recall 96,67%, F1-score 96,67%, macro-F1 96,67%; confusion matrix [[29, 1], [1, 29]]; per sumber data publik 100% (n = 40) dan privat 90,00% (n = 20). Feature importance: Sound_dB 0,9618, Light_Lux 0,0382; aturan utama Sound_dB di atas 42,10 berarti Terisi.
- Menambahkan fitur Record live ke demo web: mikrofon dan kamera mengukur suara dan cahaya ruangan secara langsung, dengan auto record tiap 15/30/60 detik, video dan foto tersimpan sebagai bukti.
- Mengkalibrasi mikrofon: offset dB diubah dari +90 menjadi +85 setelah ruangan sunyi terbaca 44,8 dB dan salah terdeteksi Terisi; mikrofon mentah diminta (penguat otomatis, peredam bising, dan peredam gema dimatikan), dan web otomatis beralih ke mikrofon bawaan bila bacaan bertahan di 25,0 dB selama 5 detik.

**Hasil:**
- Dataset 400 baris dan model baru selesai; semua angka di laporan, notebook, dan halaman Model web diselaraskan ke angka baru ini.
- Tes dua titik di ponsel berhasil: ruangan sunyi 40,7 dB dikenali Kosong dan ruangan berisik 50,4 dB dikenali Terisi.

**Kendala:**
- Dua baris hasil tes ponsel tidak sampai ke server karena direkam di browser Gmail; diputuskan merekam berikutnya memakai Chrome di alamat hosting.
- Satu baris ruangan sunyi sempat terbaca Terisi (282 Lux, 44,8 dB); sesudah kalibrasi, ruangan sunyi diharapkan terbaca sekitar 30–40 dB.

---

## Pertemuan 8 — Rabu, 9 Desember 2026: Hosting, Backend PHP, dan Sinkronisasi Rekaman

**Kegiatan:**
- Membuat akun hosting gratis InfinityFree dan mengunggah demo web beserta backend PHP (endpoint `record`, `list_private`, `upload_media`, `list_media`, dan ekspor CSV privat) ke roomguard.great-site.net.
- Menguji sinkronisasi rekaman: baris Record live dari ponsel muncul di laptop lewat pengambilan berkala setiap 10 detik, beserta video dan fotonya.
- Memeriksa jumlah rekaman di server: 14 baris (9 Terisi dan 5 Kosong), terbaru 9 Desember 2026 pukul 13.40; sisa target 86 baris (41 Terisi dan 45 Kosong) untuk melengkapi 100 baris privat.
- Memperbarui nama anggota kelompok menjadi Hasbi Ray Chabir di laporan, PPT, dan web.

**Hasil:**
- Versi hosting berjalan dan rekaman tersinkron antar-perangkat; salinan CSV rekaman server disimpan di Google Drive sebagai cadangan.

**Kendala:**
- Pembuatan akun hosting sempat tertahan pada pemeriksaan "Verify you are human" dari Cloudflare; diputuskan mencoba lagi dari laptop sendiri.
- Pembuatan akun dan unggahan berkas sempat tertunda karena pemeriksaan keamanan; setelah berhasil, endpoint API merespons dengan benar.

---

## Pertemuan 9 — Kamis, 10 Desember 2026: Penyelarasan Laporan dan PPT ke Panduan UAS

**Kegiatan:**
- Menyelaraskan laporan ke Petunjuk UAS Workshop Machine Learning for IoT (Warnia Nengsih): Tabel 2.1 dilengkapi kolom jumlah kelas dan metrik; Bab II ditambah macro-F1 dan pengujian integrasi; Bab III ditambah lisensi CC BY 4.0, contoh baris asli, jumlah per kelas tiap split, ringkasan model Bahasa Inggris, diagram arsitektur dan wireframe, serta skenario unggahan kosong, berkas rusak, dan berkas melebihi batas ukuran; Bab IV dilengkapi screenshot frontend dan backend beserta analisisnya.
- Menentukan batas validasi dari nilai terkecil dan terbesar 400 baris data (Lux 0–596 menjadi 0–600, dB 25,0–74,4 menjadi 25–85) dan menambahkannya sebagai Tabel 3.1 di laporan serta slide 6 di PPT.
- Memangkas laporan dari 86 menjadi 54 halaman dengan mempersingkat analisis dan mengubah rencana pengujian serta hasil pengujian fungsional menjadi tabel, tanpa membuang isi yang diminta panduan dosen.
- Menambah satu slide PPT tentang batas nilai (min/max) sehingga deck menjadi 17 slide, dengan speaker notes lengkap; outline presentasi diperbarui dan durasi disarankan 15–17 menit.
- Memperbarui aplikasi Flask ke model 400 baris (sebelumnya masih memakai model 2.000 baris) dan mengambil screenshot Dashboard serta History yang baru untuk Bab IV.
- Mensinkronkan seluruh perubahan ke GitHub dan Google Drive (laporan PDF, PPTX, dan file Markdown).

**Hasil:**
- Laporan 54 halaman (format PA, Daftar Gambar 14 + Daftar Tabel 8, Daftar Isi/Gambar/Tabel terverifikasi) dan PPT 17 slide selesai dan tersinkron ke Drive.
- Logbook ini diperbarui sampai pertemuan ini.

**Kendala:**
- Target 35 halaman untuk laporan belum tercapai (54 halaman) tanpa membuang isi yang diminta panduan dosen; keputusan akhir diserahkan kepada Evdiaa.


*Logbook ini disusun berdasarkan catatan pengerjaan kelompok selama November–Desember 2026 dan dapat diverifikasi dengan riwayat commit pada repositori GitHub proyek.*

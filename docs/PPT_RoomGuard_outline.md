# Outline Presentasi UAS — RoomGuard

**Judul:** RoomGuard: Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan Menggunakan Decision Tree Berbasis Sensor Ambience Smartphone
**Kelompok 12:** Evodia Maribet Kristina Manalu & Hasbi — Workshop Machine Learning for IoT, November 2026
**Durasi yang disarankan:** 14–16 menit (sekitar 1 menit per slide) + tanya jawab

---

## Slide 1 — Judul

- Judul lengkap proyek, nama anggota kelompok (Evodia Maribet Kristina Manalu, Hasbi), mata kuliah Workshop Machine Learning for IoT, November 2026.
- Satu kalimat pembuka: "Bisakah ponsel biasa menebak apakah sebuah ruangan sedang terisi atau kosong?"
- Poin bicara: sapa penguji, perkenalkan diri singkat, lalu katakan bahwa presentasi ini akan menjawab pertanyaan itu lewat data dan demo web.

## Slide 2 — Kenapa proyek ini dibuat

- Lampu dan AC sering menyala di ruangan kosong.
- Sensor khusus itu mahal, dan tidak ada di semua ruangan.
- Ponsel sudah punya sensor cahaya dan mikrofon.
- Pertanyaannya: cukupkah dua sinyal itu untuk tahu ruangan sedang dipakai atau tidak?
- Yang kami kerjakan: (1) menebak Terisi/Kosong dari Lux dan dB, (2) mengukur seberapa akurat modelnya, (3) menampilkannya di web.
- Poin bicara: alasan utamanya hemat listrik, bukan sekadar soal teknis.

## Slide 3 — Tujuan dan batasan

- Tujuan kami: membuat model Decision Tree (pohon keputusan), menggabungkan data publik dan data sendiri, lalu menampilkannya di web.
- Batasannya: hanya 2 kelas (Terisi/Kosong), hanya 2 masukan (cahaya dan suara), hanya Decision Tree, data sendiri hanya dari satu ruangan, web menebak per masukan (bukan memantau terus-menerus), dan bacaan rekaman langsung hanya perkiraan.
- Poin bicara: batasan kami sampaikan di awal, supaya penguji tahu ruang lingkupnya.

## Slide 4 — Datanya dari mana

- Total 2.000 baris: 1.500 data publik dari UCI #864 (75%) + 500 data sendiri dari Phyphox (25%).
- File mentah UCI: 10.129 baris (8.228 Kosong, 1.901 Terisi).
- Data sendiri: 5 sesi, dicatat tiap 30 detik, 250 Terisi / 250 Kosong. Labelnya dari lembar observasi, bukan ditebak dari angka sensor.
- Poin bicara: data publik memberi jumlah, data sendiri menguji kondisi nyata di lapangan.

## Slide 5 — Dua angka yang dipakai

- Kami hanya pakai 2 angka: Light_Lux (cahaya, nilai tertinggi dari 4 sensor cahaya, 0–280 Lux) dan Sound_dB (suara, 25–85 dB).
- Label data publik: jumlah orang lebih dari 0 berarti Terisi. Label data sendiri: dari observasi langsung.
- Tidak ada normalisasi — Decision Tree memang tidak butuh itu.
- Poin bicara: tunjukkan satu baris data sebelum dan sesudah diolah.

## Slide 6 — Cara kerja kami

- Alurnya: kumpulkan data → bersihkan → siapkan angka → bagi data → latih model → uji → tampilkan di web.
- Latih model dengan mencoba banyak kombinasi pengaturan (GridSearchCV 5-fold), lalu memilih yang terbaik.
- Data dibagi 70/15/15, dengan stratifikasi dan seed 42: latih 1.400, validasi 300, uji 300. Tiap bagian seimbang.
- Poin bicara: stratifikasi artinya tiap bagian punya proporsi kelas yang sama. GridSearchCV itu cara mencari pengaturan terbaik: ia mencoba banyak kombinasi, lalu memilih yang paling akurat di validasi silang.

## Slide 7 — Modelnya: Decision Tree

- Pengaturan terbaik: gini, kedalaman maks 5, daun minimal 10. Akurasi validasi silang 5-fold: 97,29%.
- Pohon tidak dibuat lebih dalam: akurasi latih naik, tapi validasi tidak ikut naik.
- [Sertakan screenshot: models/decision_tree.png — Visualisasi Decision Tree]
- Poin bicara: tunjukkan gambar pohonnya, lalu bacakan satu jalur dari akar sampai daun. Validasi silang 5-fold artinya data dibagi 5 bagian, lalu model dilatih dan diuji 5 kali secara bergiliran.

## Slide 8 — Seberapa bagus modelnya

- **Akurasi 95,33% | Presisi 95,95% | Recall 94,67% | F1 95,30%**
- Latih 97,86%, validasi 95,00% — selisihnya kecil, jadi model tidak hanya menghafal data latih.
- Confusion matrix: [[144, 6], [8, 142]] — 286 benar, 14 salah. Artinya: 144 ruangan kosong ditebak benar, 142 ruangan terisi ditebak benar. 6 kosong dikira terisi, 8 terisi dikira kosong.
- [Sertakan screenshot: models/confusion_matrix.png — Confusion matrix data uji; dan docs/screenshots/colab-hasil.png — Hasil eksekusi notebook Colab]
- Poin bicara: jangan hanya membacakan angka. Jelaskan artinya: dari 300 ruangan, 286 ditebak dengan benar.

## Slide 9 — Di mana model salah

- 6 kali ruangan kosong dikira terisi — biasanya karena suara dari luar ruangan.
- 8 kali ruangan terisi dikira kosong — biasanya karena orangnya diam, misalnya sedang membaca.
- Per sumber data: publik 96,94% (n = 229), privat 90,14% (n = 71). Kosong privat paling rendah: 87,10%.
- Yang paling berpengaruh: suara 0,9006, cahaya 0,0994. Aturan utamanya: suara 41,5 dB ke bawah cenderung Kosong, di atas 46,35 dB cenderung Terisi. Di antaranya, cahaya yang membantu.
- Poin bicara: kami akui dengan jujur, data privat memang lebih sulit. Justru itu bukti pengujiannya jujur.

## Slide 10 — Coba webnya

- Web sekarang berbahasa Inggris dan tampilannya sederhana. Masukkan Lux dan dB, hasil "Room Occupied/Empty" langsung muncul, lengkap dengan alasan dan saran hemat listrik. Riwayat percobaan tersimpan di browser.
- Versi lengkapnya dibuat dengan Flask + SQLite, ada di folder `app/` pada repo. Di sana riwayat tersimpan di database, bisa diubah dan dihapus.
- Demo langsung: masukkan Lux dan dB, tampilkan hasil dan saran hemat listrik, lalu cek History.
- [Sertakan screenshot: docs/screenshots/web-prediksi.png — Tampilan halaman prediksi web RoomGuard (180 Lux / 58 dB → Room Occupied)]
- Poin bicara: siapkan 2 contoh sebelum presentasi — satu yang jelas Terisi, satu yang jelas Kosong — supaya demo tidak gagal di depan penguji.

## Slide 11 — Menambah data sendiri

- Pengunjung web bisa menambah data sendiri. Isi Cahaya, Suara, dan Label lewat form, atau unggah file CSV (kolom Light_Lux, Sound_dB, Occupancy).
- Data tambahan muncul di tabel, bisa dihapus per baris, dan bisa diunduh lagi sebagai CSV. Penghitung total berubah sendiri — misalnya 2 baris tambahan membuat total jadi 2.002 baris.
- Yang perlu dikatakan dengan jujur: data tambahan tersimpan di browser dan belum melatih ulang model. Untuk melatih ulang, datanya dipakai lewat notebook Colab.
- [Sertakan screenshot: docs/screenshots/web-tambah-dataset.png — Bagian Tambah Dataset di web, dengan 2 baris tambahan (120 Lux / 60 dB / Terisi dan 15 Lux / 30 dB / Kosong), total 2.002 baris]
- Poin bicara: tunjukkan cara menambah satu baris, lalu tunjukkan penghitung totalnya berubah.

## Slide 12 — Merekam langsung dari perangkat

- Web kini punya bagian "Record live". Mikrofon mengukur suara dan kamera mengukur cahaya ruangan secara langsung, tanpa mengetik angka.
- Cara kerja: suara dihitung dari RMS mikrofon, perkiraan dB = 20×log10(RMS) + 90 (25–85 dB). Cahaya dari AmbientLightSensor kalau ada, kalau tidak dari rata-rata terang frame video × 2,4 (0–600 Lux). Pilih durasi (5/10/30 detik), tekan "Record sample", lalu "Stop & save": model mengklasifikasikan rata-rata Lux dan dB hasil rekaman menjadi Occupied atau Empty, dan baris itu langsung tersimpan dengan label hasil klasifikasi model. Tombol "Save to dataset" hanya pengaman, "Use these values" mengisi form klasifikasi.
- Yang perlu dikatakan dengan jujur: angkanya hanya perkiraan, bukan pengukuran terkalibrasi seperti Phyphox. Mikrofon dan kamera tiap perangkat beda pekanya. Pengujian kami dengan perangkat media palsu Chromium membuktikan alurnya berjalan: bacaan langsung muncul, rekaman 5 detik menghasilkan rata-rata, lalu total dataset naik dari 2.000 ke 2.001. Tapi itu bukan ruangan nyata, hanya bukti alurnya berjalan.
- Privasi: semua diproses di browser. Audio dan video tidak diunggah dan tidak disimpan — hanya angka rata-ratanya yang masuk dataset. Fitur ini butuh HTTPS dan izin mikrofon/kamera.
- [Sertakan screenshot: docs/screenshots/web-record-live.png — Bagian Record live di web dengan bacaan langsung dan tombol Record sample]
- Poin bicara: kalau demo live di depan penguji, minta izin dulu sebelum menyalakan mikrofon dan kamera. Kalau izin ditolak, tunjukkan form manual sebagai cadangan.

## Slide 13 — Kekurangan kami

- Data sendiri hanya dari satu ruangan dan satu ponsel. Suara dari luar tidak bisa dibedakan, jadi Kosong privat paling sering salah dikenali.
- Hanya 2 angka yang dipakai. Web menebak per masukan, bukan memantau terus-menerus. Bacaan rekaman langsung hanya perkiraan dan butuh kalibrasi. Data tambahan di web belum melatih ulang model.
- Poin bicara: sampaikan dengan tenang dan jujur. Penguji lebih percaya pada kelompok yang tahu batas karyanya sendiri.

## Slide 14 — Kesimpulan dan saran

- Kesimpulan: 2 sensor ponsel saja cukup untuk akurasi 95,33% pada data uji. Suara penentu utamanya. Web sudah berjalan dan teruji. Pengunjung bisa menambah data sendiri, bahkan merekam langsung dari perangkat.
- Saran: tambah variasi ruangan, kalibrasi bacaan rekaman langsung supaya mendekati Phyphox, bandingkan dengan Random Forest, dan latih ulang model dengan data tambahan dari web.
- Penutup: terima kasih, sebutkan link GitHub dan Colab, lalu buka sesi tanya jawab.
- Poin bicara: tutup dengan satu kalimat — "RoomGuard menunjukkan bahwa solusi sederhana, kalau diuji dengan jujur, bisa bekerja dengan baik."

---

## Catatan untuk Presenter

- Bawa cadangan: screenshot halaman web dan tabel hasil, untuk jaga-jaga kalau demo live bermasalah (Wi-Fi, laptop, dan lain-lain).
- Bagi peran: satu orang menjelaskan data dan model (slide 4–9), satu orang memandu demo web (slide 10–12).
- Siapkan jawaban untuk pertanyaan yang paling mungkin muncul: kenapa hanya 2 angka, kenapa akurasi privat lebih rendah, kenapa memilih Decision Tree bukan Random Forest, kenapa data tambahan di web belum melatih ulang model, dan seberapa akurat bacaan rekaman langsung dari mikrofon dan kamera.

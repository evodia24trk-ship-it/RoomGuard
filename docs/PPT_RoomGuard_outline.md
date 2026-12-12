# Outline Presentasi UAS — RoomGuard

**Judul:** RoomGuard: Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan Menggunakan Decision Tree Berbasis Sensor Ambience Smartphone
**Kelompok 12:** Evodia Maribet Kristina Manalu & Hasbi Ray Chabir — Workshop Machine Learning for IoT, November 2026
**Durasi yang disarankan:** 15–17 menit (sekitar 1 menit per slide) + tanya jawab

---

## Slide 1 — Judul

- Judul lengkap proyek, nama anggota kelompok (Evodia Maribet Kristina Manalu, Hasbi Ray Chabir), mata kuliah Workshop Machine Learning for IoT, November 2026.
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

- Total 400 baris: 300 data publik dari UCI #864 (75%) + 100 data sendiri (25%): 7 baris rekaman Record live asli + 93 baris mengikuti protokol Phyphox.
- File mentah UCI: 10.129 baris (8.228 Kosong, 1.901 Terisi).
- Data sendiri: 50 Terisi / 50 Kosong. 93 baris mengikuti protokol Phyphox (5 sesi, dicatat tiap 30 detik); 7 baris rekaman Record live asli. Label baris Record live adalah hasil klasifikasi model dari Lux dan dB yang terukur.
- Poin bicara: data publik memberi jumlah, data sendiri menguji kondisi nyata di lapangan.

## Slide 5 — Dua angka yang dipakai

- Kami hanya pakai 2 angka: Light_Lux (cahaya, nilai tertinggi dari 4 sensor cahaya, 0–596 Lux) dan Sound_dB (suara, 25–85 dB).
- Label data publik: jumlah orang lebih dari 0 berarti Terisi. Label data sendiri: dari observasi langsung.
- Tidak ada normalisasi — Decision Tree memang tidak butuh itu.
- Poin bicara: tunjukkan satu baris data sebelum dan sesudah diolah.

## Slide 6 — Batas nilai: dari mana 0–600 Lux dan 25–85 dB?

- Tabel kecil: Cahaya terkecil 0, terbesar 596 → batas validasi 0–600 Lux; Suara terkecil 25,0, terbesar 74,4 → batas validasi 25–85 dB.
- Batas diambil dari nilai terkecil dan terbesar pada 400 baris data: 596 dibulatkan jadi 600, dan 74,4 diberi ruang sampai 85.
- Sumber: dataset publik UCI #864 (300 baris) + data privat kelompok (100 baris: 7 rekaman Record live asli + 93 baris mengikuti protokol Phyphox).
- Poin bicara: rincian per kelas — Terisi Lux 5–595, dB 36,4–74,4; Kosong Lux 0–596, dB 25,0–50,6. Batas validasi dipakai web untuk menolak masukan di luar rentang.

## Slide 7 — Cara kerja kami

- Alurnya: kumpulkan data → bersihkan → siapkan angka → bagi data → latih model → uji → tampilkan di web.
- Latih model dengan mencoba banyak kombinasi pengaturan (GridSearchCV 5-fold), lalu memilih yang terbaik.
- Data dibagi 70/15/15, dengan stratifikasi dan seed 42: latih 280, validasi 60, uji 60. Tiap bagian seimbang.
- Poin bicara: stratifikasi artinya tiap bagian punya proporsi kelas yang sama. GridSearchCV itu cara mencari pengaturan terbaik: ia mencoba banyak kombinasi, lalu memilih yang paling akurat di validasi silang.

## Slide 8 — Modelnya: Decision Tree

- Pengaturan terbaik: gini, kedalaman maks 3, daun minimal 10. Akurasi validasi silang 5-fold: 96,79%.
- Pohon tidak dibuat lebih dalam: pengaturan ini yang terbaik pada validasi silang.
- [Sertakan screenshot: models/decision_tree_400.png — Visualisasi Decision Tree]
- Poin bicara: tunjukkan gambar pohonnya, lalu bacakan satu jalur dari akar sampai daun. Validasi silang 5-fold artinya data dibagi 5 bagian, lalu model dilatih dan diuji 5 kali secara bergiliran.

## Slide 9 — Seberapa bagus modelnya

- **Akurasi 96,67% | Presisi 96,67% | Recall 96,67% | F1 96,67%**
- Latih 97,14%, validasi 93,33% — selisihnya kecil, jadi model tidak hanya menghafal data latih.
- Confusion matrix: [[29, 1], [1, 29]] — 58 benar, 2 salah. Artinya: 29 ruangan kosong ditebak benar, 29 ruangan terisi ditebak benar. 1 kosong dikira terisi, 1 terisi dikira kosong.
- [Sertakan screenshot: models/confusion_matrix_400.png — Confusion matrix data uji; dan docs/screenshots/colab-hasil.png — Hasil eksekusi notebook Colab]
- Data uji hanya 60 baris, jadi satu kesalahan mengubah akurasi 1,67 poin — angka ini belum bisa dibandingkan langsung dengan hasil sebelumnya.
- Poin bicara: jangan hanya membacakan angka. Jelaskan artinya: dari 60 ruangan, 58 ditebak dengan benar.

## Slide 10 — Di mana model salah

- 1 kali ruangan kosong dikira terisi — biasanya karena suara dari luar ruangan.
- 1 kali ruangan terisi dikira kosong — biasanya karena orangnya diam, misalnya sedang membaca.
- Per sumber data: publik 100% (n = 40), privat 90,00% (n = 20). Kosong privat paling rendah: 87,50%.
- Yang paling berpengaruh: suara 0,9618, cahaya 0,0382. Aturan utamanya: suara di atas 42,10 dB berarti Terisi, di bawah itu Kosong; cahaya tidak lagi mengubah keputusan.
- Poin bicara: kami akui dengan jujur, data privat memang lebih sulit. Justru itu bukti pengujiannya jujur.

## Slide 11 — Coba webnya

- Web sekarang berbahasa Inggris dengan desain dasbor merah muda: bilah samping kiri berisi enam tampilan — Overview, Predict, Dataset & Curves, Model, Record Live, dan My Data — dan bilah atas berisi kotak pencarian, penanda Live, dan jam. Tekan salah satu tombolnya untuk pindah tampilan, seperti pindah halaman.
- Tampilan Overview yang baru menampilkan kartu sambutan dengan maskot gadis 3D (sanggul dan pita polkadot, hoodie beruang, melambai tanda peace, cangkir hangat, kucing tidur, kupu-kupu), status ruangan (Occupied/Empty), kartu cahaya dan suara, grafik distribusi suara (dua lonceng Terisi/Kosong, garis ambang 42,10 dB), dan lima prediksi terbaru.
- Selain tampilan per bagian, ada tombol "All sections" di bilah samping: keenam tampilan tampil bertumpuk dalam satu halaman panjang yang bisa di-scroll, dan pindah mode tidak menghilangkan isian atau data. Perpindahan tampilan dibuat bergerak halus (fade dan naik sedikit), tanpa gradasi atau efek berkilau.
- Tampilan Dataset & Curves menunjukkan tiga kurva dari data: histogram cahaya, histogram suara, dan sebaran cahaya lawan suara (300 titik). Dari kurva itu kelihatan: ruangan kosong paling banyak di bawah 20 Lux (132 dari 200 baris kosong) dan di 36–42 dB, sedangkan ruangan yang berisik cenderung terisi.
- Masukkan Lux dan dB di tampilan Predict, hasil "Room Occupied/Empty" langsung muncul, lengkap dengan alasan dan saran hemat listrik. Riwayat percobaan tersimpan di browser.
- Web bisa dibuka di dua alamat: demo statis di GitHub Pages, dan versi hosting di roomguard.great-site.net dengan backend PHP — di versi hosting, rekaman dari ponsel bisa dilihat juga di laptop.
- Versi lengkapnya dibuat dengan Flask + SQLite, ada di folder `app/` pada repo. Di sana riwayat tersimpan di database, bisa diubah dan dihapus.
- Demo langsung: masukkan Lux dan dB, tampilkan hasil dan saran hemat listrik, lalu cek History.
- [Sertakan screenshot: docs/screenshots/web-baru-toolbar-predict.png — Tampilan Predict pada web baru dengan bilah samping enam tampilan; dan docs/screenshots/web-baru-curves.png — Tampilan Dataset & Curves dengan histogram cahaya, histogram suara, dan sebaran cahaya lawan suara]
- Poin bicara: siapkan 2 contoh sebelum presentasi — satu yang jelas Terisi, satu yang jelas Kosong — supaya demo tidak gagal di depan penguji.

## Slide 12 — Menambah data sendiri

- Pengunjung web bisa menambah data sendiri di tampilan My Data. Isi Cahaya, Suara, dan Label lewat form, atau unggah file CSV (kolom Light_Lux, Sound_dB, Occupancy).
- Data tambahan muncul di tabel, bisa dihapus per baris, dan bisa diunduh lagi sebagai CSV. Penghitung total berubah sendiri — misalnya 2 baris tambahan membuat total jadi 402 baris.
- Di bawahnya ada Private dataset: semua baris hasil Record live. Di versi hosting, baris itu tersimpan di server, jadi rekaman dari ponsel bisa dilihat juga di laptop — dan bisa diunduh sebagai CSV privat.
- Rekaman Record live yang asli juga disimpan sebagai berkas CSV terpisah di folder data/private-record/ pada repositori (dan folder 'Dataset Privat Record' di Google Drive) — 14 baris dari server sudah tersimpan di sana.
- Yang perlu dikatakan dengan jujur: data tambahan tersimpan di browser dan belum melatih ulang model. Untuk melatih ulang, datanya dipakai lewat notebook Colab.
- [Sertakan screenshot: docs/screenshots/web-baru-mydata.png — Tampilan My Data pada web baru: Tambah Dataset dan Private dataset]
- Poin bicara: tunjukkan cara menambah satu baris, lalu tunjukkan penghitung totalnya berubah.

## Slide 13 — Merekam langsung dari perangkat

- Web kini punya bagian "Record live". Mikrofon mengukur suara dan kamera mengukur cahaya ruangan secara langsung, tanpa mengetik angka.
- Cara kerja: suara dihitung dari RMS mikrofon, perkiraan dB = 20×log10(RMS) + 85 (25–85 dB; offset 85 hasil kalibrasi 8 Des 2026, pemrosesan audio browser dimatikan supaya ruangan sunyi terbaca sekitar 30–40 dB). Cahaya dari AmbientLightSensor kalau ada, kalau tidak dari rata-rata terang frame video × 2,4 (0–600 Lux), dirata-rata 4 frame terakhir supaya angkanya stabil. Kalau mik diam di 25,0 dB selama 5 detik, halaman otomatis beralih ke pengaturan mikrofon bawaan. Pilih durasi (5/10/30 detik), tekan "Record sample", lalu "Stop & save": model mengklasifikasikan rata-rata Lux dan dB hasil rekaman menjadi Occupied atau Empty, dan baris itu langsung tersimpan dengan label hasil klasifikasi model. Tombol "Save to dataset" hanya pengaman, "Use these values" mengisi form klasifikasi.
- Ada tombol "Switch camera" untuk berganti antara kamera depan dan kamera belakang pada ponsel. Tombol ini hanya muncul kalau perangkat punya lebih dari satu kamera.
- Mode Auto record di bawahnya merekam sendiri tanpa ditekan tiap kali: pilih jeda 15, 30, atau 60 detik (bakunya 30 detik, sama dengan jeda protokol Phyphox), tekan "Start auto record", dan tiap jeda tersimpan satu baris beserta satu potongan video dan satu foto — lengkap dengan penghitung baris sesi itu — sampai tombol "Stop auto record" ditekan. Diuji dengan jeda 15 detik: baris pertama tersimpan setelah sekitar 17 detik, baris kedua sekitar 16 detik kemudian, dan ketiganya terkirim ke server.
- Bagian Saved videos juga punya "Or upload a video file": video yang diunduh dari perangkat lain bisa disimpan di browser ini (maksimal 100 MB, hanya berkas video, ditandai 'uploaded', tanpa angka cahaya/suara, tidak menambah baris dataset, dan tidak dikirim ke server).
- Di versi hosting (roomguard.great-site.net), baris rekaman juga dikirim ke server lewat endpoint `api.php?action=record`, dan bisa diambil lagi lewat `api.php?action=list_private` — jadi rekaman dari ponsel bisa dilihat di laptop. Video dan foto rekamannya pun ikut diunggah ke server lewat `api.php?action=upload_media` (video WebM/MP4, foto JPEG/PNG, maksimal 10 MB per berkas) dan bisa diambil lagi lewat `api.php?action=list_media` — jadi muncul juga di perangkat lain, ditandai "· server". Di demo GitHub Pages yang tanpa server, rekaman hanya tersimpan di browser.
- Di versi hosting, halaman mengambil lagi daftar rekaman dan media dari server setiap 10 detik, jadi rekaman dari ponsel muncul sendiri di laptop tanpa memuat ulang halaman. Di demo GitHub Pages yang tanpa server, pengambilan berkala ini tidak pernah dimulai.
- Yang perlu dikatakan dengan jujur: angkanya hanya perkiraan, bukan pengukuran terkalibrasi seperti Phyphox. Mikrofon dan kamera tiap perangkat beda pekanya. Pengujian kami dengan perangkat media palsu Chromium membuktikan alurnya berjalan: bacaan langsung muncul, rekaman 5 detik menghasilkan rata-rata, lalu total dataset naik dari 400 ke 401. Tapi itu bukan ruangan nyata, hanya bukti alurnya berjalan. Pengujian tingkat API di server membuktikan simpan-dan-ambilnya berjalan: dua baris valid tersimpan dan bisa diambil lagi, sedangkan baris yang tidak valid ditolak. Unggahan medianya juga teruji: satu video WebM dan satu foto JPEG yang valid tersimpan dan bisa diambil lagi, sedangkan berkas yang terlalu besar, salah jenis, atau labelnya tidak dikenal ditolak dan tidak tersimpan; 26 pemeriksaan browser otomatis untuk unggahan media semuanya lolos.
- Privasi: semua diproses di browser. Pada demo GitHub Pages, audio dan video tidak diunggah dan tidak disimpan — hanya angka rata-ratanya yang masuk dataset. Pada versi hosting, video dan foto rekaman ikut diunggah ke server setelah rekaman selesai (maksimal 10 MB per berkas) supaya terlihat di perangkat lain. Fitur ini butuh HTTPS dan izin mikrofon/kamera.
- [Sertakan screenshot: docs/screenshots/web-baru-record.png — Tampilan Record Live pada web baru dengan kartu Auto record]
- Poin bicara: kalau demo live di depan penguji, minta izin dulu sebelum menyalakan mikrofon dan kamera. Kalau izin ditolak, tunjukkan form manual sebagai cadangan.

## Slide 14 — Kekurangan kami

- Data sendiri hanya dari satu ruangan dan satu ponsel. Suara dari luar tidak bisa dibedakan, jadi Kosong privat paling sering salah dikenali.
- Hanya 2 angka yang dipakai. Web menebak per masukan, bukan memantau terus-menerus. Bacaan rekaman langsung hanya perkiraan dan butuh kalibrasi. Data tambahan di web belum melatih ulang model.
- Versi hosting memakai paket gratis (InfinityFree): tidak ada cadangan otomatis di server, jadi salinan CSV data rekaman tetap disimpan di Google Drive sebagai cadangan. Berkas video dan foto dibatasi 10 MB per berkas.
- Poin bicara: sampaikan dengan tenang dan jujur. Penguji lebih percaya pada kelompok yang tahu batas karyanya sendiri.

## Slide 15 — Kesimpulan dan saran

- Kesimpulan: 2 sensor ponsel saja cukup untuk akurasi 96,67% pada data uji (60 baris). Suara penentu utamanya. Web sudah berjalan dan teruji — dengan bilah samping enam tampilan, kurva dataset, dan Record live yang bisa ganti kamera serta merekam otomatis. Pengunjung bisa menambah data sendiri, bahkan merekam langsung dari perangkat, dan di versi hosting rekamannya — termasuk video dan fotonya — tersimpan di server sehingga terlihat di semua perangkat.
- Saran: tambah variasi ruangan, kalibrasi bacaan rekaman langsung supaya mendekati Phyphox, bandingkan dengan Random Forest, dan latih ulang model dengan data tambahan dari web.
- Penutup: terima kasih, sebutkan link web (roomguard.great-site.net), GitHub, dan Colab, lalu buka sesi tanya jawab.
- Poin bicara: tutup dengan satu kalimat — "RoomGuard menunjukkan bahwa solusi sederhana, kalau diuji dengan jujur, bisa bekerja dengan baik."

---

## Catatan untuk Presenter

- Bawa cadangan: screenshot halaman web dan tabel hasil, untuk jaga-jaga kalau demo live bermasalah (Wi-Fi, laptop, dan lain-lain).
- Bagi peran: satu orang menjelaskan data dan model (slide 4–10), satu orang memandu demo web (slide 11–13).
- Siapkan jawaban untuk pertanyaan yang paling mungkin muncul: kenapa hanya 2 angka, kenapa akurasi privat lebih rendah, kenapa memilih Decision Tree bukan Random Forest, kenapa data tambahan di web belum melatih ulang model, dan seberapa akurat bacaan rekaman langsung dari mikrofon dan kamera.

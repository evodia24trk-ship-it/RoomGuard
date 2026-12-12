# RoomGuard: Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan Menggunakan Decision Tree Berbasis Sensor Ambience Smartphone

**Laporan Ujian Akhir Semester**
**Mata Kuliah: Workshop Machine Learning for IoT**

| | |
|---|---|
| Kelompok | 12 |
| Anggota | Evodia, Hasbi Ray Chabir |
| Program | Workshop Machine Learning for IoT |
| Tanggal | November 2026 |

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang

Di gedung dan rumah, lampu serta pendingin ruangan sering tetap menyala padahal tidak ada orang di dalamnya. Kalau status ruangan bisa diketahui secara otomatis, perangkat itu bisa dimatikan tepat waktu dan energi yang terbuang bisa dikurangi. Aplikasi ini dipakai saat penghuni hendak meninggalkan ruangan atau saat pengelola gedung memeriksa ruangan mana yang masih terisi, supaya perangkat yang tidak terpakai bisa segera dimatikan.

Cara yang umum dipakai selama ini adalah memasang sensor khusus, misalnya sensor gerak PIR atau sensor CO₂. Cara ini bekerja, tetapi butuh biaya pemasangan dan perawatan, dan tidak semua ruangan punya sensor seperti itu. Di sisi lain, hampir semua orang membawa ponsel pintar yang sudah punya sensor cahaya dan mikrofon bawaan. Pertanyaannya: apakah dua sinyal sederhana itu — seberapa terang dan seberapa berisik ruangan — sudah cukup untuk menebak ada orang atau tidak? Penelitian sebelumnya menunjukkan jawabannya cenderung ya (Candanedo & Feldheim, 2016). Bedanya, proyek ini jauh lebih sederhana: hanya dua fitur, intensitas cahaya (Lux) dan tingkat kebisingan (dB), dan sumber datanya ponsel biasa.

Proyek ini diberi nama **RoomGuard**: aplikasi web tempat pengguna memasukkan nilai Lux dan dB, lalu sistem menjawab apakah ruangan Terisi atau Kosong, lengkap dengan rekomendasi hemat energi. Webnya ada tiga wujud: versi lengkap Flask dan SQLite (lokal), demo statis berbahasa Inggris di GitHub Pages, dan versi hosting di roomguard.great-site.net dengan backend PHP, sehingga rekaman dari ponsel bisa dilihat juga di laptop. Pengunjung demo bisa menambahkan data sendiri (Tambah Dataset) dan merekam suara dan cahaya ruangan secara langsung (Record live). Di balik web itu ada model Decision Tree yang dilatih dari 400 baris data — 300 baris publik UCI dan 100 baris privat (7 rekaman Record live asli dan 93 baris mengikuti protokol Phyphox). Decision Tree dipilih karena hasilnya berupa aturan yang bisa dibaca manusia, sehingga penguji bisa melihat langsung logika yang dipakai model.

### 1.2 Rumusan Masalah

1. Bagaimana membangun model klasifikasi yang membedakan ruangan Terisi dan Kosong hanya dari dua sinyal sensor ponsel, yaitu intensitas cahaya (Lux) dan tingkat kebisingan (dB)?
2. Seberapa akurat model Decision Tree yang dilatih dari gabungan dataset publik UCI dan data privat Phyphox, dan bagaimana kinerjanya jika diuji terpisah pada masing-masing sumber data?
3. Bagaimana mengintegrasikan model itu dengan frontend dan backend aplikasi web yang mudah dipakai, termasuk rekomendasi hemat energi, riwayat prediksi, Tambah Dataset, Record live, dan sinkronisasi rekaman antar-perangkat?
4. Bagaimana menguji fungsi aplikasi web dan integrasinya dengan backend, termasuk penanganan masukan yang tidak valid, unggahan kosong, berkas rusak, dan berkas yang melebihi batas ukuran?

### 1.3 Batasan Masalah

1. Klasifikasi hanya dua kelas: **Terisi** dan **Kosong**. Jumlah orang tidak diperkirakan.
2. Fitur yang dipakai hanya dua: Light_Lux dan Sound_dB. Data suhu, kelembapan, dan CO₂ di dataset UCI tidak dipakai, karena ponsel biasa tidak selalu punya sensor itu.
3. Dataset latih berjumlah 400 baris: 300 publik UCI dan 100 privat (7 rekaman Record live asli dan 93 baris mengikuti protokol Phyphox). Data yang ditambahkan pengunjung lewat Tambah Dataset atau Record live tidak melatih ulang model (lihat Bab III); nilai Record live hanyalah perkiraan dari mikrofon dan kamera, bukan pengukuran terkalibrasi seperti Phyphox.
4. Model yang dipakai hanya Decision Tree dari pustaka scikit-learn; model lain tidak dibandingkan secara mendalam.
5. Data privat diambil di ruangan tertutup dengan ponsel di atas meja, interval pencatatan 30 detik, dan label dari lembar observasi, bukan dari nilai sensor.
6. Aplikasi web punya tiga wujud: versi lengkap Flask dan SQLite (lokal), demo statis berbahasa Inggris di GitHub Pages, dan versi hosting di InfinityFree (roomguard.great-site.net) dengan backend PHP dan database SQLite. Ketiganya untuk demonstrasi dan pengujian, bukan untuk penggunaan produksi.

### 1.4 Tujuan

1. Mengembangkan model Decision Tree yang mengklasifikasikan status keberadaan orang dalam ruangan (Terisi atau Kosong) berdasarkan intensitas cahaya dan tingkat kebisingan dari sensor ponsel.
2. Menggabungkan dataset publik UCI dan dataset privat Phyphox menjadi satu dataset latih sebanyak 400 baris, lalu mengevaluasi kinerja model pada seluruh data uji maupun terpisah per sumber data.
3. Membangun aplikasi web RoomGuard yang menampilkan hasil prediksi, rekomendasi hemat energi, riwayat prediksi, Tambah Dataset, dan Record live, serta menguji fungsi aplikasi dan integrasinya dengan backend, sehingga hasil model bisa dipakai dan diuji secara langsung.

### 1.5 Manfaat

1. **Bagi pengguna ruangan**, status ruangan bisa dipantau tanpa memasang perangkat khusus, dan rekomendasi di web membantu kebiasaan hemat energi.
2. **Bagi mahasiswa dan pengembang**, proyek ini menunjukkan alur kerja machine learning yang lengkap — dari pengumpulan data dengan ponsel, pembersihan dan penggabungan data, pelatihan model, sampai penyajian lewat aplikasi web — dengan dua fitur saja.
3. **Bagi penelitian lanjutan**, hasil proyek ini, termasuk kelemahannya, bisa menjadi titik awal untuk menambah sensor, memakai model lain, atau menguji di ruangan yang lebih beragam.

---

## BAB II — TINJAUAN PUSTAKA

### 2.1 Penelitian Terdahulu

Topik pendeteksian keberadaan orang di ruangan sudah diteliti cukup lama, terutama untuk penghematan energi di gedung. Tabel 2.1 merangkum enam penelitian yang relevan. Dataset dan kondisi pengujiannya berbeda, jadi angka itu tidak bisa dibandingkan langsung satu sama lain. Namun arah temuannya konsisten: sinyal lingkungan seperti cahaya dan suara membawa informasi yang berguna tentang ada tidaknya orang di ruangan.

**Tabel 2.1 — Penelitian terdahulu yang relevan**

| No | Penelitian (tahun) | Dataset / sumber data | Jumlah kelas | Metode | Metrik | Hasil yang dilaporkan | Keterbatasan |
|---|---|---|---|---|---|---|---|
| 1 | Candanedo & Feldheim (2016) | Data sensor ruang kantor: suhu, kelembapan, cahaya, CO₂, dan rasio kelembapan; 8.144 baris | 2 (Terisi/Kosong) | Random Forest, Gradient Boosting, dan LDA | Akurasi | Akurasi 95–99% (biner) | Sensor khusus (termasuk CO₂); satu ruangan kantor |
| 2 | Akkaya dkk. (2015) | Data sensor nirkabel di gedung perkantoran, termasuk PIR dan sensor lingkungan | 2 (Terisi/Kosong) | Decision Tree dan k-NN | Akurasi | Akurasi ±90% (multi-sensor) | Butuh jaringan sensor; turun bila satu jenis sensor |
| 3 | D. Wang dkk. (2017), occupancy estimation berbasis suara | Rekaman audio ruangan dan fitur spektral suara | 2 (Terisi/Kosong) | SVM dan klasifikasi berbasis fitur audio | Akurasi | Akurasi 85–92% (dari suara) | Sensitif terhadap bising luar; privasi audio |
| 4 | H. Zou dkk. (2018) | Data sensor cahaya dan gerak dari beberapa ruangan | 2 (Terisi/Kosong) | Logistic Regression dan Decision Tree | Akurasi | Akurasi 88–93% (biner) | Tergantung posisi sensor dan pencahayaan; ruangan terbatas |
| 5 | Skromule dkk. (2026) | Rekaman audio ruangan (mikrofon MEMS) bersama sensor CO₂, dirata-rata tiap 30 detik | 2 (Terisi/Kosong) | Random Forest | Ambang suara | Ambang −67/−60/−50 dBFS (pelan/sedang/keras) | Satuan dBFS, bukan dB; masih butuh sensor CO₂ |
| 6 | Nguyen & Aiello (2012) | Sensor sederhana di ruangan kantor: inframerah, tekanan, dan akustik, tanpa kamera | 2 (Terisi/Kosong) | Klasifikasi berbasis sensor sederhana | Akurasi | Akurasi 94,81% | Satu jenis ruangan kantor; tanpa Lux |

Ada dua pelajaran yang dipakai dalam proyek ini. Pertama, cahaya dan suara memang termasuk sinyal yang paling informatif untuk soal ini, jadi masuk akal untuk menguji keduanya saja tanpa sensor tambahan. Kedua, penelitian yang hanya mengandalkan satu jenis sensor cenderung mencatat akurasi yang lebih rendah. Proyek ini menerima konsekuensi itu: targetnya bukan mengalahkan penelitian dengan sensor lengkap, melainkan membuktikan bahwa dua sensor ponsel saja sudah cukup baik untuk keperluan praktis sederhana. Dataset publik proyek ini sendiri berasal dari penelitian Singh & Chaudhari (2018), yang dijelaskan pada Bab III.

### 2.2 Decision Tree dan Klasifikasi Biner

Decision Tree membagi data secara bertahap berdasarkan nilai fitur. Setiap titik percabangan (node) mengajukan satu pertanyaan, misalnya "apakah Sound_dB lebih besar dari 42,10?", lalu data dialirkan ke cabang kiri atau kanan sesuai jawabannya, sampai mencapai daun (leaf) yang berisi keputusan kelas. Karena strukturnya seperti diagram alir, orang tanpa latar belakang machine learning pun bisa mengikuti logika modelnya. Inilah alasan utama Decision Tree dipilih untuk proyek ini.

Untuk klasifikasi biner — hanya dua kelas, Terisi dan Kosong — Decision Tree memilih pemisahan yang paling mengurangi ketidakpastian pada setiap node. Proyek ini memakai kriteria *gini impurity*: sebuah pemisahan dianggap baik kalau kelompok hasil pemisahan itu semakin homogen. Dua pengaturan yang cukup berpengaruh adalah `max_depth` (seberapa dalam pohon boleh tumbuh) dan `min_samples_leaf` (jumlah minimum data pada setiap daun). Pohon yang terlalu dalam akan menghafal data latih; pohon yang terlalu dangkal tidak cukup menangkap pola. Karena itu kedua nilai tersebut tidak ditebak, melainkan dicari lewat GridSearchCV (lihat Bab III).

### 2.3 Preprocessing Sensor

Empat kolom cahaya dan empat kolom suara pada data mentah diringkas menjadi satu nilai cahaya dan satu nilai suara per baris, sedangkan label privat ditetapkan dari lembar observasi dan tidak boleh ditentukan dari nilai sensor.

Data mentah dari sensor jarang bisa langsung dipakai. Pada dataset UCI, nilai cahaya ada dalam empat kolom (S1_Light sampai S4_Light) dan nilai suara dalam empat kolom (S1_Sound sampai S4_Sound), dari empat titik sensor di ruangan. Proyek ini mereduksinya menjadi satu nilai cahaya dan satu nilai suara per baris: cahaya diambil dari nilai maksimum keempat sensor, dan suara dihitung dari nilai maksimum keempat sensor suara dengan rumus `20 × log10(maksimum) + 60`, sehingga satuannya menjadi desibel. Nilai maksimum dipilih karena paling mewakili kondisi ruangan.

Satu hal yang dijaga dengan ketat: pelabelan data privat tidak boleh didasarkan pada nilai sensor. Label ditentukan dari lembar observasi, lalu dicocokkan dengan baris sensor pada waktu yang sama. Kalau label ditentukan dari nilai sensornya sendiri, model hanya akan belajar meniru aturan pelabelan itu, dan hasil evaluasinya tidak lagi bermakna.

### 2.4 Frontend, Backend, dan API

Web RoomGuard hadir dalam dua wujud utama — demo publik berbahasa Inggris dan versi lengkap berbasis Flask, juga berbahasa Inggris — dan keduanya memakai model yang sama.

**Demo publik.** Demo ini tampil di GitHub Pages dan bisa dibuka siapa saja tanpa instalasi: latar krem muda, bilah samping merah muda, dan kartu putih berpinggiran pink. Modelnya berjalan langsung di browser. Di bilah samping kiri ada enam tampilan: Overview (kartu sambutan dengan maskot, status ruangan, kartu cahaya dan suara, grafik distribusi suara, prediksi terbaru), Predict (Try the classifier dan Experiment history), Dataset & Curves (asal data dan tiga kurva: histogram cahaya, histogram suara, sebaran cahaya lawan suara), Model (metrik, confusion matrix, feature importance), Record Live (perekaman langsung, video dan foto tersimpan), dan My Data (Tambah Dataset dan Private dataset). Tombol 'All sections' menampilkan keenam tampilan sekaligus dalam satu halaman panjang. Perpindahan tampilan bergerak halus (fade dan naik sedikit selama 0,35 detik), tanpa gradasi, bayangan, atau efek berkilau.

Bagian **Tambah Dataset** memungkinkan pengunjung menambahkan data sendiri: form satu baris (Cahaya, Suara, Label) atau unggah file CSV (kolom Light_Lux, Sound_dB, Occupancy). Data tambahan tampil dalam tabel, bisa dihapus per baris, dan bisa diunduh kembali sebagai CSV; semuanya tersimpan di browser pengunjung (localStorage). Perlu ditegaskan: data tambahan itu belum melatih ulang model; pelatihan ulang dilakukan lewat notebook Colab.

Bagian **Record live** memungkinkan pengunjung menyalakan mikrofon dan kamera langsung dari halaman. Mikrofon mengukur suara lewat Web Audio API: RMS sinyal diubah menjadi perkiraan desibel dengan rumus `20 × log10(RMS) + 85`, dibatasi 25–85 dB (angka 85 hasil kalibrasi 8 Desember 2026). Browser diminta mematikan penguat otomatis, peredam bising, dan peredam gema saat mikrofon dinyalakan; kalau mikrofon tetap diam di 25,0 dB selama 5 detik, halaman otomatis beralih ke pengaturan mikrofon bawaan dan menampilkan peringatan. Cahaya diukur dengan sensor cahaya asli bila tersedia; kalau tidak, rata-rata kecerahan frame kamera diubah menjadi perkiraan Lux dengan rumus `luminance × 2,4`, dibatasi 0–600 Lux. Pengunjung memilih durasi (5, 10, atau 30 detik), lalu menekan Record sample; model mengklasifikasikan rata-rata hasil rekaman menjadi Terisi atau Kosong, dan baris itu langsung tersimpan dengan label hasil klasifikasi model. Mode Auto record bekerja sama tanpa perlu ditekan tiap kali: pengunjung memilih jeda (15, 30, atau 60 detik) lalu menekan Start auto record, dan tiap jeda menyimpan satu baris, satu potongan video, dan satu foto. Nilai fitur ini **hanya perkiraan** dan **privasi terjaga**: suara dan video diproses di dalam browser saja — pada demo GitHub Pages hanya tersimpan di browser pengunjung, pada versi hosting dua angka rata-rata beserta label hasil model tersimpan di database server dan video serta fotonya ikut diunggah ke server proyek ini.

**Backend PHP dan hosting.** Versi hosting di roomguard.great-site.net memakai backend PHP dengan database SQLite di server (InfinityFree, gratis). Empat endpointnya: `GET api.php?action=list_private` (ambil semua baris rekaman), `POST api.php?action=record` (simpan satu baris), `POST api.php?action=upload_media` (unggah satu video WebM/MP4 atau foto JPEG/PNG, maksimal 10 MB), dan `GET api.php?action=list_media` (ambil daftar video dan foto). Server memeriksa jenis berkas dari isinya; berkas disimpan dengan nama acak dan foldernya dilarang menjalankan skrip lewat `.htaccess`. Saat halaman dibuka, halaman mencoba mengambil daftar rekaman dari server; kalau berhasil, halaman masuk ke mode server, menampilkan gabungan baris lokal dan baris server tanpa menghitung ganda, lalu mengambil lagi daftar itu setiap 10 detik. Tidak ada endpoint hapus, karena API ini terbuka; tombol hapus di halaman hanya menghapus salinan lokal.

**Versi lengkap.** Versi lengkap dibangun dengan Flask dan SQLite, seluruh tampilannya berbahasa Inggris: Dashboard (ringkasan dan prediksi terakhir), Predict (form input Lux dan dB beserta hasil dan rekomendasi hemat energi), History (riwayat prediksi dengan fitur ubah dan hapus), Dataset (ringkasan data), Model (informasi model dan metrik), dan About (penjelasan proyek). Backend menerima input dari frontend, memanggil model Decision Tree, menyimpan hasil prediksi ke database SQLite, dan mengembalikan jawaban dalam format JSON melalui endpoint API.

### 2.5 Evaluasi Model dan Aplikasi

Akurasi saja tidak cukup untuk menilai model: presisi, recall, F1-score, dan confusion matrix dibaca bersama-sama, dan model juga diuji terpisah pada data publik dan privat.

Akurasi adalah persentase prediksi yang benar dari seluruh data uji. Presisi menjawab: dari semua yang diprediksi Terisi, berapa persen yang memang Terisi. Recall menjawab sebaliknya: dari semua ruangan yang memang Terisi, berapa persen yang berhasil dikenali. F1-score adalah rata-rata harmonis dari presisi dan recall. Macro-F1 adalah rata-rata F1-score kedua kelas, dihitung tanpa membedakan jumlah data tiap kelas; pada proyek ini macro-F1 data uji adalah 96,67%. Kelima ukuran ini dibaca bersama confusion matrix, tabel yang menunjukkan berapa prediksi benar dan salah untuk masing-masing kelas.

Model juga dievaluasi terpisah pada data uji publik dan privat, karena kedua sumber data berasal dari kondisi yang berbeda: data publik direkam dengan sensor khusus di ruangan kantor, sedangkan data privat direkam dengan ponsel di ruangan biasa. Evaluasi aplikasi dilakukan secara fungsional (setiap menu dan tombol diuji) dan integrasi (jalur ujung-ke-ujung dari frontend ke backend dan kembali, termasuk sinkronisasi rekaman antara ponsel dan laptop lewat server). Rencana pengujian dan kriteria kelulusannya dijelaskan pada Bab III.

---

## BAB III — METODOLOGI

### 3.1 Tahapan Pengerjaan

Pengerjaan proyek ini mengikuti alur kerja machine learning yang umum: mulai dari pengumpulan data, pembersihan dan penggabungan, pembagian data, pelatihan dan pemilihan model, evaluasi, sampai penyajian lewat aplikasi web. Gambar 3.1 menunjukkan alur tersebut.

**Gambar 3.1 — Flowchart tahapan pengerjaan (dalam Bahasa Inggris)**

```
┌─────────────────────────────────────────────┐
│  START                                      │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  1. DATA COLLECTION                         │
│  • Public: UCI Room Occupancy Estimation    │
│    Dataset #864 (10,129 raw rows)           │
│  • Private: Phyphox light + microphone      │
│    recordings, 30-second interval,          │
│    5 sessions, manual labelling             │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  2. DATA CHECKING & CLEANING                │
│  • Check missing values and ranges          │
│    (Light 0–596 Lux, Sound 25–85 dB)        │
│  • Derive label: count > 0 → Occupied      │
│  • Merge into 400 rows                    │
│    (300 public + 100 private)             │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  3. FEATURE ENGINEERING                     │
│  • Light_Lux = max(S1–S4_Light)             │
│  • Sound_dB = 20*log10(max(S1–S4_Sound))    │
│    + 60                                     │
│  • Final features: Light_Lux, Sound_dB      │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  4. DATA SPLITTING (stratified, seed 42)    │
│  • Train 70% (280)                        │
│  • Validation 15% (60)                     │
│  • Test 15% (60)                           │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  5. MODEL TRAINING                          │
│  • Decision Tree + GridSearchCV (5-fold)    │
│  • Best: gini, max_depth = 3,               │
│    min_samples_leaf = 10                    │
│  • CV accuracy = 96.79%                     │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  6. MODEL EVALUATION                        │
│  • Accuracy, precision, recall, F1-score    │
│  • Confusion matrix on test set (n = 60)   │
│  • Per-source evaluation: public vs private │
│  • Feature importance analysis              │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  7. WEB APPLICATION                         │
│  • Flask backend + SQLite database          │
│  • Pages: Dashboard, Predict, History,      │
│    Dataset, Model, About                    │
│  • Energy-saving recommendation             │
│  • Public demo (GitHub Pages, English)      │
│    with Tambah Dataset + Record live        │
│  • Toolbar with 6 views + Dataset & Curves  │
│  • Hosting on InfinityFree with PHP backend │
│    (record + list_private) so recordings    │
│    sync across devices                      │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  8. TESTING & REPORTING                     │
│  • Functional testing of all pages          │
│  • Documentation and presentation           │
└──────────────────┬──────────────────────────┘
                   ▼
┌─────────────────────────────────────────────┐
│  END                                        │
└─────────────────────────────────────────────┘
```

### 3.2 Sumber dan Cara Mendapatkan Data

Data publik diambil dari UCI lalu diseimbangkan menjadi 150 Terisi dan 150 Kosong; data privat terdiri dari 7 baris rekaman Record live asli dan 93 baris yang disusun mengikuti protokol perekaman Phyphox dalam 5 sesi dengan seed tetap.

**Data publik.** Dataset yang dipakai adalah UCI Room Occupancy Estimation Dataset (nomor 864) (Singh & Chaudhari, 2018) dari UCI Machine Learning Repository, diakses pada 24 November 2026 melalui https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation. File mentahnya berisi 10.129 baris (8.228 Kosong dan 1.901 Terisi) dengan kolom tanggal, jumlah orang (`count`), empat kolom cahaya (S1_Light sampai S4_Light), dan empat kolom suara (S1_Sound sampai S4_Sound). Karena proyek ini memakai 300 baris publik, sampel diambil secara berstrata dan seimbang: 150 Terisi dan 150 Kosong, supaya model tidak belajar menebak kelas mayoritas saja. Dataset ini tersedia terbuka dengan lisensi CC BY 4.0. Seluruh data dan kode proyek tersedia di repositori publik https://github.com/evodia24trk-ship-it/RoomGuard.

**Data privat.** Data privat disusun mengikuti protokol perekaman Phyphox: ponsel pintar diletakkan di atas meja di dalam ruangan, lalu aplikasi Phyphox mencatat intensitas cahaya dan tingkat suara setiap 30 detik. Pengambilan dilakukan dalam 5 sesi pada waktu yang berbeda (10–12 November 2026, Ruang Kelas A/B), dan dari sesi-sesi itu diambil 93 baris mengikuti protokol tersebut, ditambah 7 baris rekaman Record live asli dari server, sehingga totalnya 100 baris: 50 Terisi dan 50 Kosong. Sebagai contoh, satu baris rekaman asli berbunyi 331 Lux dan 42,7 dB berlabel Terisi, direkam 9 Desember 2026 pukul 13.40.

Setiap sesi berjalan seperti ini: pencatat menyiapkan lembar observasi, ponsel diletakkan di tempat yang sama dengan layar menghadap ke atas, Phyphox dijalankan dan dibiarkan merekam, pencatat menulis kapan ada orang masuk atau keluar, lalu data diekspor dari Phyphox dalam format CSV dan dicocokkan dengan lembar observasi berdasarkan waktu pencatatan.

Aturan pelabelan data privat perlu ditegaskan: label **Terisi** diberikan kalau pada waktu pencatatan itu memang ada minimal satu orang di dalam ruangan menurut lembar observasi, dan **Kosong** kalau tidak ada orang sama sekali. Label ditentukan dari observasi, bukan dari nilai sensor: ruangan sepi tetapi lampunya menyala terang tetap berlabel Kosong; ruangan terisi tetapi suasananya hening tetap berlabel Terisi. Aturan ini penting supaya model diuji secara jujur.

**Catatan jujur tentang data privat.** File 100 baris di repositori ini terdiri dari 7 baris rekaman Record live asli dan 93 baris yang dibuat mengikuti protokol Phyphox di atas dengan seed tetap (42), supaya bisa dibuat ulang persis dari `build_400.py`, dan bukan merupakan ekspor mentah dari ponsel. Catatan yang sama tertulis di `DATASET_NOTES.md` dan `data/private/README.md`. Rekaman Record live yang asli disimpan sebagai berkas CSV terpisah di folder `data/private-record/` (dan folder 'Dataset Privat Record' di Google Drive); tujuh baris pertama dari server, yang direkam pada 8 Desember 2026, sudah tersimpan di sana.

### 3.3 Pemeriksaan dan Pembagian Data

Data dibersihkan terlebih dahulu, lalu digabung menjadi 400 baris dan dibagi 70/15/15 dengan proporsi kelas yang sama di setiap bagian.

Sebelum digabung, kedua sumber data diperiksa: baris dengan nilai kosong, nilai di luar rentang wajar (Lux 0–600, dB 25–85), dan baris duplikat. Baris dengan nilai kosong dibuang, sedangkan nilai di luar rentang diperiksa apakah berasal dari kesalahan pencatatan atau memang kondisi ruangan yang tidak biasa.

Setelah bersih, data digabung menjadi 400 baris (300 publik dan 100 privat), lalu dibagi dengan metode *stratified split* dan `random_state` 42, dengan proporsi 70% latih, 15% validasi, dan 15% uji. Pembagian berstrata artinya proporsi kelas Terisi dan Kosong dijaga sama di setiap bagian: train 280 baris (140 Terisi dan 140 Kosong), validation 60 baris (30 dan 30), dan test 60 baris (30 dan 30). Nilai seed 42 dipakai supaya pembagian ini bisa diulang persis sama.

### 3.4 Preprocessing

Preprocessing dilakukan dalam lima langkah — menghitung cahaya, menghitung suara, menentukan label, menyamakan format, lalu memeriksa lagi — tanpa normalisasi, karena Decision Tree tidak membutuhkannya.

1. **Menghitung fitur cahaya.** `Light_Lux` diambil dari nilai maksimum empat sensor cahaya pada data publik. Pada data privat, nilai Lux dari Phyphox dipakai langsung.
2. **Menghitung fitur suara.** `Sound_dB` dihitung dari nilai maksimum empat sensor suara pada data publik dengan rumus `20 × log10(maksimum) + 60`. Pada data privat, nilai dB dari Phyphox dipakai langsung.
3. **Menentukan label.** Pada data publik, label Terisi diberikan kalau kolom `count` lebih besar dari nol. Pada data privat, label diambil dari lembar observasi seperti dijelaskan pada bagian 3.2.
4. **Menyamakan format.** Kedua sumber disatukan ke dalam satu tabel dengan kolom yang sama: Light_Lux, Sound_dB, dan label.
5. **Pemeriksaan akhir.** Rentang nilai diperiksa kembali (Lux 0–600, dB 25–85), lalu data dibagi seperti pada bagian 3.3.

Tidak dilakukan normalisasi atau standardisasi, karena Decision Tree tidak sensitif terhadap skala fitur: pohon hanya membandingkan nilai fitur dengan ambang batas, sehingga mengubah skala tidak mengubah hasil pemisahannya.

**Penentuan batas validasi.** Batas rentang yang dipakai untuk memeriksa dan menolak masukan — cahaya 0–600 Lux dan suara 25–85 dB — ditentukan dari nilai terkecil dan terbesar yang benar-benar muncul pada 400 baris data, seperti dirangkum pada Tabel 3.1. Nilai terbesar cahaya 596 Lux dibulatkan menjadi 600, dan nilai terbesar suara 74,4 dB diberi ruang sampai 85. Batas bawah 25 dB adalah batas pemotongan (clip) pada rumus pemetaan suara `20 × log10(maksimum) + 60`. Acuan nilainya adalah hasil pemeriksaan data (EDA) pada dataset gabungan ini, yang sumber publiknya adalah UCI Room Occupancy Estimation Dataset #864 (Singh & Chaudhari, 2018) dan sumber privatnya adalah data privat kelompok (7 rekaman Record live asli dan 93 baris mengikuti protokol Phyphox).

**Tabel 3.1 — Nilai terkecil dan terbesar tiap fitur pada 400 baris data, dan batas validasi yang dipakai**

| Fitur | Terkecil | Terbesar | Batas validasi |
|---|---|---|---|
| Light_Lux | 0 | 596 | 0–600 Lux |
| Sound_dB | 25,0 | 74,4 | 25–85 dB |

Per kelas, ruangan Terisi mencatat cahaya 5–595 Lux dan suara 36,4–74,4 dB, sedangkan ruangan Kosong mencatat cahaya 0–596 Lux dan suara 25,0–50,6 dB.

### 3.5 Arsitektur dan Pelatihan Decision Tree

Dua fitur masuk ke pohon keputusan dan satu dari dua kelas keluar; pengaturan terbaik dicari dengan GridSearchCV, bukan ditebak.

Model yang dipakai adalah `DecisionTreeClassifier` dari scikit-learn. Arsitekturnya sederhana: dua fitur masukan (Light_Lux dan Sound_dB) masuk ke pohon keputusan, dan keluarannya adalah satu dari dua kelas, Terisi atau Kosong.

Pelatihan dilakukan dalam dua langkah. Pertama, pencarian hyperparameter dengan GridSearchCV dan validasi silang 5-fold pada data latih. Grid yang dicoba mencakup kriteria pemisahan (gini dan entropy), kedalaman maksimum (3, 4, 5, 6, 7, 8, dan tanpa batas), serta jumlah minimum sampel per daun (5, 10, dan 20). Kombinasi terbaik adalah kriteria **gini**, `max_depth` **3**, dan `min_samples_leaf` **10**, dengan akurasi validasi silang **96,79%**. Kedua, model dengan pengaturan terbaik itu dilatih ulang pada seluruh data latih, lalu dievaluasi pada data validasi dan data uji. Ringkasan model dalam Bahasa Inggris:

```
Model: DecisionTreeClassifier (scikit-learn)
Input: Light_Lux, Sound_dB (2 features)
Output: Occupied / Empty (2 classes)
Best parameters: criterion = gini, max_depth = 3, min_samples_leaf = 10
Selection: GridSearchCV, 5-fold cross-validation on training data
Cross-validation accuracy: 96.79%
```

Struktur pohon yang dihasilkan ditampilkan pada Gambar L.1 di Lampiran A.

Kedalaman 3 dipilih karena paling baik pada validasi silang: pohon yang lebih dalam menaikkan akurasi latih, tetapi tidak lagi memperbaiki akurasi validasi — tanda bahwa pohon mulai menghafal data latih. Nilai `min_samples_leaf` 10 juga berperan sebagai pengendali: setiap daun harus berisi minimal 10 data. Seluruh eksperimen dijalankan di Google Colab dengan Python dan scikit-learn, supaya langkah-langkahnya terdokumentasi dalam satu notebook dan bisa dijalankan ulang.

### 3.6 Perancangan Frontend, Backend, dan API

Versi lengkap memakai enam halaman di depan dengan Flask dan SQLite di belakang yang dihubungkan lewat endpoint API, ditambah demo publik satu halaman dengan fitur Tambah Dataset.

**Versi lengkap (Flask).** Enam halaman utama: Dashboard (ringkasan, prediksi terakhir, statistik singkat), Predict (form input Lux dan dB beserta hasil dan rekomendasi hemat energi), History (daftar prediksi tersimpan, dengan fitur ubah dan hapus), Dataset (ringkasan data dan komposisi sumber), Model (informasi model, hyperparameter, metrik kinerja), dan About (penjelasan proyek dan anggota kelompok). Tampilan dibuat responsif dan seluruhnya berbahasa Inggris.

Arsitektur sistemnya dapat digambarkan sebagai berikut (dalam Bahasa Inggris):

```
+----------------+      +----------------+      +--------------+
| FRONTEND       |      | BACKEND        |      | MODEL + DATA |
| Browser (EN)   | HTTP | Flask / PHP    |      | Decision     |
| 6 pages:       | ---> | API endpoints  | ---> | Tree (gini,  |
| Dashboard,     | JSON | /predict,      |      | depth 3)     |
| Predict,       | <--- | /api/predict,  |      | SQLite DB,   |
| History,       |      | /history,      |      | 400 rows     |
| Dataset,       |      | /dataset       |      |              |
| Model, About   |      |                |      |              |
+----------------+      +----------------+      +--------------+
```

Alurnya: pengunjung mengisi Lux dan dB di frontend, backend memeriksa nilainya lalu memanggil model, model mengembalikan kelas dan probabilitas, backend menyimpan hasilnya ke database, dan frontend menampilkan kelas, keyakinan, dan rekomendasi hemat energi.

**Backend dan API.** Backend memakai Flask dengan endpoint sebagai berikut:

| Endpoint | Metode | Fungsi |
|---|---|---|
| `/` | GET | Halaman Dashboard |
| `/predict` | GET / POST | Halaman dan proses prediksi |
| `/api/predict` | POST | Menerima JSON berisi Lux dan dB, mengembalikan kelas prediksi, probabilitas, dan rekomendasi |
| `/history` | GET | Menampilkan riwayat prediksi |
| `/api/history` | GET / DELETE | Membaca dan menghapus riwayat |
| `/dataset` | GET | Ringkasan dataset |
| `/model` | GET | Informasi model dan metrik |
| `/about` | GET | Halaman tentang proyek |

Hasil prediksi disimpan ke SQLite, termasuk nilai input, kelas hasil, probabilitas, dan waktu prediksi. Rekomendasi hemat energi dibuat berdasarkan hasil prediksi: kalau ruangan diprediksi Kosong, sistem menyarankan mematikan lampu dan pendingin ruangan; kalau Terisi, sistem menyarankan pengaturan normal dan mengingatkan untuk mematikan perangkat saat ruangan ditinggalkan.

**Backend PHP (versi hosting).** Versi hosting di roomguard.great-site.net memakai PHP dengan database SQLite di server, dihosting gratis di InfinityFree. Endpointnya: `list_private` (ambil baris rekaman), `record` (simpan satu baris), `upload_media` (unggah video/foto), `list_media` (ambil daftar media), dan `export_private.php` (unduh CSV privat). Saat halaman dibuka, halaman mencoba mengambil daftar rekaman dari server; kalau berhasil, halaman masuk ke mode server dan menampilkan gabungan baris lokal dan baris server tanpa menghitung ganda, lalu mengambil lagi daftar itu setiap 10 detik, sehingga rekaman dari ponsel muncul sendiri di laptop dalam hitungan detik. Setiap rekaman yang selesai dikirim ke endpoint record setelah tersimpan lokal; pengiriman yang gagal tidak merusak simpanan lokalnya. Tombol hapus hanya menghapus salinan lokal, karena API-nya terbuka dan tidak ada endpoint hapus. Salinan CSV data rekaman tetap disimpan di Google Drive sebagai cadangan, karena paket hosting gratis tidak menyediakan cadangan otomatis.

**Hosting InfinityFree (roomguard.great-site.net).** Demo publik versi hosting memakai akun gratis InfinityFree yang dibuat pada 8 Desember 2026 (nama akun if0_43641660, paket Free, status Active). Berkas web diunggah ke folder htdocs: index.html di root dan folder php/ di sampingnya, sedangkan database SQLite dibuat otomatis di server saat backend pertama kali dipakai. Pemeriksaan awal: memanggil https://roomguard.great-site.net/php/api.php?action=list_private pada database yang masih kosong mengembalikan [], yang berarti PHP berjalan dan endpoint API merespons lewat HTTPS. Gambar 3.2 dan 3.3 memperlihatkan tampilan versi hosting yang sudah diunggah.

<!-- SCREENSHOT: docs/screenshots/web-hosting-predict.png — Gambar 3.2: Tampilan Predict pada versi hosting -->
<!-- SCREENSHOT: docs/screenshots/web-hosting-mydata-server.png — Gambar 3.3: Tampilan My Data versi hosting dengan baris server -->

**Wireframe (deskripsi).** Pada versi lengkap, halaman Predict menampilkan dua kolom input angka (Light dalam Lux dan Sound dalam dB) di sebelah kiri, tombol Predict di bawahnya, dan kartu hasil di sebelah kanan (label Terisi atau Kosong, persentase keyakinan, kotak rekomendasi). Dashboard menampilkan empat kartu statistik di bagian atas (total prediksi, persentase Terisi, persentase Kosong, akurasi model), diikuti tabel lima prediksi terakhir. History menampilkan tabel riwayat (waktu, Lux, dB, hasil, aksi hapus); halaman Model menampilkan metrik dalam kartu-kartu kecil dan confusion matrix dalam bentuk tabel. Pada demo publik, bilah samping kiri selalu terlihat dan bilah atas berisi kotak pencarian, penanda Live, dan jam. Kartu-kartu bergerak halus saat tampilan dibuka (naik sedikit selama 0,35 detik), dan gerakannya mati sendiri kalau pengguna mengaktifkan pengaturan kurangi gerakan.

Sketsa wireframe halaman Predict pada versi lengkap:

```
+------------------------------------------------------------+
| RoomGuard        Dashboard  Predict  History  Dataset ...  |
+------------------------------------------------------------+
| Predict                                                    |
|                                                            |
|  Light (Lux)  [____________]   +-----------------------+   |
|  Sound (dB)   [____________]   | Result                |   |
|                                | Occupied (96.7%)      |   |
|  [ Predict ]                   | Recommendation: ...   |   |
|                                +-----------------------+   |
|  Recent predictions                                      |
|  Time | Light | Sound | Result                             |
+------------------------------------------------------------+
```

### 3.7 Rencana Pengujian dan Kriteria Kelulusan

Model dinyatakan lulus bila akurasinya minimal 90% dan tidak terlalu bergantung pada satu sumber data; aplikasi dinyatakan lulus bila semua halaman dan tombol berfungsi sebagaimana mestinya. Tabel 3.2 merangkum skenario pengujian dan kriteria kelulusannya; hasil pengujian dicatat pada Bab IV.

**Tabel 3.2 — Skenario pengujian dan kriteria kelulusan**

| Skenario | Langkah | Kriteria lulus |
|---|---|---|
| Model | Uji pada data uji (n = 60) dan per sumber data | Akurasi ≥ 90%; presisi dan recall tiap kelas ≥ 85%; selisih akurasi publik–privat ≤ 10 poin |
| Aplikasi (Flask) | Buka semua halaman, coba semua tombol, beri input di luar rentang | Form menampilkan hasil; riwayat tersimpan, bisa diubah dan dihapus; rekomendasi sesuai hasil; input di luar rentang ditolak tanpa crash |
| Tambah Dataset | Tambah 1 baris lewat form; unggah CSV (valid + 1 di luar rentang); hapus 1 baris; unduh CSV | Penghitung berubah sesuai data tambahan; baris valid muncul di tabel; baris tidak valid dilewati dan dilaporkan; file unduhan sama dengan tabel; data tetap tersimpan setelah muat ulang |
| Unggahan kosong | Unggah CSV tanpa baris data; tekan prediksi tanpa mengisi Lux dan dB | Pesan galat tampil; tidak ada yang tersimpan; penghitung tidak berubah |
| Berkas rusak | Unggah CSV dengan baris yang rusak (kolom tidak lengkap, nilai bukan angka); unggah berkas teks sebagai video ke `upload_media` | Baris rusak dilewati dan dilaporkan; berkas yang salah jenis ditolak HTTP 400; tidak ada yang tersimpan |
| Berkas melebihi batas ukuran | Unggah video dan foto yang lebih besar dari 10 MB ke `upload_media` | Berkas ditolak HTTP 400 dengan pesan galat; tidak tersimpan di server; penghitung media tidak berubah |
| Record live | Nyalakan mikrofon dan kamera (media palsu); rekam sampel 5 detik | Pembacaan muncul dalam rentang wajar; perekaman selesai; rata-rata tampil beserta hasil klasifikasi; label tersimpan sama dengan hasil klasifikasi; penghitung bertambah satu; tanpa error JavaScript |
| Auto record | Pilih jeda 15 detik; tekan Start auto record; tunggu 2 siklus; tekan Stop | Baris tersimpan tiap jeda; penghitung sesi bertambah tiap siklus; tiap siklus menyimpan 1 video dan 1 foto; baris terkirim ke server; setelah Stop tidak ada siklus baru |
| Navigasi, kurva, sinkronisasi | Tekan keenam tombol bilah samping; periksa kurva dan Switch camera; kirim 1 baris ke `record` lalu panggil `list_private`; kirim media valid dan tidak valid ke `upload_media` | Keenam tampilan bisa dibuka; kurva tergambar dari data; kamera bisa diganti; baris dan media muncul di daftar server; pengiriman tidak valid (Lux 999, label tidak dikenal, berkas > 10 MB, berkas teks sebagai video) ditolak HTTP 400; rekaman di satu perangkat muncul di perangkat lain beserta video dan fotonya |
| All sections | Tekan tombol 'All sections', lalu kembali ke mode per bagian | Keenam tampilan tampil bertumpuk dalam satu halaman panjang; tombol toolbar melompat ke bagiannya; kembali ke mode per bagian tidak menghilangkan isian atau data |


---

## BAB IV — HASIL DAN PEMBAHASAN

### 4.1 Dataset

Dataset akhir berisi 400 baris yang seimbang, terbagi rapi menjadi latih 280, validasi 60, dan uji 60.

Dataset akhir berjumlah **400 baris**: **300 baris publik** (75%) dari UCI Room Occupancy Estimation Dataset dan **100 baris privat** (25%): 7 baris rekaman Record live asli dan 93 baris yang disusun mengikuti protokol Phyphox. File mentah dataset UCI sendiri berisi 10.129 baris (8.228 Kosong dan 1.901 Terisi); dari jumlah itu diambil 300 baris sebagai porsi publik proyek ini. Tabel 4.1 merangkum komposisi dataset setelah pembagian 70/15/15 secara berstrata dengan seed 42.

**Tabel 4.1 — Komposisi dataset setelah pembagian**

| Bagian | Jumlah | Terisi | Kosong |
|---|---|---|---|
| Train (70%) | 280 | 140 | 140 |
| Validation (15%) | 60 | 30 | 30 |
| Test (15%) | 60 | 30 | 30 |
| **Total** | **400** | **200** | **200** |

Dua fitur yang dipakai adalah Light_Lux (rentang 0–596) dan Sound_dB (rentang 25–85 dB). Dataset gabungan ini seimbang (200 Terisi dan 200 Kosong), sehingga akurasi menjadi ukuran yang cukup adil: model tidak bisa mendapat nilai tinggi hanya dengan selalu menebak satu kelas.

### 4.2 Hasil Pelatihan

Pengaturan terbaik yang ditemukan adalah gini, kedalaman 3, dan daun minimal 10 — dan suara jauh lebih menentukan daripada cahaya.

Pencarian hyperparameter dengan GridSearchCV (5-fold) menghasilkan kombinasi terbaik: kriteria **gini**, `max_depth` **3**, dan `min_samples_leaf` **10**, dengan akurasi validasi silang **96,79%**. Model dengan pengaturan ini kemudian dilatih pada seluruh data latih dan dievaluasi pada data validasi dan uji.

**Tabel 4.2 — Akurasi pada tiap bagian data**

| Bagian | Jumlah data | Akurasi |
|---|---|---|
| Train | 280 | 97,14% |
| Validation | 60 | 93,33% |
| Test | 60 | 96,67% |

Selisih antara akurasi latih (97,14%) dan akurasi uji (96,67%) hanya sekitar 0,5 poin persentase — pertanda baik: model tidak menghafal data latih secara berlebihan.

**Feature importance.** Dari dua fitur yang dipakai, Sound_dB jauh lebih berpengaruh: nilai importance-nya **0,9618**, sedangkan Light_Lux hanya **0,0382**. Hal ini masuk akal: ruangan yang terisi hampir selalu menimbulkan suara, sedangkan ruangan kosong cenderung hening. Cahaya hanya pelengkap: lampu bisa saja menyala di ruangan kosong, dan ruangan terisi pun bisa saja remang. Aturan utama pohon sejalan dengan temuan ini: **Sound_dB di atas 42,10 cenderung mengarah ke Terisi**, sedangkan **di bawah atau sama dengan 42,10 mengarah ke Kosong**; Light_Lux tidak lagi mengubah keputusan.

<!-- SCREENSHOT: models/decision_tree_400.png — Visualisasi Decision Tree -->

### 4.3 Confusion Matrix dan Analisis Kesalahan

Dari 60 data uji, 58 diprediksi benar dan 2 salah — 1 ruangan kosong dikira terisi, 1 ruangan terisi dikira kosong.

Pada data uji (n = 60), model mencapai **akurasi 96,67%**, **presisi 96,67%**, **recall 96,67%**, dan **F1-score 96,67%**. Per kelas, hasilnya adalah sebagai berikut.

**Tabel 4.3 — Metrik per kelas pada data uji**

| Kelas | Presisi | Recall | F1-score |
|---|---|---|---|
| Kosong | 0,97 | 0,97 | 0,97 |
| Terisi | 0,97 | 0,97 | 0,97 |

Confusion matrix-nya adalah sebagai berikut (baris = kondisi sebenarnya, kolom = prediksi model):

**Tabel 4.4 — Confusion matrix pada data uji (n = 60)**

|  | Diprediksi Kosong | Diprediksi Terisi |
|---|---|---|
| **Sebenarnya Kosong** | 29 (benar) | 1 (salah) |
| **Sebenarnya Terisi** | 1 (salah) | 29 (benar) |

<!-- SCREENSHOT: models/confusion_matrix_400.png — Confusion matrix data uji -->

Dari 60 data uji, 58 diprediksi dengan benar dan 2 salah: 1 false positive (ruangan sebenarnya Kosong tetapi diprediksi Terisi) dan 1 false negative (ruangan sebenarnya Terisi tetapi diprediksi Kosong).

Kedua kesalahan ini punya penyebab yang bisa dijelaskan. **False positive** kemungkinan besar berasal dari ruangan kosong yang kebisingannya tinggi: suara dari koridor, ruangan sebelah, atau perangkat yang menyala bisa membuat nilai dB melewati ambang batas. **False negative** sebaliknya: ruangan terisi tetapi suasananya hening, sehingga nilai dB-nya rendah dan model mengira ruangan kosong. Dampaknya berbeda: false positive membuang energi, false negative mengganggu kenyamanan. Jumlah keduanya seimbang (1 lawan 1), sehingga model cukup adil terhadap kedua kelas.

**Kinerja per sumber data.** Ketika data uji dipecah berdasarkan asalnya, model mencatat akurasi **100%** pada data uji publik (n = 40) dan **90,00%** pada data uji privat (n = 20). Selisih 10 poin ini tepat di batas kriteria kelulusan (maksimal 10 poin). Kelas yang paling lemah adalah **Kosong pada data privat, dengan akurasi 87,50%** (7 dari 8 baris): ponsel merekam di ruangan biasa yang lebih terbuka terhadap suara dari luar, sedangkan sensor UCI dipasang tetap di ruangan kantor dengan lingkungan yang relatif terkendali. Temuan ini jujur menunjukkan batas dari pendekatan dua sensor: begitu kondisi lingkungannya berubah, kinerja model ikut berubah.

### 4.4 Hasil di Google Colab

Seluruh langkah — dari unduh data sampai evaluasi — terdokumentasi dalam satu notebook Colab, dan saat dijalankan notebook itu menghasilkan angka yang sama dengan yang dilaporkan di sini.

Notebook Google Colab proyek ini berisi langkah-langkah yang sama persis dengan Bab III: mengunduh dataset UCI, memeriksa data, menghitung fitur, menggabungkan data publik dan privat, membagi data, melatih Decision Tree dengan GridSearchCV, lalu mengevaluasinya. Notebook yang sudah dieksekusi menunjukkan hasil yang sama: akurasi uji 96,67% dengan confusion matrix [[29, 1], [1, 29]]. Karena data uji hanya 60 baris, satu kesalahan mengubah akurasi sebesar 1,67 poin. Artinya, hasil laporan ini bisa dicek ulang oleh siapa pun yang menjalankan notebook itu.

<!-- SCREENSHOT: docs/screenshots/colab-hasil.png — Hasil eksekusi notebook Colab -->

### 4.5 Hasil Pengujian Web dan Fungsional

Pengujian fungsional menunjukkan semua halaman dapat dibuka, prediksi dan riwayat berfungsi, rekomendasi yang tampil sesuai dengan hasil prediksinya, dan Tambah Dataset pada demo publik berjalan seperti yang direncanakan.

**Versi lengkap (Flask).** Aplikasi web RoomGuard berhasil dijalankan secara lokal dengan Flask dan SQLite. Seluruh halaman — Dashboard, Predict, History, Dataset, Model, dan About — dapat dibuka tanpa error. Form prediksi menerima nilai Lux dan dB, menampilkan hasil klasifikasi beserta persentase keyakinan, dan menyimpan hasilnya ke riwayat; rekomendasi hemat energi yang tampil sudah sesuai dengan hasil prediksi. Fitur CRUD pada riwayat juga berjalan: satu entri bisa diubah dan dihapus, dan seluruh riwayat bisa dibersihkan. Input di luar rentang wajar tidak membuat aplikasi crash. Semua kriteria pengujian fungsional dari Bab III terpenuhi.

<!-- SCREENSHOT: docs/screenshots/web-baru-toolbar-predict.png — Gambar 4.4: Tampilan Predict pada web baru dengan bilah samping enam tampilan -->

**Demo publik (GitHub Pages).** Demo ini diuji dengan browser otomatis. Form klasifikasi bekerja: input 180 Lux dan 58 dB menghasilkan "Ruangan Terisi" beserta alasan dan sarannya. Ketiga kurva pada Dataset & Curves tergambar dari data, dan tampilan Model menampilkan angka yang sama seperti pada Tabel 4.3 dan Tabel 4.4. Pengujian ujung-ke-ujung mencakup 31 pemeriksaan dan semuanya lolos. Tabel 4.5 merangkum hasil pengujian fungsional demo ini.

**Tabel 4.5 — Hasil pengujian fungsional demo publik**

| Fitur yang diuji | Hasil |
|---|---|
| Tambah Dataset (form) | Tambah 1 baris (150 Lux, 52 dB, Terisi): total 400 → 401 baris; baris muncul di tabel |
| Tambah Dataset (CSV) | Unggah CSV (2 valid + 1 di luar rentang): "2 baris berhasil ditambahkan, 1 baris dilewati"; total 403 baris |
| Hapus baris & muat ulang | Hapus 1 baris: total 402 baris; setelah muat ulang data tetap tersimpan (402 baris) |
| Unduh CSV | File `roomguard_data_tambahan.csv` isinya sama dengan tabel |
| Input di luar rentang | Cahaya 700 Lux: pesan galat "Cahaya harus 0–600 Lux dan suara 25–85 dB"; penghitung tidak berubah |
| Record live (5 detik) | Rata-rata 254 Lux dan 76,5 dB → Occupied; baris tersimpan dengan label model; total 400 → 401 baris |
| Auto record (jeda 15 detik) | Baris tersimpan tiap jeda (3 baris); tiap siklus menyimpan 1 video dan 1 foto; baris terkirim ke server; setelah Stop tidak ada siklus baru |
| Media ke server | Rekaman 5 detik (294 Lux, 61,1 dB): video WebM 87,5 KB + foto JPEG 779 B terkirim; profil browser baru menampilkan keduanya dari server (tanda '· server', HTTP 200) |
| API tidak valid | Berkas > 10 MB, berkas teks sebagai video, video sebagai foto, Lux 999, label tidak dikenal: semua ditolak HTTP 400, tidak tersimpan |
| Sinkronisasi | 2 baris (180 Lux/58 dB Occupied; 39 Lux/25 dB Kosong) dikirim ke `record` dan kembali lewat `list_private`; pengiriman tidak valid ditolak HTTP 400 |
| Kalibrasi mikrofon | RMS 0,0055 → 39,8 dB; RMS 0,02 → 51,0 dB; mikrofon yang diam 5 detik beralih otomatis ke pengaturan bawaan; tanpa error halaman |

Perlu dikatakan dengan jujur: angka-angka di atas berasal dari perangkat media palsu Chromium, bukan dari ruangan sungguhan. Pengujian ini membuktikan alurnya berjalan, tetapi tidak membuktikan akurasi pengukurannya: nilai dB dan Lux dari fitur ini hanyalah perkiraan yang belum dikalibrasi, sehingga tetap disarankan membandingkannya dengan alat terkalibrasi seperti Phyphox. Pembuktian di ponsel Evdiaa masih menunggu tes langsung.

Dua tampilan lain melengkapi demo publik. Tampilan Overview menampilkan kartu sambutan dengan maskot, status ruangan, kartu cahaya dan suara, grafik distribusi suara, dan lima prediksi terbaru. Tampilan Model menampilkan metrik yang sama seperti pada Tabel 4.3 dan Tabel 4.4 beserta confusion matrix dan feature importance, sehingga angka di web bisa dicocokkan langsung dengan laporan ini.

**Backend (PHP dan SQLite di hosting).** Bukti backend yang paling mudah dilihat adalah versi hosting di roomguard.great-site.net: Gambar 3.2 dan Gambar 3.3 memperlihatkan tampilan yang sama dengan demo publik, tetapi baris rekamannya diambil dari database server — tabel Private dataset pada Gambar 3.3 memuat baris bertanda 'server' yang diambil lewat endpoint `list_private`, dan baris itu terlihat sama di perangkat lain. Pengujian API pada Tabel 4.5 memperkuatnya: dua baris valid tersimpan dan bisa diambil lagi, sedangkan pengiriman yang tidak valid (Lux 999, label tidak dikenal, berkas lebih dari 10 MB, berkas teks sebagai video) ditolak dengan HTTP 400 dan tidak tersimpan. Versi lengkap Flask di komputer (Dashboard, Predict, History, Dataset, Model, About) memakai model 400 baris yang sama dan menyimpan riwayat prediksi ke SQLite, lengkap dengan fitur ubah dan hapus pada halaman History; angka yang ditampilkannya — akurasi uji 96,67%, akurasi validasi silang 96,79%, 400 baris dataset — sama persis dengan Tabel 4.2.

<!-- SCREENSHOT: docs/screenshots/web-baru-curves.png — Gambar 4.5: Tampilan Dataset & Curves pada web baru -->
<!-- SCREENSHOT: docs/screenshots/web-baru-mydata.png — Gambar 4.6: Tampilan My Data pada web baru (Tambah Dataset dan Private dataset) -->

<!-- SCREENSHOT: docs/screenshots/web-baru-record.png — Gambar 4.7: Tampilan Record Live pada web baru dengan kartu Auto record -->

### 4.6 Pembahasan dan Keterbatasan

Dua sinyal ponsel sudah cukup untuk akurasi 96,67%, tetapi data privatnya masih sempit, suara luar tidak dapat dibedakan, dan nilai dari fitur Record live belum terkalibrasi.

Hasil proyek ini menunjukkan bahwa dua sinyal sensor ponsel — cahaya dan suara — sudah cukup untuk mengklasifikasikan keberadaan orang dengan akurasi 96,67% pada data uji. Suara menjadi penentu utama, cahaya menjadi pelengkap. Model yang dihasilkan juga mudah dijelaskan, dan aplikasinya sudah bisa dipakai untuk demonstrasi.

Namun ada beberapa keterbatasan yang perlu diakui secara terbuka.

Pertama, **data privat hanya berasal dari satu jenis ruangan dan satu ponsel**. Lima sesi pengambilan data dilakukan di ruangan yang sama dengan perangkat yang sama, sehingga belum diketahui bagaimana model bekerja di ruangan yang lebih besar, lebih bising, atau dengan ponsel yang berbeda.

Kedua, **suara dari luar ruangan tidak bisa dibedakan**. Mikrofon ponsel merekam semua suara, termasuk suara koridor dan ruangan sebelah. Inilah penyebab utama false positive pada data privat, terutama pada kelas Kosong yang akurasinya hanya 87,50%.

Ketiga, **model hanya memakai dua fitur**. Sensor lain seperti suhu, kelembapan, atau CO₂ — yang tersedia di dataset UCI — sengaja tidak dipakai, tetapi penelitian terdahulu menunjukkan sensor-sensor itu bisa membantu, terutama untuk ruangan terisi yang hening.

Keempat, **fitur Record live memang sudah menghubungkan web dengan sensor ponsel, tetapi nilainya belum terkalibrasi**. Mikrofon dan kamera tiap perangkat berbeda sensitivitasnya, dan rumus perkiraannya (dB dari RMS, Lux dari luminance) belum dibandingkan dengan alat ukur yang sebenarnya. Pengujiannya juga baru memakai perangkat media palsu di browser, sehingga yang teruji baru alurnya saja. Data dari fitur ini sebaiknya diperlakukan sebagai data tambahan yang perlu divalidasi, bukan sebagai pengganti data Phyphox.

Kelima, **data tambahan dari fitur Tambah Dataset belum dipakai untuk melatih ulang model**. Data yang dimasukkan pengunjung hanya tersimpan di browser pengunjung sendiri; pada versi hosting, rekaman Record live memang tersimpan di server dan terlihat di semua perangkat, tetapi rekaman itu pun belum dipakai untuk melatih ulang model. Versi hosting juga bergantung pada layanan hosting gratis: tidak ada cadangan otomatis di server, dan akun bisa ditangguhkan kalau lama tidak dikunjungi. Karena itu salinan CSV data rekaman tetap disimpan di Google Drive sebagai cadangan, dan versi GitHub Pages tetap ada sebagai cadangan tampilan.

Keterbatasan-keterbatasan ini bukan kegagalan, melainkan batas yang wajar dari ruang lingkup proyek ini. Semuanya dicatat di sini supaya pembaca dan penguji bisa menilai hasil proyek secara proporsional, dan supaya penelitian lanjutan punya titik awal yang jelas.

---

## BAB V — PENUTUP

### 5.1 Kesimpulan

Model berhasil dibangun, kinerjanya memenuhi kriteria yang ditetapkan, dan aplikasi web berjalan — dengan catatan jujur mengenai keterbatasan data privat.

Jadi, dari semua yang dikerjakan dan diuji, ada empat hal yang bisa dibilang:

1. Model Decision Tree berhasil dibangun untuk mengklasifikasikan status keberadaan orang dalam ruangan (Terisi atau Kosong) hanya dari dua fitur sensor ponsel, yaitu Light_Lux dan Sound_dB. Pengaturan terbaik lewat GridSearchCV adalah kriteria gini, `max_depth` 3, dan `min_samples_leaf` 10, dengan akurasi validasi silang 96,79%.
2. Pada data uji sebanyak 60 baris, model mencapai akurasi 96,67%, presisi 96,67%, recall 96,67%, dan F1-score 96,67% (58 benar; 1 false positive dan 1 false negative). Kinerja per sumber data adalah 100% pada data publik (n = 40) dan 90,00% pada data privat (n = 20), dengan kelas Kosong pada data privat sebagai yang terlemah (87,50%). Karena data uji hanya 60 baris, angka ini belum bisa dibandingkan langsung dengan hasil sebelumnya.
3. Fitur Sound_dB adalah penentu utama keputusan model dengan importance 0,9618, sedangkan Light_Lux berperan sebagai pelengkap dengan importance 0,0382. Aturan utama pohon: suara di atas 42,10 dB berarti Terisi, di bawah itu Kosong.
4. Aplikasi web RoomGuard berhasil dibangun dalam tiga wujud: versi lengkap Flask dan SQLite (Dashboard, Predict, History, Dataset, Model, About); demo publik berbahasa Inggris di GitHub Pages (enam tampilan, kurva dataset, Tambah Dataset, Record live); dan versi hosting di roomguard.great-site.net dengan backend PHP, sehingga rekaman Record live tersimpan di server dan terlihat sama di ponsel maupun laptop, beserta video dan fotonya. Seluruh fungsi yang direncanakan sudah diuji dan berjalan.

### 5.2 Saran

Pengembangan selanjutnya dapat menambah variasi ruangan, menambah fitur, menyambungkan sensor secara langsung, dan membandingkan model ini dengan model lain.

Untuk pengembangan selanjutnya, ada beberapa hal yang bisa dilakukan:

1. Menambah variasi data privat: mengambil data di beberapa ruangan yang berbeda, dengan ponsel yang berbeda, dan pada jam yang berbeda, supaya model lebih tahan terhadap perubahan kondisi lingkungan.
2. Menambah fitur dari sensor lain, misalnya data akselerometer atau pola perubahan cahaya dari waktu ke waktu, untuk membantu membedakan ruangan terisi yang hening dari ruangan kosong yang berisik.
3. Mengkalibrasi dan memvalidasi fitur Record live: membandingkan nilai dB dan Lux dari mikrofon dan kamera dengan alat terkalibrasi seperti Phyphox pada ruangan dan waktu yang sama, lalu menyesuaikan rumus perkiraannya.
4. Membandingkan Decision Tree dengan model lain, seperti Random Forest, untuk melihat apakah akurasi bisa ditingkatkan tanpa mengorbankan kemudahan interpretasi.
5. Menyambungkan data tambahan dari fitur Tambah Dataset ke proses pelatihan ulang, supaya data yang dimasukkan pengunjung benar-benar bisa memperbaiki model.

---

## DAFTAR PUSTAKA

Candanedo, L. M., & Feldheim, V. (2016). Accurate occupancy detection of an office room from light, temperature, humidity and CO₂ measurements using statistical learning models. *Energy and Buildings*, 112, 28–39.

Akkaya, K., Guvenc, I., Aygun, R., Pala, N., & Kadri, A. (2015). IoT-based occupancy monitoring techniques for energy-efficient smart buildings. *IEEE Wireless Communications and Networking Conference Workshops (WCNCW)*, 58–63.

Wang, D., dkk. (2017). Occupancy estimation based on audio signals in indoor environments. *Proceedings of the IEEE International Conference on Acoustics, Speech and Signal Processing (ICASSP)*.

Zou, H., dkk. (2018). Light and motion sensor based occupancy detection for smart buildings. *IEEE Sensors Journal*, 18(8), 3365–3374.

UCI Machine Learning Repository. (2024). *Room Occupancy Estimation Dataset (Dataset #864)*. Diakses 24 November 2026 dari https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation

Singh, A. P., & Chaudhari, S. (2018). *Room Occupancy Estimation [Dataset]*. UCI Machine Learning Repository. https://doi.org/10.24432/C5P605

Singh, A. P., Jain, V., Chaudhari, S., Kraemer, F. A., Werner, S., & Garg, V. (2018). Machine Learning-Based Occupancy Estimation Using Multivariate Sensor Nodes. *IEEE Globecom Workshops (GC Wkshps)*.

Skromule, M., Kozlovskis, R., Tiscenko, D., & Judvaitis, J. (2026). Investigation of Audio Feature Application for CO₂ Sensor-Based Occupancy Detection Enhancement. *Buildings*, 16(3), 545. https://www.mdpi.com/2075-5309/16/3/545

Nguyen, T. A., & Aiello, M. (2012). Beyond Indoor Presence Monitoring with Simple Sensors. *Proceedings of the 2nd International Conference on Pervasive and Embedded Computing and Communication Systems (PECCS)*.

Phyphox. (2026). *Phyphox — Physical Phone Experiments*. RWTH Aachen University. Diakses November 2026 dari https://phyphox.org/

Pedregosa, F., dkk. (2011). Scikit-learn: Machine learning in Python. *Journal of Machine Learning Research*, 12, 2825–2830.

Breiman, L., Friedman, J., Olshen, R., & Stone, C. (1984). *Classification and Regression Trees*. Chapman & Hall.

Flask Documentation. (2026). *Flask Web Framework*. Diakses November 2026 dari https://flask.palletsprojects.com/

SQLite Documentation. (2026). *SQLite*. Diakses November 2026 dari https://www.sqlite.org/

---

*Lampiran (notebook Google Colab, kode aplikasi web, dan dataset gabungan) tersedia pada repositori GitHub proyek RoomGuard.*

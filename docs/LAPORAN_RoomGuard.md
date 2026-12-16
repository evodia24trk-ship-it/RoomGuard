# RoomGuard: Sistem Web Klasifikasi Keberadaan Orang dalam Ruangan Menggunakan Decision Tree Berbasis Sensor Ambience Smartphone

**Laporan Ujian Akhir Semester — Workshop Machine Learning for IoT**

**Kelompok 12**

- Evodia Maribet Kristina Manalu (2456301015)
- Hasbi Ray Chabir (2456301021)

**Dosen/PLP:** Warnia Nengsih, S.Kom., M.Kom. dan Dara Framini, S.Tr.T.

Program Studi Teknologi Rekayasa Komputer, Politeknik Caltex Riau, 2026

---

## BAB I PENDAHULUAN

### 1.1 Latar Belakang

Lampu dan pendingin ruangan sering tetap menyala ketika ruangan sudah tidak digunakan. Informasi mengenai keberadaan orang dapat dimanfaatkan untuk mengatur perangkat tersebut sehingga pemborosan energi berkurang (Akkaya dkk., 2015). Aplikasi ini ditujukan bagi penghuni ruangan dan pengelola gedung, misalnya saat ruangan akan ditinggalkan atau saat dilakukan pemeriksaan ruangan yang masih terisi.

Deteksi keberadaan orang umumnya memakai sensor khusus, seperti sensor gerak atau sensor CO₂, yang memerlukan biaya pemasangan dan perawatan. Penelitian menunjukkan bahwa data lingkungan, termasuk cahaya, dapat digunakan untuk memperkirakan status hunian ruangan (Candanedo & Feldheim, 2016). Ponsel pintar memiliki sensor cahaya dan mikrofon sehingga berpotensi menjadi alat ukur yang murah dan mudah tersedia.

Proyek ini menggunakan algoritma Decision Tree karena data masukannya berupa dua nilai numerik, yaitu intensitas cahaya (Lux) dan tingkat kebisingan (dB), dan aturan keputusannya dapat dibaca langsung. Akses melalui web dipilih agar aplikasi dapat digunakan di ponsel maupun laptop tanpa pemasangan. Aplikasi tersebut diberi nama RoomGuard. Sistem mengklasifikasikan ruangan sebagai Terisi (Occupied) atau Kosong (Empty) dan memberikan rekomendasi penghematan energi.

### 1.2 Rumusan Masalah

1. Bagaimana mengembangkan model Decision Tree untuk mengklasifikasikan ruangan Terisi dan Kosong berdasarkan intensitas cahaya dan tingkat kebisingan?
2. Bagaimana mengintegrasikan model tersebut dengan frontend, backend, dan database pada aplikasi web?
3. Bagaimana kinerja model dan fungsi aplikasi berdasarkan hasil evaluasi dan pengujian?

### 1.3 Batasan Masalah

1. Klasifikasi terdiri atas dua kelas, Terisi dan Kosong. Jumlah orang tidak diperkirakan.
2. Fitur masukan hanya Light_Lux (0–600 Lux) dan Sound_dB (25–85 dB).
3. Dataset terdiri atas 400 baris: 300 data publik UCI, 7 data rekaman Record Live, dan 93 data simulasi yang mengikuti protokol Phyphox.
4. Algoritma yang digunakan adalah Decision Tree dan tidak dibandingkan secara eksperimen dengan algoritma lain.
5. Nilai Record Live merupakan perkiraan dari mikrofon dan kamera yang belum dibandingkan dengan alat ukur terkalibrasi.
6. Data tambahan dari pengguna tidak melatih ulang model secara otomatis.
7. Aplikasi dibuat untuk demonstrasi dan pengujian, bukan untuk penggunaan produksi.

### 1.4 Tujuan

1. Mengembangkan model Decision Tree untuk mengklasifikasikan status keberadaan orang di dalam ruangan.
2. Mengintegrasikan model ke aplikasi web RoomGuard yang menyediakan prediksi, rekomendasi, riwayat, penambahan data, dan perekaman langsung.
3. Mengukur kinerja model serta menguji fungsi dan integrasi aplikasi.

### 1.5 Manfaat

1. Bagi pengguna, membantu mengenali status ruangan dan mengingatkan untuk mematikan perangkat yang tidak digunakan.
2. Bagi mahasiswa dan pengembang, menjadi contoh alur machine learning dari penyiapan data sampai penerapan pada web.
3. Bagi penelitian lanjutan, menjadi dasar pengembangan dengan data nyata yang lebih beragam dan sensor tambahan.

## BAB II TINJAUAN PUSTAKA

### 2.1 Penelitian Terdahulu

Tabel 2.1 membandingkan penelitian yang berkaitan dengan deteksi hunian ruangan. Dataset dan cara pengujiannya berbeda sehingga hasilnya tidak dapat dibandingkan secara langsung.

*Tabel 2.1 Perbandingan penelitian terdahulu*

| Sumber | Dataset | Jumlah kelas | Metode | Metrik | Hasil | Keterbatasan |
|---|---|---|---|---|---|---|
| Candanedo & Feldheim (2016) | Suhu, kelembapan, cahaya, CO₂ ruang kantor | 2 | LDA, CART, Random Forest, GBM | Akurasi | 95–99% | Satu ruang kantor |
| Singh dkk. (2018) | Sensor suhu, cahaya, suara, CO₂, dan PIR | 4 (0–3 orang) | LDA, QDA, SVM, Random Forest | Akurasi, F1 | Hingga 98,4%; F1 0,953 | Memerlukan banyak sensor |
| Nguyen & Aiello (2012) | Sensor sederhana di ruang kantor | Aktivitas dan kehadiran | Pengenalan berbasis sensor | Akurasi | 94,81% | Perlu pemasangan sensor |
| Skromule dkk. (2026) | Fitur audio dan CO₂ | 2 | Peningkatan deteksi berbasis CO₂ dengan fitur audio | Ambang suara | −67, −60, −50 dBFS | Satuan dBFS; memerlukan sensor CO₂ |

Penelitian tersebut menunjukkan bahwa sinyal lingkungan dapat digunakan untuk mengenali hunian, tetapi umumnya memerlukan beberapa sensor yang dipasang khusus. Proyek ini mencoba pendekatan yang lebih sederhana dengan dua sinyal yang dapat diperoleh dari ponsel. Decision Tree dipilih karena ringan dan mudah dijelaskan.

### 2.2 Decision Tree dan Klasifikasi Biner

Klasifikasi biner memetakan data ke salah satu dari dua kelas. Decision Tree membagi data secara bertahap berdasarkan nilai fitur. Setiap simpul (node) memuat satu pertanyaan, misalnya apakah Sound_dB kurang dari atau sama dengan 42,10, sedangkan simpul daun (leaf) memuat kelas hasil (Breiman dkk., 1984).

Kualitas pemisahan diukur dengan gini impurity atau entropy. Parameter max_depth membatasi kedalaman pohon dan min_samples_leaf menentukan jumlah sampel minimum pada setiap daun. Keduanya digunakan untuk mengendalikan overfitting (Pedregosa dkk., 2011). Arsitektur CNN dan transfer learning tidak digunakan karena masukan proyek berupa data numerik, bukan citra.

### 2.3 Prapemrosesan Data Sensor

Prapemrosesan mengubah data mentah menjadi fitur yang seragam. Tahapannya meliputi pemeriksaan nilai kosong dan rentang nilai, peringkasan beberapa sensor menjadi satu nilai, serta penyamaan format dan label. Decision Tree tidak memerlukan normalisasi karena pemisahan dilakukan berdasarkan urutan dan ambang nilai. Augmentasi citra tidak relevan untuk data ini.

### 2.4 Frontend, Backend, dan API

Frontend adalah antarmuka tempat pengguna memasukkan data dan melihat hasil. Backend memvalidasi masukan, menjalankan klasifikasi, dan mengelola database. API mengatur pertukaran data antara keduanya, umumnya dalam format JSON. RoomGuard menggunakan HTML, CSS, dan JavaScript pada frontend, Flask atau PHP pada backend, serta SQLite sebagai database.

### 2.5 Evaluasi Model dan Aplikasi

Akurasi adalah proporsi prediksi yang benar. Precision adalah proporsi prediksi suatu kelas yang benar, sedangkan recall adalah proporsi data suatu kelas yang berhasil dikenali. F1-score merupakan rata-rata harmonis precision dan recall, dan macro-F1 adalah rata-rata F1-score semua kelas. Confusion matrix memperlihatkan jumlah prediksi benar dan salah pada tiap kelas.

Pengujian fungsional memeriksa apakah setiap fitur bekerja sesuai kebutuhan. Pengujian integrasi memeriksa aliran data dari frontend ke backend, database, dan kembali ke antarmuka.

## BAB III METODOLOGI DAN PERANCANGAN SISTEM

### 3.1 Tahapan Proyek

Alur pengerjaan proyek ditunjukkan pada Gambar 3.1.

*Gambar 3.1 Project workflow*

### 3.2 Sumber dan Cara Mendapatkan Data

*Tabel 3.1 Sumber dataset*

| Sumber | Terisi | Kosong | Jumlah | Keterangan |
|---|---|---|---|---|
| UCI Room Occupancy Estimation | 150 | 150 | 300 | Data sensor nyata |
| Record Live RoomGuard | 50 | 50 | 100 | Rekaman melalui web, 8 Desember 2026 |
| Simulasi protokol Phyphox | 44 | 49 | 93 | Dibangkitkan dengan skrip |
| Total | 200 | 200 | 400 | Dataset yg di lampirkan |

Data publik. Data berasal dari Room Occupancy Estimation Dataset (UCI ID 864), diakses 24 November 2026 melalui https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation, dengan lisensi CC BY 4.0. Berkas mentah berisi 10.129 baris (8.228 Kosong dan 1.901 Terisi). Sebanyak 300 baris diambil secara berstrata dan seimbang.

Data Record Live. 100 baris direkam melalui fitur Record Live. Setiap baris menyimpan waktu, nilai cahaya, nilai suara, dan label. Label Terisi berarti minimal ada satu orang di ruangan, sedangkan Kosong berarti tidak ada orang. Label awal pada Record Live berasal dari prediksi model sehingga perlu dicocokkan dengan hasil pengamatan.

Data simulasi. Sebanyak 93 baris bukan hasil pengukuran ponsel. Data ini dibangkitkan dengan skrip Python menggunakan distribusi normal dan seed 42, mengikuti rancangan protokol Phyphox (interval 30 detik). Label ditentukan oleh skenario di dalam skrip, termasuk kasus ruangan kosong yang terang serta ruangan terisi yang gelap atau hening. Asal setiap baris dicatat pada kolom Source. Data publik dan skrip pembentuk dataset tersedia di https://github.com/evodia24trk-ship-it/RoomGuard.

*Tabel 3.2 Contoh data*

| Light_Lux | Sound_dB | Label | Sumber |
|---|---|---|---|
| 120 | 53,1 | Terisi | Public (UCI 864) |
| 0 | 36,9 | Kosong | Public (UCI 864) |
| 595 | 46,5 | Terisi | Private (Record Live) |
| 596 | 25,0 | Kosong | Private (Record Live) |
| 364 | 48,7 | Terisi | Private (simulasi protokol Phyphox) |

### 3.3 Pemeriksaan dan Pembagian Data

Pemeriksaan menunjukkan tidak ada nilai kosong pada dataset gabungan dan seluruh nilai berada dalam rentang yang ditetapkan. Terdapat 97 baris dengan kombinasi cahaya, suara, dan label yang sama dengan baris lain. Baris tersebut dipertahankan karena dianggap sebagai pengamatan berbeda. Konsekuensinya, nilai yang sama dapat muncul pada data latih dan data uji sehingga hasil evaluasi mungkin lebih optimistis. Data suara tidak berbentuk berkas sehingga pemeriksaan berkas media rusak tidak diterapkan pada dataset latih.

Dataset dibagi secara berstrata dengan random_state 42 seperti pada Tabel 3.3.

*Tabel 3.3 Pembagian dataset*

| Bagian | Terisi | Kosong | Jumlah |
|---|---|---|---|
| Data latih (70%) | 140 | 140 | 280 |
| Data validasi (15%) | 30 | 30 | 60 |
| Data uji (15%) | 30 | 30 | 60 |
| Total | 200 | 200 | 400 |

### 3.4 Prapemrosesan Data

1. Light_Lux pada data UCI diambil dari nilai maksimum empat sensor cahaya.
2. Sound_dB pada data UCI dihitung dengan rumus 20 × log10(nilai maksimum empat sensor suara) + 60, lalu dibatasi 25–85. Nilai ini merupakan skala pendekatan, bukan hasil kalibrasi tingkat tekanan suara.
3. Label data UCI ditetapkan Terisi jika Room_Occupancy_Count lebih dari nol.
4. Seluruh sumber disatukan dengan kolom Light_Lux, Sound_dB, Occupancy, Source, dan Session.

Normalisasi dan augmentasi tidak dilakukan. Batas masukan aplikasi adalah 0–600 Lux dan 25–85 dB. Pada dataset, cahaya berada pada rentang 0–596 Lux dan suara 25,0–74,4 dB.

### 3.5 Arsitektur dan Pelatihan Decision Tree

Model menggunakan DecisionTreeClassifier dari scikit-learn dengan dua fitur masukan dan dua kelas keluaran. Parameter dicari dengan GridSearchCV dan validasi silang 5-fold pada data latih, mencakup criterion (gini, entropy), max_depth (3–8 dan tanpa batas), serta min_samples_leaf (5, 10, 20).

Kombinasi terpilih adalah criterion gini, max_depth 3, dan min_samples_leaf 10, dengan akurasi validasi silang 96,79%. Pemilihan model didasarkan pada validasi silang tersebut. Data validasi 15% digunakan sebagai pemeriksaan tambahan sebelum pengujian. Kedalaman yang lebih besar (4, 5, dan 8) menghasilkan akurasi latih, validasi, dan uji yang sama sehingga kedalaman 3 sudah memadai. Parameter optimizer, loss, learning rate, batch size, dan epoch tidak berlaku pada Decision Tree.

*Gambar 3.2 Decision Tree model summary*

### 3.6 Perancangan Frontend, Backend, dan API

RoomGuard tersedia dalam tiga versi: aplikasi lokal Flask dan SQLite, demo statis di GitHub Pages, serta versi hosting dengan PHP dan SQLite di https://roomguard.great-site.net. Seluruh tampilan menggunakan bahasa Inggris. Arsitekturnya ditunjukkan pada Gambar 3.3.

*Gambar 3.3 System architecture*

Alur prediksi dimulai saat pengguna memasukkan nilai cahaya dan suara atau merekamnya. Masukan divalidasi, diklasifikasikan, lalu ditampilkan bersama alasan dan rekomendasi. Pada versi Flask, klasifikasi dilakukan di backend dan hasilnya disimpan ke SQLite. Pada demo dan versi hosting, klasifikasi dijalankan di browser, sedangkan backend PHP menyimpan rekaman dan media. Jika ruangan Kosong, sistem menyarankan mematikan lampu dan pendingin ruangan. Jika Terisi, perangkat disarankan tetap digunakan sesuai kebutuhan.

Menu demo dan versi hosting terdiri atas Overview, Predict, Dataset & Curves, Model, Record Live, dan My Data. Versi Flask memiliki halaman Dashboard, Predict, History, Dataset, Model, dan About. Rancangan halaman Predict ditunjukkan pada Gambar 3.4.

*Gambar 3.4 Wireframe of the Predict page*

*Tabel 3.4 Endpoint aplikasi*

| Endpoint | Metode | Fungsi |
|---|---|---|
| / (Flask) | GET | Dashboard |
| /predict | GET, POST | Form dan proses prediksi |
| /api/predict | POST | Prediksi dalam format JSON |
| /history | GET | Riwayat prediksi |
| /history/<id>/edit | POST | Mengubah riwayat |
| /history/<id>/delete | POST | Menghapus riwayat |
| /dataset, /model, /about | GET | Informasi dataset, model, dan proyek |
| api.php?action=list_private | GET | Mengambil data rekaman |
| api.php?action=record | POST | Menyimpan satu rekaman |
| api.php?action=upload_media | POST | Mengunggah video atau foto (maks. 10 MB) |
| api.php?action=list_media | GET | Mengambil daftar media |

Pada Record Live, suara diperkirakan dari RMS sinyal mikrofon dengan rumus 20 × log10(RMS) + 85. Jika sensor cahaya tidak tersedia, nilai Lux diperkirakan dari kecerahan bingkai kamera (luminance × 2,4). Data lokal disimpan di browser. Pada versi hosting, nilai rata-rata, label, video, dan foto juga dikirim ke server. Label yang tersimpan berasal dari prediksi model, bukan observasi, sehingga harus diperiksa sebelum dipakai untuk pelatihan ulang.

### 3.7 Rencana Pengujian dan Kriteria Kelulusan

Kriteria model adalah akurasi uji minimal 90%, precision dan recall tiap kelas minimal 85%, serta selisih akurasi data publik dan privat maksimal 10 poin persentase. Skenario pengujian aplikasi ditunjukkan pada Tabel 3.5.

*Tabel 3.5 Skenario pengujian*

| Skenario | Langkah uji | Hasil yang diharapkan |
|---|---|---|
| Masukan valid | Isi 180 Lux dan 58 dB, tekan Classify | Tampil Occupied, alasan, dan rekomendasi |
| Masukan kosong | Proses tanpa mengisi nilai atau unggah CSV kosong | Pesan galat; tidak ada data tersimpan |
| Di luar rentang | Isi 700 Lux | Masukan ditolak dengan pesan galat |
| Berkas rusak | Unggah CSV tidak lengkap atau berkas teks sebagai video | Baris rusak dilewati; berkas salah ditolak (HTTP 400) |
| Ukuran berlebih | Unggah media lebih dari 10 MB | Ditolak (HTTP 400) |
| Kelola data | Tambah, hapus, muat ulang, dan unduh CSV | Tabel, penghitung, dan berkas unduhan sesuai |
| Riwayat (Flask) | Ubah dan hapus satu entri | Perubahan tersimpan di database |
| Record Live | Rekam 5 detik dan jalankan Auto record | Data tersimpan sesuai jeda dan dapat dihentikan |
| Sinkronisasi | Kirim rekaman, buka di browser lain | Rekaman dan media tampil |
| Navigasi | Buka seluruh menu dan tombol All sections | Seluruh tampilan terbuka tanpa galat |

## BAB IV HASIL DAN PEMBAHASAN

### 4.1 Hasil Pelatihan

*Tabel 4.1 Kinerja model*

| Bagian data | Akurasi | Precision | Recall | F1-score |
|---|---|---|---|---|
| Latih (n = 280) | 97,14% | 98,53% | 95,71% | 97,10% |
| Validasi (n = 60) | 93,33% | 100% | 86,67% | 92,86% |
| Uji (n = 60) | 96,67% | 96,67% | 96,67% | 96,67% |

Akurasi latih dan uji hanya berselisih 0,47 poin persentase, sehingga tidak tampak indikasi overfitting yang kuat. Akurasi validasi lebih rendah karena empat data Terisi dengan suara rendah diprediksi Kosong. Ukuran data validasi dan uji yang kecil membuat satu kesalahan mengubah akurasi sebesar 1,67 poin.

*Gambar 4.1 Visualisasi Decision Tree hasil pelatihan*

Nilai feature importance Sound_dB sebesar 0,9618 dan Light_Lux 0,0382. Secara efektif model memakai satu ambang: suara di atas 42,10 dB diprediksi Terisi, sedangkan 42,10 dB atau kurang diprediksi Kosong. Pemisahan berdasarkan cahaya menurunkan impurity, tetapi cabang-cabangnya tetap menghasilkan kelas yang sama.

### 4.2 Confusion Matrix dan Analisis Kesalahan

*Tabel 4.2 Metrik per kelas pada data uji*

| Kelas | Precision | Recall | F1-score | Jumlah |
|---|---|---|---|---|
| Kosong | 96,67% | 96,67% | 96,67% | 30 |
| Terisi | 96,67% | 96,67% | 96,67% | 30 |
| Macro average | 96,67% | 96,67% | 96,67% | 60 |

*Gambar 4.2 Confusion matrix data uji*

Sebanyak 58 dari 60 data uji diprediksi benar. Satu data Kosong diprediksi Terisi karena nilai suaranya (42,3 dB) sedikit di atas ambang. Satu data Terisi diprediksi Kosong karena suasananya hening (36,4 dB). Keduanya merupakan data simulasi.

*Tabel 4.3 Akurasi data uji per sumber*

| Sumber | Benar / jumlah | Akurasi |
|---|---|---|
| UCI | 40/40 | 100% |
| Simulasi protokol Phyphox | 16/18 | 88,89% |
| Record Live | 2/2 | 100% |
| Gabungan privat | 18/20 | 90,00% |

Selisih akurasi publik dan privat adalah 10 poin, tepat pada batas kriteria. Angka data privat belum menggambarkan kinerja di ruangan nyata karena 18 dari 20 data uji privat adalah simulasi. Dua data Record Live yang masuk data uji terlalu sedikit untuk dijadikan dasar kesimpulan.

### 4.3 Hasil di Google Colab

*Gambar 4.3 Keluaran evaluasi pada Google Colab*

Keluaran sel evaluasi menampilkan akurasi latih 0,9714, validasi 0,9333, dan uji 0,9667, dengan confusion matrix [[29, 1], [1, 29]]. Hasil tersebut sesuai dengan Tabel 4.1.

### 4.4 Hasil Pengujian Antarmuka

*Gambar 4.4 Halaman Overview*

Halaman Overview merangkum status ruangan, nilai cahaya dan suara, distribusi suara, serta prediksi terbaru. Menu di sisi kiri memudahkan perpindahan antarbagian.

*Gambar 4.5 Halaman Predict*

Masukan 180 Lux dan 58 dB menghasilkan Room Occupied. Alasan dan rekomendasi ditampilkan di bawah form, sedangkan Experiment history menyimpan percobaan.

*Gambar 4.6 Halaman Dataset & Curves*

Halaman ini menampilkan asal data, histogram cahaya, histogram suara, dan diagram sebar. Ruangan terisi cenderung memiliki suara lebih tinggi, tetapi kedua kelas masih tumpang tindih.

*Gambar 4.7 Halaman Model*

Halaman Model menampilkan akurasi, precision, recall, F1-score, confusion matrix, dan feature importance yang sama dengan hasil pelatihan.

*Gambar 4.8 Halaman Record Live*

Saat mikrofon dan kamera aktif, halaman menampilkan perkiraan nilai suara dan cahaya serta pratinjau kamera. Tombol Stop digunakan untuk mematikan perangkat.

### 4.5 Hasil Pengujian Backend dan Fungsional

*Gambar 4.9 Halaman My Data dengan data dari server*

Halaman My Data menyediakan form tambah data, unggah CSV, dan tabel Private dataset. Baris bertanda server diambil dari database melalui endpoint list_private sehingga dapat dilihat di perangkat lain.

Backend Flask diuji dengan menjalankan aplikasi secara lokal. Gambar 4.10 sampai 4.12 menunjukkan penyimpanan riwayat, validasi masukan, dan respons API.

*Gambar 4.10 Riwayat prediksi pada backend Flask*

Dua prediksi tersimpan di SQLite beserta waktu, nilai masukan, hasil, dan tingkat keyakinan. Setiap entri dapat diperbarui atau dihapus. Tingkat keyakinan 100% menunjukkan proporsi kelas pada daun pohon, bukan jaminan bahwa prediksi selalu benar.

*Gambar 4.11 Validasi masukan di luar rentang*

Nilai cahaya 700 Lux ditolak dan pesan galat ditampilkan, sehingga data yang tidak valid tidak diproses.

*Gambar 4.12 Respons endpoint /api/predict*

Masukan valid menghasilkan HTTP 200 berisi kelas prediksi, probabilitas, dan rekomendasi. Nilai di luar rentang dan permintaan kosong menghasilkan HTTP 400 dengan pesan yang menjelaskan penyebabnya.

Pengujian ujung ke ujung pada demo mencakup 31 pemeriksaan yang seluruhnya lolos. Pengujian Record Live memakai perangkat media tiruan pada browser Chromium, sehingga yang dibuktikan adalah alur aplikasinya, bukan ketepatan pengukuran.

*Tabel 4.4 Hasil pengujian*

| Fitur | Hasil | Status |
|---|---|---|
| Prediksi | 180 Lux dan 58 dB menghasilkan Occupied | Lolos |
| Tambah data dan CSV | Data valid tersimpan; baris di luar rentang dilewati; unduhan sesuai tabel | Lolos |
| Hapus dan muat ulang | Data tersisa tetap tersimpan | Lolos |
| Masukan 700 Lux | Ditolak dengan pesan galat | Lolos |
| Record Live dan Auto record | Data, video, dan foto tersimpan; proses berhenti saat Stop | Lolos |
| Validasi API | Berkas lebih dari 10 MB, jenis berkas salah, Lux 999, dan label tidak dikenal ditolak (HTTP 400) | Lolos |
| Sinkronisasi | Data dan media tampil pada profil browser baru | Lolos |
| Aplikasi Flask | Halaman terbuka; prediksi tersimpan; riwayat dapat diubah dan dihapus | Lolos |

### 4.6 Pembahasan dan Keterbatasan

Model memenuhi kriteria pada data uji gabungan. Suara menjadi penentu keputusan, sedangkan cahaya tidak mengubah kelas hasil. Akibatnya, ruangan kosong yang bising dapat dianggap Terisi dan ruangan terisi yang hening dapat dianggap Kosong. Keterbatasan proyek adalah sebagai berikut.

1. Sebagian besar data privat (93 dari 100) merupakan simulasi.
2. Nilai dB dan Lux dari Record Live belum dikalibrasi, dan skalanya dapat berbeda dari data latih.
3. Model hanya memakai dua fitur dan belum diuji pada berbagai ruangan serta jenis ponsel.
4. API versi hosting bersifat terbuka tanpa autentikasi, sehingga belum layak menyimpan rekaman yang bersifat pribadi.
5. Layanan hosting gratis tidak menyediakan cadangan otomatis.

## BAB V PENUTUP

### 5.1 Kesimpulan

1. Model Decision Tree berhasil dikembangkan dengan criterion gini, max_depth 3, dan min_samples_leaf 10. Akurasi validasi silang sebesar 96,79%, sedangkan akurasi, precision, recall, dan F1-score pada 60 data uji sebesar 96,67%.
2. Model berhasil diintegrasikan ke aplikasi RoomGuard dalam versi Flask, demo GitHub Pages, dan versi hosting PHP dengan fitur prediksi, rekomendasi, pengelolaan data, dan Record Live.
3. Skenario fungsional yang dijalankan berhasil. Namun, kinerja pada ruangan nyata belum dapat disimpulkan karena data privat sebagian besar berupa simulasi.

### 5.2 Saran

1. Mengganti data simulasi dengan rekaman nyata berlabel observasi dari beberapa ruangan, waktu, dan ponsel, lalu melatih serta mengevaluasi ulang model.
2. Mengalibrasi nilai Record Live terhadap alat ukur atau aplikasi Phyphox.
3. Membandingkan Decision Tree dengan model lain, seperti Random Forest.
4. Menambahkan autentikasi pada API dan persetujuan pengguna sebelum media diunggah.

## DAFTAR PUSTAKA

Akkaya, K., Guvenc, I., Aygun, R., Pala, N., & Kadri, A. (2015). IoT-based occupancy monitoring techniques for energy-efficient smart buildings. 2015 IEEE Wireless Communications and Networking Conference Workshops (WCNCW), 58–63.

Breiman, L., Friedman, J., Olshen, R., & Stone, C. (1984). Classification and regression trees. Wadsworth.

Candanedo, L. M., & Feldheim, V. (2016). Accurate occupancy detection of an office room from light, temperature, humidity and CO₂ measurements using statistical learning models. Energy and Buildings, 112, 28–39.

Nguyen, T. A., & Aiello, M. (2012). Beyond indoor presence monitoring with simple sensors. Proceedings of the 2nd International Conference on Pervasive and Embedded Computing and Communication Systems.

Pedregosa, F., dkk. (2011). Scikit-learn: Machine learning in Python. Journal of Machine Learning Research, 12, 2825–2830.

Singh, A. P., & Chaudhari, S. (2018). Room occupancy estimation [Dataset]. UCI Machine Learning Repository. https://doi.org/10.24432/C5P605

Singh, A. P., Jain, V., Chaudhari, S., Kraemer, F. A., Werner, S., & Garg, V. (2018). Machine learning-based occupancy estimation using multivariate sensor nodes. 2018 IEEE Globecom Workshops.

Skromule, M., Kozlovskis, R., Tiscenko, D., & Judvaitis, J. (2026). Investigation of audio feature application for CO₂ sensor-based occupancy detection enhancement. Buildings, 16(3), 545. https://www.mdpi.com/2075-5309/16/3/545

## LAMPIRAN

### Lampiran A Pohon Keputusan dan Sebaran Data

*Gambar L.1 Struktur Decision Tree (max_depth 3)*

*Gambar L.2 Sebaran data berdasarkan cahaya dan suara*

### Lampiran B Data Rekaman Record Live pada Dataset

*Tabel L.1 Tujuh rekaman asli tanggal 8 Desember 2026*

| Waktu | Light_Lux | Sound_dB | Label |
|---|---|---|---|
| 12:21:45 | 595 | 46,5 | Terisi |
| 12:31:02 | 594 | 48,9 | Terisi |
| 12:32:06 | 596 | 25,0 | Kosong |
| 12:41:29 | 230 | 45,9 | Terisi |
| 12:41:35 | 285 | 45,1 | Terisi |
| 12:42:49 | 139 | 45,0 | Terisi |
| 12:42:54 | 156 | 46,8 | Terisi |

### Lampiran C Tautan Proyek

Kode program, dataset, dan notebook Google Colab: https://github.com/evodia24trk-ship-it/RoomGuard

Aplikasi web versi hosting: https://roomguard.great-site.net

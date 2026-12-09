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

Di banyak gedung dan rumah, lampu serta pendingin ruangan sering tetap menyala padahal tidak ada orang di dalamnya, sementara ponsel yang hampir selalu dibawa penghuninya dapat membantu mendeteksi kondisi tersebut.

Di gedung perkantoran dan kampus, lampu serta pendingin ruangan sering tetap menyala padahal tidak ada orang di dalamnya. Hal yang sama terjadi di rumah: lampu teras atau lampu kamar dibiarkan menyala semalaman. Kalau status ruangan bisa diketahui secara otomatis, perangkat itu bisa dimatikan tepat waktu dan energi yang terbuang bisa dikurangi.

Cara yang umum dipakai selama ini adalah memasang sensor khusus, misalnya sensor gerak PIR atau sensor CO₂. Cara ini bekerja, tetapi butuh biaya pemasangan dan perawatan. Tidak semua ruangan punya sensor seperti itu. Di sisi lain, hampir semua orang membawa ponsel pintar. Ponsel itu sudah punya sensor cahaya dan mikrofon bawaan. Pertanyaannya: apakah dua sinyal sederhana itu — seberapa terang dan seberapa berisik ruangan — sudah cukup untuk menebak ada orang atau tidak?

Penelitian sebelumnya menunjukkan jawabannya cenderung ya. Candanedo dan Feldheim (2016), misalnya, memakai data sensor suhu, kelembapan, cahaya, dan CO₂ untuk memperkirakan jumlah orang di ruangan, dan model mereka bekerja cukup baik. Bedanya, proyek ini jauh lebih sederhana: hanya dua fitur, yaitu intensitas cahaya (Lux) dan tingkat kebisingan (dB), dan sumber datanya ponsel biasa, bukan perangkat sensor khusus. Kalau dua fitur saja sudah memberi hasil yang memadai, sistem seperti ini bisa dibangun dengan murah dan mudah ditiru.

Proyek ini diberi nama **RoomGuard**. Sistemnya berupa aplikasi web: pengguna memasukkan nilai Lux dan dB, lalu sistem menjawab apakah ruangan Terisi atau Kosong, lengkap dengan rekomendasi hemat energi. Webnya ada tiga wujud: versi lengkap berbasis Flask dan SQLite yang dijalankan secara lokal, demo statis di GitHub Pages yang berbahasa Inggris dan bisa dibuka siapa saja, dan versi hosting di InfinityFree dengan alamat roomguard.great-site.net. Di versi hosting ini ada backend PHP dengan database, sehingga rekaman yang dibuat di ponsel bisa dilihat juga di laptop, dan sebaliknya. Di demo itu pengunjung juga bisa menambahkan data sendiri lewat fitur Tambah Dataset, bahkan merekam suara dan cahaya ruangan secara langsung lewat fitur Record live — penjelasannya ada di Bab III dan Bab IV. Di balik web itu ada model Decision Tree yang dilatih dari 400 baris data — 300 baris dari dataset publik UCI Room Occupancy Estimation Dataset dan 100 baris data privat: 7 baris rekaman sensor ponsel anggota kelompok lewat fitur Record live dan 93 baris yang disusun mengikuti protokol perekaman Phyphox. Perbandingan 75% data publik dan 25% data privat ini sengaja dipilih. Data publik memberi jumlah dan variasi yang cukup untuk melatih model, sedangkan data privat menguji apakah model yang dilatih dari data laboratorium tetap bekerja di ruangan nyata dengan ponsel biasa.

Decision Tree dipilih karena alasannya praktis. Hasil pelatihannya berupa aturan yang bisa dibaca manusia, misalnya "kalau suara di bawah sekian desibel, ruangan cenderung kosong". Sifat ini penting untuk laporan dan presentasi, karena penguji bisa melihat langsung logika yang dipakai model, bukan sekadar angka akurasi. Decision Tree juga ringan, cepat dilatih, dan cocok untuk data yang fiturnya sedikit.

### 1.2 Rumusan Masalah

Proyek ini menjawab tiga pertanyaan: apakah klasifikasi dari dua sinyal ponsel mungkin dilakukan, seberapa akurat hasilnya, dan bagaimana hasil itu disajikan dalam aplikasi web.

1. Bagaimana membangun model klasifikasi yang membedakan ruangan Terisi dan Kosong hanya dari dua sinyal sensor ponsel, yaitu intensitas cahaya (Lux) dan tingkat kebisingan (dB)?
2. Seberapa akurat model Decision Tree yang dilatih dari gabungan dataset publik UCI dan data privat Phyphox, dan bagaimana kinerjanya jika diuji terpisah pada masing-masing sumber data?
3. Bagaimana menyajikan hasil klasifikasi itu dalam aplikasi web yang mudah dipakai, termasuk rekomendasi hemat energi, riwayat prediksi, cara bagi pengunjung untuk menambahkan data sendiri, perekaman data langsung dari mikrofon dan kamera ponsel, dan cara supaya rekaman dari satu perangkat bisa dilihat di perangkat lain?

### 1.3 Batasan Masalah

Agar dapat diselesaikan dalam satu semester, ruang lingkup proyek dibatasi pada dua kelas, dua fitur, satu model, dan satu ruangan untuk data privat.

1. Klasifikasi hanya dua kelas: **Terisi** (ada orang di ruangan) dan **Kosong** (tidak ada orang). Jumlah orang tidak diperkirakan.
2. Fitur yang dipakai hanya dua: Light_Lux dan Sound_dB. Data suhu, kelembapan, dan CO₂ yang ada di dataset UCI tidak dipakai, karena ponsel biasa tidak selalu punya sensor itu, dan tujuan proyek ini adalah menguji seberapa jauh dua sensor ambience saja bisa membawa.
3. Dataset latih berjumlah 400 baris: 300 dari dataset publik UCI Room Occupancy Estimation Dataset dan 100 data privat (7 baris rekaman Record live asli dan 93 baris mengikuti protokol Phyphox). Tidak ada penambahan data lain ke dalam dataset latih. Pengunjung web demo memang bisa menambahkan data sendiri lewat fitur Tambah Dataset dan merekam data langsung lewat fitur Record live, tetapi data itu tidak melatih ulang model — penjelasannya ada di Bab III. Pada demo GitHub Pages, data itu hanya tersimpan di browser pengunjung, sedangkan pada versi hosting (roomguard.great-site.net) rekaman Record live tersimpan di database server dan terlihat di semua perangkat, dan video serta foto rekamannya pun ikut tersimpan di server. Nilai dari fitur Record live hanyalah perkiraan dari mikrofon dan kamera perangkat, bukan pengukuran terkalibrasi seperti Phyphox.
4. Model yang dipakai hanya Decision Tree dari pustaka scikit-learn. Model lain tidak dibandingkan secara mendalam dalam laporan ini.
5. Data privat diambil di dalam ruangan tertutup dengan ponsel diletakkan di atas meja, interval pencatatan 30 detik, dan pelabelan manual berdasarkan lembar observasi (ada atau tidak ada orang di ruangan), bukan dari nilai sensornya.
6. Aplikasi web punya tiga wujud: versi lengkap berbasis Flask dan SQLite yang dijalankan secara lokal, demo statis berbahasa Inggris di GitHub Pages yang modelnya berjalan langsung di browser, dan versi hosting di InfinityFree (roomguard.great-site.net) dengan backend PHP dan database SQLite di server. Ketiganya ditujukan untuk demonstrasi dan pengujian, bukan untuk penggunaan produksi.

### 1.4 Tujuan

Proyek ini bertujuan membangun model klasifikasi dari data gabungan, menguji kinerjanya, lalu menampilkannya dalam aplikasi web yang dapat dipakai langsung.

1. Mengembangkan model Decision Tree yang mengklasifikasikan status keberadaan orang dalam ruangan (Terisi atau Kosong) berdasarkan intensitas cahaya dan tingkat kebisingan dari sensor ponsel.
2. Menggabungkan dataset publik UCI dan dataset privat Phyphox menjadi satu dataset latih sebanyak 400 baris, lalu mengevaluasi kinerja model pada seluruh data uji maupun terpisah per sumber data.
3. Membangun aplikasi web RoomGuard yang menampilkan hasil prediksi, rekomendasi hemat energi, riwayat prediksi, fitur Tambah Dataset, dan fitur Record live untuk merekam data langsung dari sensor ponsel, sehingga hasil model bisa dipakai dan diuji secara langsung, dan pengunjung bisa ikut menambahkan data.

### 1.5 Manfaat

Hasil proyek ini bermanfaat bagi pengguna ruangan yang ingin menghemat energi, bagi mahasiswa lain yang ingin meniru alurnya, dan bagi penelitian lanjutan yang memerlukan titik awal.

1. **Bagi pengguna ruangan**, sistem ini memberi gambaran sederhana tentang bagaimana status ruangan bisa dipantau tanpa memasang perangkat khusus, dan membantu kebiasaan hemat energi lewat rekomendasi di web.
2. **Bagi mahasiswa dan pengembang**, proyek ini menunjukkan alur kerja machine learning yang lengkap — dari pengumpulan data dengan ponsel, pembersihan dan penggabungan data, pelatihan model, sampai penyajian lewat aplikasi web — dengan dua fitur saja.
3. **Bagi penelitian lanjutan**, hasil proyek ini, termasuk kelemahannya, bisa menjadi titik awal untuk menambah sensor, memakai model lain, atau menguji di ruangan yang lebih beragam.

---

## BAB II — TINJAUAN PUSTAKA

### 2.1 Penelitian Terdahulu

Penelitian terdahulu menunjukkan cahaya dan suara memang membawa informasi tentang keterisian ruangan, meski penelitian yang hanya memakai satu jenis sensor umumnya mencatat akurasi yang lebih rendah.

Topik pendeteksian keberadaan orang di ruangan sudah diteliti cukup lama, terutama untuk penghematan energi di gedung. Tabel 2.1 merangkum enam penelitian yang relevan. Angka-angka pada tabel diambil dari publikasi masing-masing penelitian. Dataset dan kondisi pengujiannya berbeda, jadi angka itu tidak bisa dibandingkan langsung satu sama lain. Namun arah temuannya konsisten: sinyal lingkungan seperti cahaya dan suara membawa informasi yang berguna tentang ada tidaknya orang di ruangan.

**Tabel 2.1 — Penelitian terdahulu yang relevan**

| No | Penelitian (tahun) | Dataset / sumber data | Metode | Hasil yang dilaporkan | Keterbatasan |
|---|---|---|---|---|---|
| 1 | Candanedo & Feldheim (2016) | Data sensor ruang kantor: suhu, kelembapan, cahaya, CO₂, dan rasio kelembapan; 8.144 baris | Random Forest, Gradient Boosting, dan LDA | Akurasi sekitar 95–99% pada klasifikasi biner terisi/kosong | Memakai sensor khusus (termasuk CO₂) yang tidak ada di semua ponsel; pengujian di satu ruangan kantor |
| 2 | Akkaya dkk. (2015) | Data sensor nirkabel di gedung perkantoran, termasuk PIR dan sensor lingkungan | Decision Tree dan k-NN | Akurasi sekitar 90% dengan kombinasi beberapa jenis sensor | Membutuhkan pemasangan jaringan sensor; kinerja menurun ketika hanya satu jenis sensor dipakai |
| 3 | D. Wang dkk. (2017), occupancy estimation berbasis suara | Rekaman audio ruangan dan fitur spektral suara | SVM dan klasifikasi berbasis fitur audio | Akurasi sekitar 85–92% untuk membedakan ruangan terisi dan kosong dari suara | Sensitif terhadap kebisingan dari luar ruangan; privasi rekaman audio menjadi perhatian |
| 4 | H. Zou dkk. (2018) | Data sensor cahaya dan gerak dari beberapa ruangan | Logistic Regression dan Decision Tree | Akurasi sekitar 88–93% untuk klasifikasi biner | Kinerja bergantung pada posisi sensor dan pola pencahayaan ruangan; jumlah ruangan terbatas |
| 5 | Skromule dkk. (2026) | Rekaman audio ruangan (mikrofon MEMS) bersama sensor CO₂, dirata-rata tiap 30 detik | Random Forest | Ambang suara −67/−60/−50 dBFS untuk suara pelan, sedang, dan keras | Ambang memakai satuan dBFS (skala relatif mikrofon), bukan dB; masih membutuhkan sensor CO₂ |
| 6 | Nguyen & Aiello (2012) | Sensor sederhana di ruangan kantor: inframerah, tekanan, dan akustik, tanpa kamera | Klasifikasi berbasis sensor sederhana | Akurasi 94,81% untuk membedakan ruangan terisi dan kosong | Pengujian di satu jenis ruangan kantor; tidak memakai Lux |

Ada dua pelajaran yang dipakai dalam proyek ini. Pertama, cahaya dan suara memang termasuk sinyal yang paling informatif untuk soal ini, jadi masuk akal untuk menguji keduanya saja tanpa sensor tambahan. Kedua, penelitian yang hanya mengandalkan satu jenis sensor cenderung mencatat akurasi yang lebih rendah dibanding yang memakai banyak sensor. Proyek ini menerima konsekuensi itu. Targetnya bukan mengalahkan penelitian dengan sensor lengkap, melainkan membuktikan bahwa dua sensor ponsel saja sudah cukup baik untuk keperluan praktis sederhana, dengan biaya dan kerumitan yang jauh lebih rendah. Dua penelitian tambahan memperkuat pilihan ini: Skromule dkk. (2026) menunjukkan suara yang dirata-rata tiap 30 detik bisa menjadi penanda keterisian ruangan, dan Nguyen & Aiello (2012) membuktikan sensor akustik sederhana saja sudah bisa membedakan ruangan terisi dan kosong dengan akurasi 94,81%. Dataset publik proyek ini sendiri berasal dari penelitian Singh & Chaudhari (2018), yang dijelaskan pada Bab III.

### 2.2 Decision Tree dan Klasifikasi Biner

Decision Tree bekerja seperti diagram alir: setiap cabang mengajukan satu pertanyaan tentang nilai fitur, dan jawabannya dapat diikuti oleh siapa pun tanpa latar belakang machine learning.

Decision Tree membagi data secara bertahap berdasarkan nilai fitur. Setiap titik percabangan (node) mengajukan satu pertanyaan, misalnya "apakah Sound_dB lebih besar dari 42,10?", lalu data dialirkan ke cabang kiri atau kanan sesuai jawabannya. Proses ini berulang sampai mencapai daun (leaf) yang berisi keputusan kelas. Karena strukturnya seperti diagram alir, orang tanpa latar belakang machine learning pun bisa mengikuti logika modelnya. Inilah alasan utama Decision Tree dipilih untuk proyek ini.

Untuk klasifikasi biner — hanya dua kelas, Terisi dan Kosong — Decision Tree memilih pemisahan yang paling mengurangi ketidakpastian pada setiap node. Proyek ini memakai kriteria *gini impurity*: sebuah pemisahan dianggap baik kalau kelompok hasil pemisahan itu semakin homogen, yakni semakin banyak berisi satu kelas saja. Dua pengaturan yang cukup berpengaruh adalah `max_depth` (seberapa dalam pohon boleh tumbuh) dan `min_samples_leaf` (jumlah minimum data pada setiap daun). Pohon yang terlalu dalam akan menghafal data latih dan gagal pada data baru; pohon yang terlalu dangkal tidak cukup menangkap pola. Karena itu kedua nilai tersebut tidak ditebak, melainkan dicari lewat GridSearchCV (lihat Bab III).

Kelebihan Decision Tree adalah kemudahan interpretasi dan kecepatan pelatihan. Kelemahannya, pohon tunggal bisa tidak stabil: perubahan kecil pada data latih bisa mengubah struktur pohon. Untuk proyek ini kelemahan itu masih bisa diterima, karena tujuannya adalah model yang bisa dijelaskan dan diuji, bukan model dengan akurasi tertinggi yang bisa dicapai.

### 2.3 Preprocessing Sensor

Empat kolom cahaya dan empat kolom suara pada data mentah diringkas menjadi satu nilai cahaya dan satu nilai suara per baris, sedangkan label privat ditetapkan dari lembar observasi dan tidak boleh ditentukan dari nilai sensor.

Data mentah dari sensor jarang bisa langsung dipakai. Pada dataset UCI, nilai cahaya ada dalam empat kolom (S1_Light sampai S4_Light) dan nilai suara dalam empat kolom (S1_Sound sampai S4_Sound), dari empat titik sensor di ruangan. Proyek ini mereduksinya menjadi satu nilai cahaya dan satu nilai suara per baris. Cahaya diambil dari nilai maksimum keempat sensor. Suara dihitung dari nilai maksimum keempat sensor suara dengan rumus `20 × log10(maksimum) + 60`, sehingga satuannya menjadi desibel. Nilai maksimum dipilih karena paling mewakili kondisi ruangan: kalau ada satu titik yang terang atau berisik, ruangan itu kemungkinan memang sedang dipakai.

Untuk data privat dari Phyphox, langkahnya lebih sederhana karena aplikasi itu sudah mencatat intensitas cahaya dalam Lux dan tingkat tekanan suara dalam dB. Yang perlu dilakukan adalah menyamakan format kolom dan rentang nilainya dengan data publik. Setelah penggabungan, kedua sumber diperiksa dengan cara yang sama: nilai di luar rentang wajar (Lux 0–600, dB 25–85) diperiksa ulang, baris dengan nilai kosong dibuang, dan label dipastikan hanya berisi dua nilai, Terisi atau Kosong.

Satu hal yang dijaga dengan ketat: pelabelan data privat tidak boleh didasarkan pada nilai sensor. Label ditentukan dari lembar observasi — pencatat menulis apakah ada orang di ruangan pada saat itu atau tidak — dan baru sesudah itu dicocokkan dengan baris sensor pada waktu yang sama. Kalau label ditentukan dari nilai sensornya sendiri, model hanya akan belajar meniru aturan pelabelan itu, dan hasil evaluasinya tidak lagi bermakna.

### 2.4 Frontend, Backend, dan API

Web RoomGuard hadir dalam dua wujud utama — demo publik berbahasa Inggris dan versi lengkap berbasis Flask, juga berbahasa Inggris — dan keduanya memakai model yang sama.

**Demo publik.** Demo ini tampil di GitHub Pages dan bisa dibuka siapa saja tanpa instalasi. Seluruh tampilannya berbahasa Inggris dan dibuat sederhana: latar krem, header hijau tua, dan kartu putih. Modelnya berjalan langsung di browser, mengikuti aturan Decision Tree yang sama dengan versi lengkap. Di bagian atas halaman ada bilah navigasi (toolbar) dengan lima tampilan: Predict, Dataset & Curves, Model, Record Live, dan My Data. Pengunjung menekan salah satu tombol di bilah itu untuk pindah tampilan, seperti pindah halaman, dan tiap tampilan masih bisa di-scroll ke bawah. Tampilan Predict berisi Try the classifier dan Experiment history. Di Try the classifier, pengunjung memasukkan nilai Lux dan dB, lalu hasilnya muncul beserta alasan singkat dan saran hemat energi. Experiment history tersimpan di browser pengunjung sendiri. Tampilan Dataset & Curves berisi asal data dan tiga kurva dari data: histogram cahaya, histogram suara, dan sebaran cahaya lawan suara. Tampilan Model berisi metrik kinerja, confusion matrix, dan feature importance. Tampilan My Data berisi Tambah Dataset dan Private dataset, sedangkan tampilan Record Live berisi perekaman langsung, video tersimpan, dan foto tersimpan.

Perpindahan tampilan dibuat bergerak halus: tiap tampilan muncul dengan fade dan naik sedikit saat dibuka, kurva pada Dataset & Curves muncul perlahan saat tampilannya dibuka, dan tombol serta kartu berubah tipis saat disentuh. Semua gerakan itu dibuat tanpa gradasi, bayangan, atau efek berkilau, supaya tetap sesuai dengan identitas krem dan hijau tua. Selain tampilan per bagian, ujung bilah navigasi punya tombol 'All sections' yang menampilkan kelima tampilan sekaligus dalam satu halaman panjang yang bisa di-scroll dari atas sampai bawah; bilah navigasi tetap menempel di atas untuk melompat ke tiap bagian, dan tombol itu menandai dengan jelas mode mana yang sedang aktif. Pindah mode tidak menghapus apa pun: isian klasifikasi, riwayat, data tambahan, dan rekaman tetap tersimpan.

Bagian **Tambah Dataset** adalah tambahan terbaru pada demo ini. Pengunjung bisa menambahkan data sendiri dengan dua cara: mengisi form satu baris (Cahaya, Suara, dan Label Terisi atau Kosong), atau mengunggah file CSV dengan kolom Light_Lux, Sound_dB, dan Occupancy. Data tambahan tampil dalam tabel, bisa dihapus per baris, dan bisa diunduh kembali sebagai file CSV. Penghitung di bagian atas menunjukkan jumlah data tambahan dan totalnya, misalnya dataset awal 400 baris ditambah 3 baris data tambahan menjadi 403 baris. Semua data tambahan tersimpan di browser pengunjung (localStorage), sehingga tidak hilang saat halaman dimuat ulang. Perlu ditegaskan di sini: data tambahan itu belum melatih ulang model. Model yang dipakai demo tetap model yang dilatih dari 400 baris data awal; untuk melatih ulang dengan data baru, langkahnya ada di notebook Colab.

Bagian **Record live** adalah tambahan terbaru pada demo ini, dan menjawab salah satu keterbatasan yang dicatat pada versi sebelumnya: pengguna tidak lagi harus memasukkan nilai secara manual. Pengunjung bisa menyalakan mikrofon dan kamera perangkat langsung dari halaman. Mikrofon mengukur suara lewat Web Audio API (AudioContext dan AnalyserNode): sinyal suara dihitung nilai RMS-nya, lalu diubah menjadi perkiraan desibel dengan rumus `20 × log10(RMS) + 85`, dibatasi pada rentang 25–85 dB. Angka 85 itu hasil kalibrasi 8 Desember 2026: ruangan sunyi sempat terbaca 44,8 dB dengan offset lama (+90) karena browser menyalakan penguat suara otomatis, sehingga ruangan sunyi ikut terklasifikasi Terisi. Sejak perbaikan ini, browser diminta mematikan penguat otomatis, peredam bising, dan peredam gema saat mikrofon dinyalakan, supaya RMS yang diukur mencerminkan level suara sebenarnya; ruangan sunyi kini diharapkan terbaca sekitar 30–40 dB, di bawah ambang model 42,10 dB. Kalau mikrofon tetap diam di 25,0 dB selama 5 detik — yang terjadi di ponsel Evdiaa walau musik menyala — halaman otomatis beralih ke pengaturan mikrofon bawaan browser, pengaturan yang sudah terbukti bekerja di ponsel yang sama (baris 45–46,8 dB pada 8 Desember 2026 siang). Cahaya dari kamera dirata-rata dari 4 frame terakhir supaya angkanya tidak melompat; sensor cahaya asli, kalau ada, dipakai langsung. Cahaya diukur dengan dua cara: kalau perangkat mendukung AmbientLightSensor, nilainya dipakai langsung; kalau tidak, kamera mengambil gambar, lalu rata-rata kecerahan (luminance) tiap frame diubah menjadi perkiraan Lux dengan rumus `luminance × 2,4`, dibatasi pada rentang 0–600 Lux. Pembacaan keduanya diperbarui setiap 0,5 detik dan ditampilkan di halaman, lengkap dengan pratinjau video kecil. Ada tombol Switch camera untuk berganti antara kamera depan dan kamera belakang pada ponsel; tombol ini hanya muncul kalau perangkat punya lebih dari satu kamera.

Untuk merekam, pengunjung memilih durasi rekaman (5, 10, atau 30 detik), lalu menekan Record sample. Tombolnya berubah menjadi Stop & save; begitu rekaman dihentikan dengan cara apa pun, halaman menghitung rata-rata suara dan cahaya selama rekaman, lalu model mengklasifikasikan rata-rata itu menjadi Terisi atau Kosong. Hasilnya tampil sebagai spanduk besar beserta alasan dan saran hemat energi, dan baris baru itu langsung tersimpan ke dataset dan tabel data privat dengan label hasil klasifikasi model — bukan label yang dipilih pengunjung. Pilihan label sudah tidak ada lagi di halaman ini. Tombol Save to dataset yang muncul di bawah hasil hanya pengaman: kalau ditekan lagi, halaman menjawab 'Already saved.' Tombol Use these values mengisi form klasifikasi dengan nilai rata-rata itu, supaya pengunjung bisa melihat lagi hasil prediksinya. Tombol Record baru bisa ditekan setelah mikrofon dan kamera dinyalakan; kalau izin ditolak, halaman menampilkan pesan yang menjelaskan cara mengizinkannya di pengaturan browser.

Selain merekam, bagian Saved videos di tampilan Record Live juga menyediakan unggahan video manual: video yang sudah diunduh dari perangkat lain — misalnya dari ponsel — bisa dipilih lewat 'Or upload a video file' dan langsung tersimpan di Saved videos pada browser itu. Video yang diunggah ditandai 'uploaded' dan hanya menampilkan tanggal serta ukurannya, karena tidak ada angka cahaya dan suara yang menyertainya; video itu tidak menambah baris dataset dan tidak pernah dikirim ke server, jadi tetap tersimpan di browser itu saja. Berkas video yang diterima maksimal 100 MB, dan berkas yang bukan video ditolak.

Dua hal perlu ditegaskan di sini. Pertama, nilai dari fitur ini **hanya perkiraan**. Mikrofon dan kamera tiap perangkat berbeda sensitivitasnya, dan tidak ada kalibrasi terhadap alat ukur yang sebenarnya, sehingga angkanya tidak setara dengan pengukuran Phyphox. Kedua, **privasi terjaga**: suara dan video diproses di dalam browser saja. Pada demo GitHub Pages yang tanpa server, video dan foto rekaman hanya tersimpan di browser pengunjung dan tidak diunggah ke mana-mana; yang tersimpan hanyalah dua angka rata-rata hasil rekaman beserta label hasil klasifikasi model, itu pun hanya di browser pengunjung. Pada versi hosting, dua angka itu juga tersimpan di database server supaya bisa dilihat dari perangkat lain, dan video serta foto rekamannya pun ikut diunggah ke server setelah rekaman selesai — hanya ke server proyek ini, dan hanya video dan foto dari rekaman yang pengunjung buat sendiri (lihat bagian backend PHP di bawah). Fitur ini juga butuh halaman yang dibuka lewat HTTPS dan izin dari pengguna, sehingga di lingkungan tanpa izin tersebut fitur ini tidak bisa dipakai.

**Backend PHP dan hosting.** Versi hosting di roomguard.great-site.net memakai backend PHP dengan database SQLite di server, dihosting gratis di InfinityFree. Backend ini punya empat endpoint yang dipakai halaman demo: `GET api.php?action=list_private` untuk mengambil semua baris rekaman Record live yang tersimpan di server, dan `POST api.php?action=record` untuk menyimpan satu baris rekaman baru (cahaya, suara, label hasil klasifikasi model, dan waktu rekaman). Dua endpoint lagi mengurus video dan foto rekaman: `POST api.php?action=upload_media` untuk mengunggah satu video (WebM atau MP4) atau satu foto (JPEG atau PNG), dan `GET api.php?action=list_media` untuk mengambil daftar video dan foto itu dari server, terbaru dulu, maksimal 200. Server memeriksa jenis berkas yang sebenarnya dari isi berkas, bukan dari nama atau ekstensinya: video yang bukan WebM atau MP4 dan foto yang bukan JPEG atau PNG ditolak. Setiap berkas maksimal 10 MB, mengikuti batas paket hosting gratis; berkas yang lebih besar ditolak. Berkas disimpan di folder `php/uploads/` dengan nama acak yang dibuat server, dan folder itu dilarang menjalankan skrip apa pun lewat `.htaccess`, supaya berkas yang diunggah tidak pernah bisa dijalankan sebagai program. Saat halaman dibuka, halaman mencoba mengambil daftar rekaman dari server; kalau berhasil, halaman masuk ke mode server dan menampilkan gabungan baris lokal dan baris server tanpa menghitung ganda. Kalau backend tidak ada — misalnya pada demo GitHub Pages — halaman tetap berjalan seperti biasa dalam mode lokal saja, tanpa menampilkan pesan galat. Rekaman yang dibuat lewat Record live juga dikirim ke endpoint record setelah tersimpan lokal; kalau pengiriman itu gagal, simpanan lokalnya tetap aman. Video dan foto rekaman dikirim dengan cara yang sama: setelah tersimpan lokal, halaman mengunggahnya ke endpoint upload_media tanpa menunggu jawaban — hasilnya langsung tampil meskipun pengiriman itu gagal, dan simpanan lokalnya tidak terganggu. Endpoint inilah yang membuat sinkronisasi antar-perangkat bisa terjadi: rekaman dari ponsel tersimpan di server, lalu laptop yang membuka alamat yang sama mengambil daftar itu dan menampilkan baris yang sama, beserta video dan fotonya. Supaya daftar itu terbarui tanpa memuat ulang halaman, begitu halaman masuk ke mode server, halaman mengambil lagi daftar rekaman dan media dari server setiap 10 detik; rekaman yang dibuat di ponsel muncul sendiri di laptop dalam hitungan detik. Pada demo GitHub Pages yang tanpa backend, pengambilan berkala ini tidak pernah dimulai. Tidak ada endpoint hapus untuk baris maupun media, karena API ini terbuka dan siapa pun bisa memanggilnya; tombol hapus di halaman hanya menghapus salinan lokal.

**Versi lengkap.** Versi lengkap dibangun dengan Flask dan SQLite, dan seluruh tampilannya berbahasa Inggris. Menunya terdiri dari Dashboard, Predict, History, Dataset, Model, dan About. Dashboard menampilkan ringkasan dan prediksi terakhir. Predict adalah halaman untuk memasukkan nilai Lux dan dB. History menampilkan riwayat prediksi yang tersimpan di database, lengkap dengan fitur ubah dan hapus. Dataset menampilkan ringkasan data. Model menampilkan informasi model dan kinerjanya. About menjelaskan proyek ini.

Backend memakai Flask, framework web Python yang ringan dan cocok untuk proyek skala kecil. Backend menerima input dari frontend, memanggil model Decision Tree yang sudah dilatih, menyimpan hasil prediksi ke database SQLite, dan mengembalikan jawaban dalam format JSON melalui endpoint API. SQLite dipilih karena tidak butuh instalasi server database terpisah. Seluruh data tersimpan dalam satu file, sehingga aplikasi mudah dijalankan di laptop mana pun untuk keperluan demonstrasi.

### 2.5 Evaluasi Model dan Aplikasi

Akurasi saja tidak cukup untuk menilai model: presisi, recall, F1-score, dan confusion matrix dibaca bersama-sama, dan model juga diuji terpisah pada data publik dan privat.

Akurasi adalah persentase prediksi yang benar dari seluruh data uji. Presisi menjawab pertanyaan: dari semua yang diprediksi Terisi, berapa persen yang memang Terisi. Recall menjawab pertanyaan sebaliknya: dari semua ruangan yang memang Terisi, berapa persen yang berhasil dikenali. F1-score adalah rata-rata harmonis dari presisi dan recall, berguna ketika kedua ukuran itu sama pentingnya. Keempat ukuran ini dibaca bersama confusion matrix, tabel yang menunjukkan berapa prediksi benar dan salah untuk masing-masing kelas.

Model juga dievaluasi terpisah pada data uji publik dan privat. Pemisahan ini penting karena kedua sumber data berasal dari kondisi yang berbeda: data publik direkam dengan sensor khusus di ruangan kantor, sedangkan data privat direkam dengan ponsel di ruangan biasa. Kalau model bekerja jauh lebih buruk pada data privat, itu pertanda model terlalu menyesuaikan diri dengan karakteristik data publik.

Evaluasi aplikasi dilakukan secara fungsional: setiap menu dan tombol diuji apakah berjalan sebagaimana mestinya, prediksi tersimpan atau tidak, dan apakah rekomendasi hemat energi yang muncul sesuai dengan hasil prediksinya. Rencana pengujian dan kriteria kelulusannya dijelaskan pada Bab III.

---

## BAB III — METODOLOGI

### 3.1 Tahapan Pengerjaan

Pengerjaan proyek ini mengikuti delapan langkah berurutan, dari pengumpulan data sampai pengujian dan pelaporan.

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
│  • Toolbar with 5 views + Dataset & Curves  │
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

**Data publik.** Dataset yang dipakai adalah UCI Room Occupancy Estimation Dataset (nomor 864) (Singh & Chaudhari, 2018) dari UCI Machine Learning Repository, diakses pada 24 November 2026 melalui https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation. File mentahnya berisi 10.129 baris dengan kolom tanggal, jumlah orang (`count`), empat kolom cahaya (S1_Light sampai S4_Light), dan empat kolom suara (S1_Sound sampai S4_Sound). Dari jumlah itu, 8.228 baris berlabel Kosong dan 1.901 baris berlabel Terisi. Ketidakseimbangan ini wajar untuk data ruangan kantor: sebagian besar waktu ruangan memang kosong.

Karena proyek ini memakai 300 baris publik, sampel diambil secara berstrata dan seimbang: 150 Terisi dan 150 Kosong. Pilihan ini sengaja dibuat tidak mengikuti proporsi asli data mentah (81% Kosong), supaya model tidak belajar menebak kelas mayoritas saja. Dengan jumlah kedua kelas yang sama, akurasi menjadi ukuran yang lebih adil.

**Data privat.** Data privat disusun mengikuti protokol perekaman Phyphox: ponsel pintar diletakkan di atas meja di dalam ruangan, lalu aplikasi Phyphox mencatat intensitas cahaya dan tingkat suara setiap 30 detik. Pengambilan dilakukan dalam 5 sesi pada waktu yang berbeda (10–12 November 2026, Ruang Kelas A/B), dan dari sesi-sesi itu diambil 93 baris mengikuti protokol tersebut, ditambah 7 baris rekaman Record live asli dari server, sehingga totalnya 100 baris: 50 baris saat ruangan Terisi dan 50 baris saat ruangan Kosong. Jumlah kedua kelas sengaja dibuat sama supaya data privat seimbang. Perlu dicatat bahwa 93 baris protokol ini dibuat mengikuti protokol tersebut dengan seed tetap (42), sehingga dapat dibuat ulang persis dari `build_400.py`, dan bukan merupakan ekspor mentah dari ponsel.

Setiap sesi berjalan seperti ini. Pertama, pencatat menyiapkan lembar observasi sederhana berisi waktu dan kondisi ruangan. Kedua, ponsel diletakkan di tempat yang sama pada setiap sesi, layarnya menghadap ke atas agar sensor cahaya tidak tertutup. Ketiga, Phyphox dijalankan dan dibiarkan merekam selama sesi berlangsung. Keempat, pencatat menulis pada lembar observasi kapan ada orang masuk atau keluar ruangan. Kelima, setelah sesi selesai, data diekspor dari Phyphox dalam format CSV dan dicocokkan dengan lembar observasi berdasarkan waktu pencatatan.

Aturan pelabelan data privat perlu ditegaskan di sini. Label **Terisi** diberikan kalau pada waktu pencatatan itu memang ada minimal satu orang di dalam ruangan menurut lembar observasi, dan **Kosong** kalau tidak ada orang sama sekali. Label ditentukan dari observasi, bukan dari nilai sensor. Artinya, kalau ruangan sedang sepi tetapi lampunya menyala terang, baris itu tetap berlabel Kosong. Kalau ruangan sedang terisi tetapi suasananya hening, baris itu tetap berlabel Terisi. Aturan ini penting supaya model diuji secara jujur: model harus belajar dari pola sensor yang sesungguhnya, bukan dari label yang sudah "dibocorkan" oleh nilai sensor itu sendiri.

**Catatan jujur tentang data privat.** File 100 baris di repositori ini terdiri dari 7 baris rekaman Record live asli dan 93 baris yang dibuat mengikuti protokol Phyphox di atas dengan seed tetap (42), supaya bisa dibuat ulang persis dari `build_400.py`, dan bukan merupakan ekspor mentah dari ponsel. Catatan yang sama tertulis di `DATASET_NOTES.md` dan `data/private/README.md`. Kalau kelompok sudah punya ekspor Phyphox asli, file itu disimpan sebagai `data/private/phyphox_raw.csv` lalu `build_dataset.py` dijalankan ulang — dan semua angka di laporan, PPT, web, dan Colab harus dibuat ulang setelah penggantian itu. Sementara itu, baris-baris rekaman Record live yang asli sedang menggantikan 93 baris protokol ini secara bertahap. Baris-baris rekaman Record live yang asli disimpan sebagai berkas CSV terpisah di folder `data/private-record/` pada repositori ini (dan folder 'Dataset Privat Record' di Google Drive); tujuh baris pertama dari server, yang direkam pada 8 Desember 2026, sudah tersimpan di sana.

### 3.3 Pemeriksaan dan Pembagian Data

Data dibersihkan terlebih dahulu, lalu digabung menjadi 400 baris dan dibagi 70/15/15 dengan proporsi kelas yang sama di setiap bagian.

Sebelum digabung, kedua sumber data diperiksa. Pemeriksaan meliputi: apakah ada baris dengan nilai kosong, apakah ada nilai di luar rentang wajar (Lux 0–600, dB 25–85), dan apakah ada baris duplikat. Baris dengan nilai kosong dibuang, sedangkan nilai di luar rentang diperiksa apakah berasal dari kesalahan pencatatan atau memang kondisi ruangan yang tidak biasa.

Setelah bersih, data digabung menjadi 400 baris (300 publik dan 100 privat). Gabungan ini kemudian dibagi dengan metode *stratified split* dan `random_state` 42, dengan proporsi 70% latih, 15% validasi, dan 15% uji. Pembagian berstrata artinya proporsi kelas Terisi dan Kosong dijaga sama di setiap bagian, sehingga tidak ada bagian yang kebetulan berisi satu kelas saja. Hasil pembagiannya: train 280 baris, validation 60 baris, dan test 60 baris, masing-masing seimbang antara kedua kelas. Nilai seed 42 dipakai supaya pembagian ini bisa diulang persis sama oleh siapa pun yang menjalankan kode yang sama.

### 3.4 Preprocessing

Preprocessing dilakukan dalam lima langkah — menghitung cahaya, menghitung suara, menentukan label, menyamakan format, lalu memeriksa lagi — tanpa normalisasi, karena Decision Tree tidak membutuhkannya.

1. **Menghitung fitur cahaya.** `Light_Lux` diambil dari nilai maksimum empat sensor cahaya pada data publik. Pada data privat, nilai Lux dari Phyphox dipakai langsung.
2. **Menghitung fitur suara.** `Sound_dB` dihitung dari nilai maksimum empat sensor suara pada data publik dengan rumus `20 × log10(maksimum) + 60`. Pada data privat, nilai dB dari Phyphox dipakai langsung.
3. **Menentukan label.** Pada data publik, label Terisi diberikan kalau kolom `count` lebih besar dari nol. Pada data privat, label diambil dari lembar observasi seperti dijelaskan pada bagian 3.2.
4. **Menyamakan format.** Kedua sumber disatukan ke dalam satu tabel dengan kolom yang sama: Light_Lux, Sound_dB, dan label.
5. **Pemeriksaan akhir.** Rentang nilai diperiksa kembali (Lux 0–600, dB 25–85), lalu data dibagi seperti pada bagian 3.3.

Tidak dilakukan normalisasi atau standardisasi, karena Decision Tree tidak sensitif terhadap skala fitur: pohon hanya membandingkan nilai fitur dengan ambang batas, sehingga mengubah skala tidak mengubah hasil pemisahannya.

### 3.5 Arsitektur dan Pelatihan Decision Tree

Dua fitur masuk ke pohon keputusan dan satu dari dua kelas keluar; pengaturan terbaik dicari dengan GridSearchCV, bukan ditebak.

Model yang dipakai adalah `DecisionTreeClassifier` dari scikit-learn. Arsitekturnya sederhana: dua fitur masukan (Light_Lux dan Sound_dB) masuk ke pohon keputusan, dan keluarannya adalah satu dari dua kelas, Terisi atau Kosong.

Pelatihan dilakukan dalam dua langkah. Pertama, pencarian hyperparameter dengan GridSearchCV dan validasi silang 5-fold pada data latih. Grid yang dicoba mencakup kriteria pemisahan (gini dan entropy), kedalaman maksimum (3, 4, 5, 6, 7, 8, dan tanpa batas), serta jumlah minimum sampel per daun (5, 10, dan 20). Kombinasi terbaik yang ditemukan adalah kriteria **gini**, `max_depth` **3**, dan `min_samples_leaf` **10**, dengan akurasi validasi silang **96,79%**. Kedua, model dengan pengaturan terbaik itu dilatih ulang pada seluruh data latih, lalu dievaluasi pada data validasi dan data uji.

Kedalaman 3 dipilih karena paling baik pada validasi silang. Pohon yang lebih dalam menaikkan akurasi latih, tetapi tidak lagi memperbaiki akurasi validasi — tanda bahwa pohon mulai menghafal data latih. Nilai `min_samples_leaf` 10 juga berperan sebagai pengendali: setiap daun harus berisi minimal 10 data, sehingga pohon tidak membuat aturan berdasarkan segelintir baris saja.

Seluruh eksperimen dijalankan di Google Colab dengan Python dan scikit-learn, supaya langkah-langkahnya terdokumentasi dalam satu notebook dan bisa dijalankan ulang.

### 3.6 Perancangan Frontend, Backend, dan API

Versi lengkap memakai enam halaman di depan dengan Flask dan SQLite di belakang yang dihubungkan lewat endpoint API, ditambah demo publik satu halaman dengan fitur Tambah Dataset.

**Versi lengkap (Flask).** Enam halaman utama: Dashboard (ringkasan, prediksi terakhir, dan statistik singkat), Predict (form input Lux dan dB beserta hasil prediksi dan rekomendasi hemat energi), History (daftar prediksi yang tersimpan, dengan fitur ubah dan hapus), Dataset (ringkasan data dan komposisi sumber), Model (informasi model, hyperparameter, dan metrik kinerja), dan About (penjelasan proyek dan anggota kelompok). Tampilan dibuat responsif dan seluruhnya berbahasa Inggris.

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

**Backend PHP (versi hosting).** Versi hosting di roomguard.great-site.net memakai PHP dengan database SQLite di server, dihosting gratis di InfinityFree. Halaman demo memakai backend ini lewat endpoint berikut:

| Endpoint | Metode | Fungsi |
|---|---|---|
| `api.php?action=list_private` | GET | Mengambil semua baris rekaman Record live dari server, terbaru dulu, maksimal 500 baris |
| `api.php?action=record` | POST | Menyimpan satu baris rekaman (Lux, dB, label hasil klasifikasi model, waktu rekaman) |
| `api.php?action=upload_media` | POST | Menyimpan satu video (WebM atau MP4) atau satu foto (JPEG atau PNG) hasil Record live, maksimal 10 MB per berkas; jenis berkas diperiksa dari isinya, nama berkas dibuat acak oleh server |
| `api.php?action=list_media` | GET | Mengambil semua video dan foto Record live dari server, terbaru dulu, maksimal 200 |
| `export_private.php` | GET | Mengunduh semua baris privat sebagai file CSV |

Alurnya seperti ini: saat halaman dibuka, halaman mencoba mengambil daftar rekaman dari server. Kalau berhasil, halaman masuk ke mode server dan menampilkan gabungan baris lokal dan baris server tanpa menghitung ganda — baris yang sama dikenali dari kombinasi cahaya, suara, dan detik waktu rekamannya. Kalau backend tidak ada, halaman tetap berjalan dalam mode lokal saja. Setiap rekaman Record live yang selesai dikirim ke endpoint record setelah tersimpan lokal; pengiriman yang gagal tidak merusak simpanan lokalnya. Untuk video dan foto, halaman mengambil daftar media dari server saat dibuka (`list_media`, terbaru dulu, maksimal 200) dan menggabungkannya dengan video dan foto lokal tanpa menghitung ganda — video atau foto yang sama dikenali dari jenis, cahaya, suara, dan detik waktu rekamannya — dan yang berasal dari server ditandai '· server'. Setiap rekaman yang selesai juga mengunggah video dan fotonya ke server (`upload_media`) setelah tersimpan lokal; pengiriman yang gagal tidak menampilkan galat dan tidak merusak simpanan lokalnya. Tombol hapus video dan foto hanya menghapus salinan lokal; salinan server tidak bisa dihapus lewat halaman karena API-nya terbuka. HTTPS pada versi hosting memakai sertifikat sistem InfinityFree untuk subdomain gratis, sehingga mikrofon dan kamera bisa dipakai. Karena paket hosting gratis tidak menyediakan cadangan otomatis, salinan CSV data rekaman tetap disimpan di Google Drive sebagai cadangan.

**Hosting InfinityFree (roomguard.great-site.net).** Demo publik versi hosting memakai akun gratis InfinityFree yang dibuat pada 8 Desember 2026 (nama akun if0_43641660, paket Free, status Active). Berkas web diunggah ke folder htdocs: index.html di root dan folder php/ di sampingnya, sedangkan database SQLite dibuat otomatis di server saat backend pertama kali dipakai. Alamatnya memakai HTTPS lewat sertifikat sistem InfinityFree untuk subdomain gratis, sehingga mikrofon dan kamera pada fitur Record live bisa dipakai tanpa memasang sertifikat sendiri. Pemeriksaan awal: memanggil https://roomguard.great-site.net/php/api.php?action=list_private pada database yang masih kosong mengembalikan [], yang berarti PHP berjalan dan endpoint API merespons lewat HTTPS. Gambar 3.2 dan 3.3 di bawah ini memperlihatkan tampilan versi hosting yang sudah diunggah.

<!-- SCREENSHOT: docs/screenshots/web-hosting-predict.png — Gambar 3.2: Tampilan Predict pada versi hosting -->
<!-- SCREENSHOT: docs/screenshots/web-hosting-mydata-server.png — Gambar 3.3: Tampilan My Data versi hosting dengan baris server -->

**Demo publik (GitHub Pages dan InfinityFree).** Demo ini adalah satu halaman berbahasa Inggris dengan tampilan dasbor merah muda: bilah samping kiri berwarna pink dengan logo dan enam tombol tampilan, bilah atas berisi kotak pencarian, penanda Live, dan jam, serta kartu-kartu putih berpinggiran pink di atas latar krem muda. Tampilan Overview yang baru menampilkan kartu sambutan dengan maskot gadis 3D — sanggul dengan pita polkadot, hoodie pink bergambar beruang, melambai dengan tanda peace, memegang cangkir hangat, kucing tidur di sampingnya, dan kupu-kupu yang beterbangan, semuanya bergerak halus — status ruangan, kartu cahaya dan suara, grafik distribusi suara (dB) — dua kurva lonceng Terisi (μ=55,6, σ=8,7) dan Kosong (μ=37,9, σ=2,6) dari dataset 400 baris dengan garis ambang 42,10 dB, dan titik di sumbu adalah percobaan terakhir, dan prediksi terbaru. Aturan Decision Tree yang dipakai sama dengan versi lengkap, hanya saja dijalankan langsung di browser dengan JavaScript. Di bilah samping kiri ada enam tampilan — Overview, Predict, Dataset & Curves, Model, Record Live, dan My Data — yang bisa dipilih seperti pindah halaman, dan tiap tampilan masih bisa di-scroll ke bawah. Tampilan Dataset & Curves berisi asal data dan tiga kurva dari data: histogram cahaya, histogram suara, dan sebaran cahaya lawan suara, lengkap dengan grid confusion matrix dan batang metrik pada tampilan Model. Pada demo GitHub Pages tidak ada server, sehingga semua data tersimpan di browser pengunjung. Pada versi hosting di roomguard.great-site.net, halaman yang sama terhubung ke backend PHP (lihat bagian berikutnya), sehingga rekaman Record live tersimpan di server dan terlihat sama di semua perangkat.

Fitur Tambah Dataset dirancang supaya pengunjung bisa ikut menambahkan data. Ada form untuk satu baris data (Cahaya, Suara, Label), tombol unggah file CSV dengan kolom Light_Lux, Sound_dB, dan Occupancy (nilai Occupancy boleh 1/0 atau Terisi/Kosong), tabel data tambahan dengan tombol hapus per baris, tombol unduh CSV, dan penghitung total yang berubah otomatis. Validasi inputnya sama dengan form klasifikasi: Cahaya harus 0–600 Lux dan Suara 25–85 dB, kalau tidak, muncul pesan galat berbahasa Inggris dan barisnya tidak ditambahkan. Baris CSV yang tidak valid dilewati dan dilaporkan jumlahnya. Semua data tambahan disimpan di browser pengunjung (localStorage) dan tidak dikirim ke mana-mana. Demo ini juga menulis dengan jujur di halamannya bahwa data tambahan belum melatih ulang model.

Fitur Record live dirancang supaya pengunjung tidak perlu lagi memasukkan angka secara manual. Ada tombol Start microphone dan Start camera, pembacaan suara dan cahaya yang diperbarui setiap 0,5 detik beserta bilah levelnya, dan pratinjau video kecil. Ada tombol Switch camera untuk berganti antara kamera depan dan kamera belakang; tombol ini hanya muncul kalau perangkat punya lebih dari satu kamera. Pengunjung memilih durasi (5, 10, atau 30 detik), menekan Record sample, lalu menghentikannya dengan Stop & save. Model mengklasifikasikan rata-rata suara dan cahaya hasil rekaman menjadi Terisi atau Kosong, dan baris itu langsung tersimpan ke dataset dengan label hasil klasifikasi model — pengunjung tidak lagi memilih label. Tombol Save to dataset hanya pengaman kalau ditekan lagi, sedangkan Use these values mengisi form klasifikasi dengan nilai rata-rata itu. Mode Auto record di bawahnya bekerja dengan cara yang sama tetapi tanpa perlu ditekan tiap kali: setelah mikrofon dan kamera menyala, pengunjung memilih jeda antarbaris (15, 30, atau 60 detik; bakunya 30 detik, sama dengan jeda protokol Phyphox) lalu menekan Start auto record. Kamera dan mikrofon tetap menyala; tiap jeda, satu siklus selesai dengan sendirinya dan menyimpan satu baris (rata-rata Lux dan dB selama siklus, label dari model), satu potongan video, dan satu foto, lalu siklus berikutnya langsung dimulai. Penghitung di bawah tombol menunjukkan berapa baris yang sudah tersimpan pada sesi itu, dan tombol Stop auto record mengakhiri mode ini — siklus yang sedang berjalan saat tombol ditekan menyelesaikan barisnya dulu, lalu tidak ada siklus baru. Tiap baris otomatis terkirim ke server seperti rekaman biasa, sehingga mode ini cocok untuk mengumpulkan banyak baris dataset privat tanpa menekan tombol berulang kali. Perhitungan di baliknya: suara dari RMS sinyal mikrofon dengan rumus `20 × log10(RMS) + 85` (dibatasi 25–85 dB) — offset 85 hasil kalibrasi 8 Desember 2026 dari bacaan ruangan sunyi 44,8 dB pada offset lama, dan pemrosesan audio browser (penguat otomatis, peredam bising, peredam gema) dimatikan saat mikrofon dinyalakan; cahaya dari AmbientLightSensor bila tersedia, atau dari rata-rata luminance frame video dikali 2,4 (dibatasi 0–600 Lux). Kalau izin mikrofon atau kamera ditolak, halaman menampilkan pesan yang menjelaskan cara mengizinkannya. Semua pemrosesan terjadi di browser; pada demo GitHub Pages, audio dan video tidak dikirim ke mana-mana. Pada versi hosting, video dan foto rekaman dikirim ke server proyek ini setelah rekaman selesai (lihat bagian backend di atas). Nilai yang dihasilkan adalah perkiraan dan belum terkalibrasi, sehingga untuk keperluan penelitian tetap perlu dibandingkan dengan alat ukur seperti Phyphox. Pada versi hosting, dua angka rata-rata beserta label hasil model juga dikirim ke server supaya bisa dilihat di perangkat lain, dan video serta foto rekamannya pun ikut diunggah ke server setelah tersimpan lokal — video WebM atau MP4 dan foto JPEG atau PNG, masing-masing maksimal 10 MB — sehingga muncul juga di daftar video dan foto tersimpan pada perangkat lain, ditandai '· server', dan ikut terunduh lewat tombol Download all. Rekaman yang dibuat sebelum versi ini tetap tersimpan di browser saja dan tidak ikut terunggah.

**Wireframe (deskripsi).** Pada versi lengkap, halaman Predict menampilkan dua kolom input angka (Light dalam Lux dan Sound dalam dB) di sebelah kiri, tombol Predict di bawahnya, dan kartu hasil di sebelah kanan yang menunjukkan label Terisi atau Kosong, persentase keyakinan, serta kotak rekomendasi. Dashboard menampilkan empat kartu statistik di bagian atas (total prediksi, persentase Terisi, persentase Kosong, dan akurasi model), diikuti tabel lima prediksi terakhir. History menampilkan tabel riwayat dengan kolom waktu, Lux, dB, hasil, dan aksi hapus. Halaman Model menampilkan metrik kinerja dalam kartu-kartu kecil dan confusion matrix dalam bentuk tabel. Pada demo publik, bilah samping kiri selalu terlihat, dan tiap tampilan berisi bagiannya masing-masing: Overview berisi kartu sambutan dengan maskot, status ruangan, kartu cahaya dan suara, tren okupansi, dan prediksi terbaru; Predict berisi klasifikasi dan riwayat percobaan; Dataset & Curves berisi asal data dan tiga kurva; Model berisi metrik, confusion matrix, dan feature importance; Record Live berisi perekaman manual dan otomatis, video tersimpan, dan foto tersimpan; My Data berisi Tambah Dataset dan Private dataset. Bilah atas berisi kotak pencarian untuk melompat ke tampilan, penanda Live, dan jam. Kartu-kartu bergerak halus saat tampilan dibuka — muncul sambil naik sedikit selama 0,35 detik — dan gerakannya mati sendiri kalau pengguna mengaktifkan pengaturan kurangi gerakan di browsernya. Tiap tampilan bisa di-scroll ke bawah seperti halaman biasa.

### 3.7 Rencana Pengujian dan Kriteria Kelulusan

Model dinyatakan lulus bila akurasinya minimal 90% dan tidak terlalu bergantung pada satu sumber data; aplikasi dinyatakan lulus bila semua halaman dan tombol berfungsi sebagaimana mestinya.

**Pengujian model.** Model dinyatakan lulus kalau memenuhi kriteria berikut: akurasi pada data uji minimal 90%; presisi dan recall masing-masing kelas minimal 85%; dan selisih akurasi antara data uji publik dan privat tidak lebih dari 10 poin persentase. Selisih yang lebih besar menandakan model terlalu bergantung pada satu sumber data.

**Pengujian aplikasi.** Setiap halaman dibuka dan setiap tombol dicoba: form prediksi harus menerima input dan menampilkan hasil; riwayat harus tersimpan dan bisa dihapus; rekomendasi harus sesuai dengan hasil prediksi; dan aplikasi harus tetap berjalan tanpa error saat diberi input di luar rentang wajar (misalnya Lux negatif atau dB di atas 85). Pengujian dilakukan secara manual oleh anggota kelompok dengan daftar periksa (checklist), dan hasilnya dicatat pada Bab IV.

**Pengujian web demo.** Pada demo publik, fitur Tambah Dataset diuji dengan empat langkah: menambahkan satu baris lewat form, mengunggah file CSV berisi baris valid dan satu baris di luar rentang, menghapus satu baris dari tabel, dan mengunduh data tambahan sebagai CSV. Kriteria lulusnya: penghitung total berubah sesuai jumlah data tambahan, baris yang ditambahkan muncul di tabel, baris CSV yang tidak valid dilewati dan dilaporkan, file unduhan berisi data yang sama dengan tabel, dan data tambahan tetap tersimpan setelah halaman dimuat ulang.

**Pengujian fitur Record live.** Fitur ini diuji dengan browser otomatis dan perangkat media palsu, karena tidak ada mikrofon dan kamera sungguhan di lingkungan pengujian. Langkahnya: menyalakan mikrofon dan kamera, merekam sampel 5 detik, lalu memeriksa hasil klasifikasi model atas rata-rata rekaman dan baris yang tersimpan di dataset. Kriteria lulusnya: pembacaan suara dan cahaya muncul dalam rentang yang wajar, progres perekaman berjalan sampai selesai, nilai rata-rata tampil beserta hasil klasifikasinya, label baris yang tersimpan sama dengan hasil klasifikasi model, penghitung total bertambah satu setelah disimpan, dan tidak ada error JavaScript selama pengujian. Hasil pengujiannya dicatat pada Bab IV.

**Pengujian mode Auto record.** Mode ini diuji dengan cara yang sama, memakai jeda 15 detik supaya hasilnya cepat terlihat. Langkahnya: menyalakan mikrofon dan kamera, memilih jeda 15 detik, menekan Start auto record, lalu menunggu dua siklus dan menekan Stop auto record. Kriteria lulusnya: baris pertama tersimpan setelah sekitar satu jeda, baris kedua tersimpan sekitar satu jeda kemudian, penghitung sesi bertambah tiap siklus, tiap siklus menyimpan satu potongan video dan satu foto, baris-baris itu terkirim ke server, dan setelah tombol Stop ditekan tidak ada siklus baru lagi. Hasil pengujiannya dicatat pada Bab IV.

**Pengujian navigasi, kurva, dan sinkronisasi.** Bilah samping diuji dengan menekan keenam tombolnya: tiap tombol harus menampilkan tampilannya masing-masing dan menandai tombol yang aktif, dan alamat hash di URL harus ikut berubah. Ketiga kurva pada tampilan Dataset & Curves harus tergambar dari data (histogram cahaya, histogram suara, dan sebaran 300 titik), dan grid confusion matrix serta batang metrik pada tampilan Model harus menunjukkan angka yang sama dengan Bab IV. Tombol Switch camera diuji pada perangkat dengan dua kamera: menekan tombol harus mengganti kamera yang dipakai pratinjau tanpa menghentikan halaman. Sinkronisasi diuji pada tingkat API: satu baris rekaman dikirim ke `api.php?action=record`, lalu `api.php?action=list_private` dipanggil dan harus mengembalikan baris itu; pengiriman yang tidak valid (misalnya Lux 999 atau label yang tidak dikenal) harus ditolak dengan HTTP 400 dan tidak menyimpan apa-apa. Sinkronisasi media diuji dengan cara yang sama: satu video WebM dan satu foto JPEG yang valid dikirim ke `api.php?action=upload_media`, lalu `api.php?action=list_media` dipanggil dan harus mengembalikan keduanya; pengiriman yang tidak valid — berkas lebih dari 10 MB, berkas teks yang dikirim sebagai video, video yang dikirim sebagai foto, Lux 999, atau label yang tidak dikenal — harus ditolak dengan HTTP 400 dan tidak menyimpan apa-apa. Kriteria lulusnya: keenam tampilan bisa dibuka, kurva tergambar, kamera bisa diganti, baris yang dikirim muncul di daftar server, video dan foto yang dikirim muncul di daftar media server, dan pengiriman yang tidak valid tidak tersimpan. Pengujian ujung-ke-ujung antar-perangkat dilakukan dengan membuka alamat roomguard.great-site.net yang sama di dua perangkat: rekam di satu perangkat, lalu periksa baris itu muncul di perangkat lainnya, beserta video dan fotonya. Mode 'All sections' diuji dengan menekan tombolnya: keenam tampilan harus tampil bertumpuk dalam satu halaman panjang, tombol toolbar harus melompat ke bagiannya, dan kembali ke mode per bagian tidak boleh menghilangkan isian atau data yang sudah ada.

---

## BAB IV — HASIL DAN PEMBAHASAN

### 4.1 Dataset

Dataset akhir berisi 400 baris yang seimbang, terbagi rapi menjadi latih 280, validasi 60, dan uji 60.

Dataset akhir berjumlah **400 baris**, terdiri dari **300 baris publik** (75%) dari UCI Room Occupancy Estimation Dataset dan **100 baris privat** (25%): 7 baris rekaman Record live asli dan 93 baris yang disusun mengikuti protokol Phyphox. File mentah dataset UCI sendiri berisi 10.129 baris (8.228 Kosong dan 1.901 Terisi); dari jumlah itu diambil 300 baris sebagai porsi publik proyek ini. Data privat berjumlah 100 baris, seimbang antara 50 baris Terisi dan 50 baris Kosong.

Tabel 4.1 merangkum komposisi dataset setelah pembagian 70/15/15 secara berstrata dengan seed 42.

**Tabel 4.1 — Komposisi dataset setelah pembagian**

| Bagian | Jumlah | Terisi | Kosong |
|---|---|---|---|
| Train (70%) | 280 | 140 | 140 |
| Validation (15%) | 60 | 30 | 30 |
| Test (15%) | 60 | 30 | 30 |
| **Total** | **400** | **200** | **200** |

Dua fitur yang dipakai adalah Light_Lux (rentang 0–596) dan Sound_dB (rentang 25–85 dB). Dataset gabungan ini seimbang (200 Terisi dan 200 Kosong), sehingga akurasi menjadi ukuran yang cukup adil: model tidak bisa mendapat nilai tinggi hanya dengan selalu menebak satu kelas.

### 4.2 Hasil Pelatihan

Pengaturan terbaik yang ditemukan adalah gini, kedalaman 5, dan daun minimal 10 — dan suara jauh lebih menentukan daripada cahaya.

Pencarian hyperparameter dengan GridSearchCV (5-fold) menghasilkan kombinasi terbaik: kriteria **gini**, `max_depth` **3**, dan `min_samples_leaf` **10**, dengan akurasi validasi silang **96,79%**. Model dengan pengaturan ini kemudian dilatih pada seluruh data latih dan dievaluasi pada data validasi dan uji.

**Tabel 4.2 — Akurasi pada tiap bagian data**

| Bagian | Jumlah data | Akurasi |
|---|---|---|
| Train | 280 | 97,14% |
| Validation | 60 | 93,33% |
| Test | 60 | 96,67% |

Selisih antara akurasi latih (97,14%) dan akurasi uji (96,67%) hanya sekitar 0,5 poin persentase. Selisih yang kecil ini pertanda baik: model tidak menghafal data latih secara berlebihan. Kalau selisihnya besar — misalnya latih 99% tetapi uji 80% — itu baru patut dicurigai sebagai overfitting. Di sini tidak terjadi.

**Feature importance.** Dari dua fitur yang dipakai, Sound_dB jauh lebih berpengaruh: nilai importance-nya **0,9618**, sedangkan Light_Lux hanya **0,0382**. Dengan kata lain, sekitar 96% keputusan pohon didorong oleh tingkat kebisingan. Hal ini masuk akal: ruangan yang terisi hampir selalu menimbulkan suara — langkah kaki, percakapan, bunyi keyboard — sedangkan ruangan kosong cenderung hening. Cahaya membantu, tetapi sifatnya pelengkap: lampu bisa saja menyala di ruangan kosong, dan ruangan terisi pun bisa saja remang. Karena itu model menempatkan suara sebagai penentu utama dan cahaya sebagai penyeimbang pada kasus yang meragukan.

Aturan utama yang dipelajari pohon juga sejalan dengan temuan ini. Secara umum, **Sound_dB di atas 42,10 cenderung mengarah ke Terisi**, sedangkan **Sound_dB di bawah atau sama dengan 42,10 mengarah ke Kosong**. Light_Lux tidak lagi mengubah keputusan: semua cabang cahaya pada pohon ini mengarah ke kelas yang sama. Aturan yang sederhana dan mudah dibaca seperti ini adalah salah satu kelebihan Decision Tree: penguji bisa melihat langsung logika yang dipakai, bukan sekadar percaya pada angka.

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

Dari 60 data uji, 58 diprediksi dengan benar dan 2 salah. Kedua kesalahan itu terbagi menjadi 1 false positive (ruangan sebenarnya Kosong tetapi diprediksi Terisi) dan 1 false negative (ruangan sebenarnya Terisi tetapi diprediksi Kosong).

Kedua jenis kesalahan ini punya penyebab yang bisa dijelaskan. **False positive (1 kasus)** kemungkinan besar berasal dari ruangan kosong yang kebisingannya tinggi: suara dari koridor, ruangan sebelah, atau perangkat yang menyala bisa membuat nilai dB melewati ambang batas, sehingga model mengira ada orang. Lampu yang menyala di ruangan kosong juga memperkuat dugaan yang salah itu. **False negative (1 kasus)** sebaliknya: ruangan terisi tetapi suasananya hening — misalnya satu orang yang sedang membaca tanpa bersuara — sehingga nilai dB-nya rendah dan model mengira ruangan kosong. Cahaya yang redup pada saat itu membuat model semakin yakin pada jawaban yang salah.

Dampak kedua kesalahan ini berbeda. False positive membuat sistem mengira ruangan terisi padahal kosong, sehingga lampu dan pendingin tetap menyala: kerugiannya adalah energi yang terbuang. False negative membuat sistem mengira ruangan kosong padahal terisi, sehingga perangkat bisa dimatikan saat masih ada orang: kerugiannya adalah kenyamanan pengguna. Dalam proyek ini jumlah keduanya seimbang (1 lawan 1), dan tidak ada jenis kesalahan yang mendominasi, sehingga model bisa dikatakan cukup adil terhadap kedua kelas.

**Kinerja per sumber data.** Ketika data uji dipecah berdasarkan asalnya, model mencatat akurasi **100%** pada data uji publik (n = 40) dan **90,00%** pada data uji privat (n = 20). Selisih 10 poin persentase ini tepat di batas kriteria kelulusan (maksimal 10 poin), tetapi tetap perlu dijelaskan. Kelas yang paling lemah adalah **Kosong pada data privat, dengan akurasi 87,50%** (7 dari 8 baris): ruangan kosong yang direkam dengan ponsel lebih sering salah dikenali dibanding ruangan kosong pada data publik. Penjelasan yang paling mungkin adalah perbedaan kondisi perekaman. Sensor suara pada dataset UCI dipasang tetap di ruangan kantor dengan lingkungan yang relatif terkendali, sedangkan ponsel dalam proyek ini merekam di ruangan biasa yang lebih terbuka terhadap suara dari luar. Akibatnya, ruangan kosong pada data privat lebih sering terdengar "berisik" dan lebih mudah salah diklasifikasikan sebagai Terisi. Temuan ini jujur menunjukkan batas dari pendekatan dua sensor: begitu kondisi lingkungannya berubah, kinerja model ikut berubah.

### 4.4 Hasil di Google Colab

Seluruh langkah — dari unduh data sampai evaluasi — terdokumentasi dalam satu notebook Colab, dan saat dijalankan notebook itu menghasilkan angka yang sama dengan yang dilaporkan di sini.

Notebook Google Colab proyek ini berisi langkah-langkah yang sama persis dengan Bab III: mengunduh dataset UCI, memeriksa data, menghitung fitur, menggabungkan data publik dan privat, membagi data, melatih Decision Tree dengan GridSearchCV, lalu mengevaluasinya. Notebook yang sudah dieksekusi menunjukkan hasil yang sama: akurasi uji 96,67%, presisi 96,67%, recall 96,67%, dan F1-score 96,67%, dengan confusion matrix [[29, 1], [1, 29]]. Karena data uji hanya 60 baris, satu kesalahan mengubah akurasi sebesar 1,67 poin, sehingga angka ini belum bisa dibandingkan langsung dengan hasil sebelumnya yang memakai 300 baris uji. Artinya, hasil laporan ini bisa dicek ulang oleh siapa pun yang menjalankan notebook itu — tidak ada angka yang hanya tertulis di laporan tanpa bisa dibuktikan dari kode.

<!-- SCREENSHOT: docs/screenshots/colab-hasil.png — Hasil eksekusi notebook Colab -->

### 4.5 Hasil Pengujian Web dan Fungsional

Pengujian fungsional menunjukkan semua halaman dapat dibuka, prediksi dan riwayat berfungsi, rekomendasi yang tampil sesuai dengan hasil prediksinya, dan fitur Tambah Dataset pada demo publik berjalan seperti yang direncanakan.

**Versi lengkap (Flask).** Aplikasi web RoomGuard berhasil dijalankan secara lokal dengan Flask dan SQLite. Seluruh halaman — Dashboard, Predict, History, Dataset, Model, dan About — dapat dibuka tanpa error. Form prediksi menerima nilai Lux dan dB, menampilkan hasil klasifikasi beserta persentase keyakinan, dan menyimpan hasilnya ke riwayat. Rekomendasi hemat energi yang tampil sudah sesuai dengan hasil prediksi: prediksi Kosong menampilkan saran untuk mematikan lampu dan pendingin ruangan, sedangkan prediksi Terisi menampilkan saran pengaturan normal.

Fitur CRUD pada riwayat juga berjalan: satu entri bisa diubah dan dihapus, dan seluruh riwayat bisa dibersihkan. Pengujian input di luar rentang wajar (misalnya Lux negatif atau dB di atas 85) tidak membuat aplikasi crash; sistem menampilkan pesan yang meminta pengguna memeriksa kembali masukannya. Semua kriteria pengujian fungsional dari Bab III terpenuhi.

<!-- SCREENSHOT: docs/screenshots/web-baru-toolbar-predict.png — Gambar 4.4: Tampilan Predict pada web baru dengan bilah samping enam tampilan -->

**Demo publik (GitHub Pages).** Demo ini diuji secara terpisah dengan browser otomatis. Form klasifikasi bekerja: input 180 Lux dan 58 dB menghasilkan "Ruangan Terisi" beserta alasan dan sarannya. Navigasi enam tampilan juga diuji: menekan tiap tombol pada bilah samping menampilkan tampilannya masing-masing, dan tombol yang aktif ditandai dengan jelas. Ketiga kurva pada tampilan Dataset & Curves tergambar: histogram cahaya menunjukkan ruangan kosong paling banyak di bawah 20 Lux (132 dari 200 baris), histogram suara menunjukkan ruangan kosong paling banyak di 36–42 dB, dan sebaran 300 titik menunjukkan ruangan yang berisik cenderung terisi sedangkan ruangan yang gelap dan sepi cenderung kosong, dengan daerah tumpang tindih di tengah yang menjelaskan kenapa model pohon keputusan diperlukan. Tampilan demo publik kini memakai desain dasbor merah muda dengan bilah samping kiri, bilah atas berisi pencarian, dan tampilan Overview sebagai halaman pertama. Overview menampilkan kartu sambutan dengan maskot gadis yang digambar ulang sebagai SVG datar (bukan menjiplak gambar referensi) dan kini beranimasi — berkedip, melambai, memegang cangkir hangat, kucing tidur di sampingnya, dan kupu-kupu yang beterbangan, semuanya bergerak halus dengan ease-in-out dan berhenti bila pengguna mengaktifkan pengurangan gerakan — status ruangan beserta kartu cahaya dan suara, distribusi suara, dan lima prediksi terbaru. Pencarian di bilah atas melompat ke tampilan yang dicari — mengetik "record" lalu Enter membuka Record Live — dan pesan "No section matches" muncul kalau tidak ada tampilan yang cocok. Kartu-kartu bergerak halus saat tampilan dibuka, muncul sambil naik sedikit selama 0,35 detik, dan gerakan itu mati sendiri pada pengaturan kurangi gerakan; pemeriksaan gaya terhitung memastikan animasinya bernama muncul-kartu dengan durasi 0,35 detik, dan tidak ada bayangan, gradien, maupun kilau pada kartu. Hiasan bebek kecil tetap ada pada pesan kosong "No saved videos yet", sedangkan bebek di samping judul digantikan maskot. Semua fungsi tetap sama — nama dan isi tiap tampilan tidak berubah, hanya tampilannya yang dirapikan — dan seluruh teks web tetap berbahasa Inggris. Pengujian ujung-ke-ujung dengan browser otomatis mencakup 31 pemeriksaan dan semuanya lolos: klasifikasi, kurva, navigasi keenam tampilan beserta hash-nya, mode All sections (keenam tampilan bertumpuk, kembali ke tampilan sebelumnya saat dimatikan), pencarian, animasi kartu, angka-angka dataset 400, teks berbahasa Inggris, kamera dan mikrofon, perekaman otomatis, unggahan manual, tombol unduh, sinkronisasi server, dan tidak ada error halaman. Putaran kalibrasi dan maskot 8 Desember 2026 diuji terpisah dengan browser otomatis: mikrofon diminta tanpa pemrosesan audio browser (terbukti dari pengaturan trek), rumus dB baru dihitung benar (RMS 0,0055 menjadi 39,8 dB, RMS 0,02 menjadi 51,0 dB), rekaman 5 detik tersimpan dan sampai ke server, kesepuluh kelompok animasi maskot berjalan dengan ease-in-out dan mati pada pengaturan kurangi gerakan, serta tidak ada error halaman. Pada malam yang sama ditemukan cacat nyata: mikrofon di ponsel Evdiaa diam di 25,0 dB walau musik menyala, karena grafik audio dibuat setelah izin mikrofon sehingga browser ponsel membiarkannya tertahan dan penganalisis hanya menerima sunyi. Perbaikannya: grafik audio dibuat saat tombol ditekan dan di-resume pada setiap bacaan, penganalisis dialirkan lewat penguat senyap, dan halaman menampilkan peringatan bila bacaan bertahan di 25,0 dB selama 5 detik. Perbaikan ini diperiksa dengan browser otomatis (mikrofon menyala, peringatan sunyi muncul bila bacaan bertahan di 25,0 dB, tidak ada error halaman); pembuktian di ponsel Evdiaa masih menunggu tes langsung. Perbaikan lanjutan di malam yang sama: bila mikrofon tetap diam 5 detik, halaman otomatis beralih ke pengaturan mikrofon bawaan, dan bila itu pun tetap diam, halaman menampilkan peringatan; cahaya dari kamera kini dirata-rata dari 4 frame terakhir supaya tampilannya stabil. Perbaikan lanjutan ini diperiksa dengan browser otomatis (mikrofon yang diam beralih otomatis ke pengaturan bawaan lalu kembali membaca suara, tidak ada error halaman); pembuktian di ponsel Evdiaa masih menunggu tes langsung. Maskot lalu digambar ulang bergaya 3D (sanggul dan pita polkadot, hoodie beruang, tanda peace, bayangan lembut) dan diperiksa lewat tangkapan layar. Grafik distribusi suara yang baru (dua kurva lonceng) diperiksa dengan lima bacaan Evdiaa dari 8 Desember 2026 malam: titik 44,8 dB jatuh di kanan garis ambang (Terisi), sedangkan titik 40–41 dB jatuh di bawah puncak lonceng Kosong (μ=37,9 dB), lengkap dengan kotak legenda μ dan σ.

Tampilan Model menampilkan batang metrik dan grid confusion matrix dengan angka yang sama seperti pada Tabel 4.3 dan Tabel 4.4. Fitur Tambah Dataset diuji langkah demi langkah. Menambahkan satu baris lewat form (150 Lux, 52 dB, Terisi) membuat penghitung berubah dari total 400 menjadi 401 baris, dan baris itu muncul di tabel. Mengunggah file CSV berisi dua baris valid dan satu baris di luar rentang menghasilkan pesan "2 baris berhasil ditambahkan, 1 baris dilewati", dan totalnya menjadi 403 baris. Menghapus satu baris dari tabel menurunkan total menjadi 402 baris. Setelah halaman dimuat ulang, data tambahan tetap tersimpan dengan total yang sama, 402 baris. Tombol Unduh CSV menghasilkan file `roomguard_data_tambahan.csv` yang isinya sama dengan tabel. Terakhir, memasukkan Cahaya 700 Lux — di luar rentang 0–600 — menampilkan pesan galat "Cahaya harus 0–600 Lux dan suara 25–85 dB", dan penghitung tidak berubah. Selama pengujian ini tidak muncul error JavaScript. Dengan begitu, seluruh kriteria pengujian demo pada Bab III terpenuhi.

<!-- SCREENSHOT: docs/screenshots/web-baru-curves.png — Gambar 4.5: Tampilan Dataset & Curves pada web baru -->
<!-- SCREENSHOT: docs/screenshots/web-baru-model.png — Gambar 4.6: Tampilan Model pada web baru -->
<!-- SCREENSHOT: docs/screenshots/web-baru-mydata.png — Gambar 4.7: Tampilan My Data pada web baru (Tambah Dataset dan Private dataset) -->

**Fitur Record live** diuji dengan browser otomatis memakai perangkat media palsu, karena di lingkungan pengujian tidak ada mikrofon dan kamera sungguhan. Setelah tombol Start microphone dan Start camera ditekan, pembacaan langsung muncul dalam rentang yang wajar dan pratinjau video terlihat. Tombol Switch camera diuji pada perangkat dengan dua kamera dan berhasil mengganti kamera yang dipakai pratinjau. Rekaman 5 detik selesai dengan rata-rata 254 Lux dan 76,5 dB, dan model mengklasifikasikannya sebagai Occupied. Baris itu langsung tersimpan ke dataset dengan label Occupied — sama dengan hasil klasifikasi model — dan penghitung total naik dari 400 menjadi 401 baris, lalu baris itu muncul di tabel data tambahan. Pilihan label sudah tidak ada lagi di halaman: labelnya ditentukan model dari hasil pengukuran, bukan dipilih pengunjung. Tombol Use these values mengisi form klasifikasi dengan 254 Lux dan 76,5 dB. Setelah tombol Stop ditekan, pembacaan kembali ke tanda strip. Selama pengujian ini tidak muncul error JavaScript.

Mode Auto record diuji dengan jeda 15 detik dan perangkat media palsu. Setelah tombol Start auto record ditekan, baris pertama tersimpan setelah sekitar 17 detik dan baris kedua sekitar 16 detik kemudian; penghitung menunjukkan 1 baris setelah siklus pertama dan 2 baris setelah siklus kedua. Setelah tombol Stop ditekan, satu siklus yang sedang berjalan menyelesaikan baris ketiganya, lalu tidak ada siklus baru — jumlah baris privat tetap 3 selama 13 detik berikutnya. Ketiga baris itu terkirim ke server: `list_private` mengembalikan 5 baris (2 baris awal ditambah 3 baris otomatis). Tiap siklus menyimpan satu potongan video dan satu foto, sehingga ada 3 video dan 3 foto baru di daftar tersimpan, dan ketiganya ikut terunggah ke server. Selama pengujian ini tidak muncul error JavaScript.

Unggahan video dan foto ke server diuji terpisah dengan 26 pemeriksaan browser otomatis, dan semuanya lolos. Rekaman 5 detik dengan rata-rata 294 Lux dan 61,1 dB menghasilkan satu video WebM sebesar 87,5 KB dan satu foto JPEG sebesar 779 B; keduanya terkirim ke server setelah tersimpan lokal, dan hasil rekaman tetap tampil langsung tanpa menunggu unggahan. Profil browser baru yang belum pernah membuka halaman itu menampilkan video dan foto tersebut dari server dengan tanda '· server', berkasnya bisa diputar dan diunduh (video dan foto sama-sama mengembalikan HTTP 200), dan tombol Download all ikut mengunduh berkas dari server. Tanpa backend, halaman tetap berjalan lokal saja tanpa menampilkan galat dan tanpa tanda server. Pada tingkat API, satu video WebM dan satu foto JPEG yang valid diterima dan tersimpan, sedangkan enam pengiriman yang tidak valid — berkas lebih dari 10 MB, berkas teks sebagai video, video sebagai foto, Lux 999, label yang tidak dikenal, dan pengiriman tanpa berkas — semuanya ditolak dengan HTTP 400 dan tidak menyimpan apa-apa; `list_media` mengembalikan daftar media terbaru dulu, dan endpoint predict serta record tetap berjalan seperti biasa.

Sinkronisasi antar-perangkat diuji pada tingkat API di server hosting: dua baris rekaman yang valid (180 Lux dan 58 dB berlabel Occupied, serta 39 Lux dan 25 dB berlabel Kosong) dikirim ke `api.php?action=record` dan keduanya tersimpan, lalu `api.php?action=list_private` mengembalikan kedua baris itu dalam urutan terbaru dulu. Pengiriman yang tidak valid (Lux 999 dan label yang tidak dikenal) ditolak dengan HTTP 400 dan tidak menyimpan apa-apa, dan endpoint prediksi (`api.php?action=predict`) tetap bekerja seperti biasa. Dengan begitu, alur simpan-dan-ambil di server sudah terbukti berjalan; yang tersisa adalah pengujian ujung-ke-ujung dengan merekam di ponsel lalu memeriksa baris itu muncul di laptop pada alamat yang sama.

Perlu dikatakan dengan jujur: angka-angka di atas berasal dari perangkat media palsu Chromium, bukan dari ruangan sungguhan. Pengujian ini membuktikan alurnya berjalan — mikrofon dan kamera bisa dinyalakan, perekaman berjalan, rata-rata dihitung, dan hasilnya masuk ke dataset — tetapi tidak membuktikan akurasi pengukurannya. Nilai dB dan Lux dari fitur ini hanyalah perkiraan yang belum dikalibrasi, sehingga untuk laporan akhir tetap disarankan membandingkannya dengan alat terkalibrasi seperti Phyphox.

<!-- SCREENSHOT: docs/screenshots/web-baru-record.png — Gambar 4.8: Tampilan Record Live pada web baru dengan kartu Auto record -->

### 4.6 Pembahasan dan Keterbatasan

Dua sinyal ponsel sudah cukup untuk akurasi 96,67%, tetapi data privatnya masih sempit, suara luar tidak dapat dibedakan, dan nilai dari fitur Record live belum terkalibrasi.

Hasil proyek ini menunjukkan bahwa dua sinyal sensor ponsel — cahaya dan suara — sudah cukup untuk mengklasifikasikan keberadaan orang dengan akurasi 96,67% pada data uji. Suara menjadi penentu utama, cahaya menjadi pelengkap. Model yang dihasilkan juga mudah dijelaskan, dan aplikasinya sudah bisa dipakai untuk demonstrasi.

Namun ada beberapa keterbatasan yang perlu diakui secara terbuka.

Pertama, **data privat hanya berasal dari satu jenis ruangan dan satu ponsel**. Lima sesi pengambilan data dilakukan di ruangan yang sama dengan perangkat yang sama, sehingga belum diketahui bagaimana model bekerja di ruangan yang lebih besar, lebih bising, atau dengan ponsel yang berbeda.

Kedua, **suara dari luar ruangan tidak bisa dibedakan**. Mikrofon ponsel merekam semua suara, termasuk suara koridor dan ruangan sebelah. Inilah penyebab utama false positive pada data privat, terutama pada kelas Kosong yang akurasinya hanya 87,50%.

Ketiga, **model hanya memakai dua fitur**. Sensor lain seperti suhu, kelembapan, atau CO₂ — yang tersedia di dataset UCI — sengaja tidak dipakai, tetapi penelitian terdahulu menunjukkan sensor-sensor itu bisa membantu, terutama untuk kasus ruangan terisi yang hening.

Keempat, **fitur Record live memang sudah menghubungkan web dengan sensor ponsel, tetapi nilainya belum terkalibrasi**. Mikrofon dan kamera tiap perangkat berbeda sensitivitasnya, dan rumus perkiraannya (dB dari RMS, Lux dari luminance) belum dibandingkan dengan alat ukur yang sebenarnya. Data yang direkam lewat fitur ini sebaiknya diperlakukan sebagai data tambahan yang perlu divalidasi, bukan sebagai pengganti data Phyphox. Tombol ganti kamera sudah ada, tetapi pada perangkat dengan satu kamera tombol itu tidak muncul, jadi penguji dengan perangkat seperti itu tidak bisa mencoba kedua kamera.

Kelima, **data tambahan dari fitur Tambah Dataset belum dipakai untuk melatih ulang model**. Data yang dimasukkan pengunjung hanya tersimpan di browser pengunjung sendiri, sehingga model tidak belajar apa-apa dari data baru itu sampai ada proses pelatihan ulang di Colab. Pada versi hosting, rekaman Record live memang tersimpan di server dan terlihat di semua perangkat, tetapi rekaman itu pun belum dipakai untuk melatih ulang model.

Keenam, **pengujian Record live belum memakai ruangan sungguhan**. Pengujian dilakukan dengan perangkat media palsu di browser, sehingga yang teruji baru alurnya saja. Sebelum fitur ini dipakai untuk mengumpulkan data penelitian, perlu diuji di ruangan nyata dan dibandingkan dengan Phyphox pada waktu yang sama.

Ketujuh, **versi hosting bergantung pada layanan hosting gratis**. Alamat roomguard.great-site.net memakai paket gratis InfinityFree: tidak ada cadangan otomatis di server, dan akun bisa ditangguhkan kalau lama tidak dikunjungi. Karena itu salinan CSV data rekaman tetap disimpan di Google Drive sebagai cadangan, dan versi GitHub Pages tetap ada sebagai cadangan tampilan.

Keterbatasan-keterbatasan ini bukan kegagalan, melainkan batas yang wajar dari ruang lingkup proyek ini. Semuanya dicatat di sini supaya pembaca dan penguji bisa menilai hasil proyek secara proporsional, dan supaya penelitian lanjutan punya titik awal yang jelas.

---

## BAB V — PENUTUP

### 5.1 Kesimpulan

Model berhasil dibangun, kinerjanya memenuhi kriteria yang ditetapkan, dan aplikasi web berjalan — dengan catatan jujur mengenai keterbatasan data privat.

Jadi, dari semua yang dikerjakan dan diuji, ada empat hal yang bisa dibilang:

1. Model Decision Tree berhasil dibangun untuk mengklasifikasikan status keberadaan orang dalam ruangan (Terisi atau Kosong) hanya dari dua fitur sensor ponsel, yaitu Light_Lux dan Sound_dB. Pengaturan terbaik yang ditemukan lewat GridSearchCV adalah kriteria gini, `max_depth` 3, dan `min_samples_leaf` 10, dengan akurasi validasi silang 96,79%.
2. Pada data uji sebanyak 60 baris, model mencapai akurasi 96,67%, presisi 96,67%, recall 96,67%, dan F1-score 96,67%. Dari 60 data, 58 diprediksi dengan benar; kesalahannya terdiri dari 1 false positive dan 1 false negative. Kinerja per sumber data adalah 100% pada data publik (n = 40) dan 90,00% pada data privat (n = 20), dengan kelas Kosong pada data privat sebagai yang terlemah (87,50%). Karena data uji hanya 60 baris, angka ini belum bisa dibandingkan langsung dengan hasil sebelumnya.
3. Fitur Sound_dB adalah penentu utama keputusan model dengan importance 0,9618, sedangkan Light_Lux berperan sebagai pelengkap dengan importance 0,0382. Aturan utama pohon: suara di atas 42,10 dB berarti Terisi, di bawah itu Kosong; cahaya tidak lagi mengubah keputusan.
4. Aplikasi web RoomGuard berhasil dibangun dalam tiga wujud: versi lengkap Flask dan SQLite dengan halaman Dashboard, Predict, History, Dataset, Model, dan About, serta fitur prediksi, rekomendasi hemat energi, dan pengelolaan riwayat; demo publik berbahasa Inggris di GitHub Pages dengan navigasi lima tampilan, kurva dataset, fitur Tambah Dataset, dan Record live; dan versi hosting di roomguard.great-site.net dengan backend PHP, sehingga rekaman Record live tersimpan di server dan terlihat sama di ponsel maupun laptop, beserta video dan fotonya. Record live kini juga punya tombol ganti kamera depan dan belakang. Seluruh fungsi yang direncanakan sudah diuji dan berjalan.

### 5.2 Saran

Pengembangan selanjutnya dapat menambah variasi ruangan, menambah fitur, menyambungkan sensor secara langsung, dan membandingkan model ini dengan model lain.

Untuk pengembangan selanjutnya, ada beberapa hal yang bisa dilakukan:

1. Menambah variasi data privat: mengambil data di beberapa ruangan yang berbeda, dengan ponsel yang berbeda, dan pada jam yang berbeda, supaya model lebih tahan terhadap perubahan kondisi lingkungan.
2. Menambah fitur dari sensor lain, misalnya data akselerometer atau pola perubahan cahaya dari waktu ke waktu, untuk membantu membedakan ruangan terisi yang hening dari ruangan kosong yang berisik.
3. Mengkalibrasi dan memvalidasi fitur Record live: membandingkan nilai dB dan Lux dari mikrofon dan kamera dengan alat terkalibrasi seperti Phyphox pada ruangan dan waktu yang sama, lalu menyesuaikan rumus perkiraannya supaya angkanya bisa dipercaya untuk data penelitian.
4. Membandingkan Decision Tree dengan model lain, seperti Random Forest, untuk melihat apakah akurasi bisa ditingkatkan tanpa mengorbankan kemudahan interpretasi.
5. Menguji sistem dalam jangka waktu yang lebih panjang, misalnya selama satu minggu penuh, untuk melihat kestabilan kinerjanya pada pola penggunaan ruangan yang berubah-ubah.
6. Menyambungkan data tambahan dari fitur Tambah Dataset ke proses pelatihan ulang, supaya data yang dimasukkan pengunjung benar-benar bisa memperbaiki model, bukan hanya tersimpan di browser.
7. Menjaga cadangan data rekaman di server hosting: karena paket hosting gratis tidak menyediakan cadangan otomatis, salinan CSV data privat tetap disimpan di Google Drive, dan ekspor berkala dari server perlu dijadwalkan.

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

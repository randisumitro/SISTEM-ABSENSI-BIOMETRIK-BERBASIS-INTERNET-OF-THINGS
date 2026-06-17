# PROPOSAL TUGAS AKHIR

## PERANCANGAN DAN IMPLEMENTASI SISTEM ABSENSI BIOMETRIK BERBASIS INTERNET OF THINGS (IoT) MENGGUNAKAN NODEMCU ESP8266 DAN SENSOR OPTICAL FINGERPRINT UNTUK EFISIENSI PENGELOLAAN ADMINISTRASI KEPOLISIAN SEKTOR (POLSEK)

---

**Disusun oleh:**

[NAMA LENGKAP MAHASISWA]

NIM : [XXXXXXXXXX]

**PROGRAM STUDI MANAJEMEN INFORMATIKA**

**AKADEMI MANAJEMEN INFORMATIKA DAN KOMPUTER**

**AMIK POLIBISNIS**

**PERDAGANGAN, 2026**

---

<!-- INSTRUKSI PENEMPATAN GAMBAR COVER:
File: proposal_images/cover_proposal.png
Format: Kertas A4, margin kiri 4cm untuk jilid
Font: Times New Roman 14pt Bold (judul), 12pt (lainnya)
Logo AMIK Polibisnis: 5cm x 5cm di bagian atas
-->

---

# HALAMAN JUDUL

## PERANCANGAN DAN IMPLEMENTASI SISTEM ABSENSI BIOMETRIK BERBASIS INTERNET OF THINGS (IoT) MENGGUNAKAN NODEMCU ESP8266 DAN SENSOR OPTICAL FINGERPRINT UNTUK EFISIENSI PENGELOLAAN ADMINISTRASI KEPOLISIAN SEKTOR (POLSEK)

**PROPOSAL TUGAS AKHIR**

Diajukan untuk Memenuhi Syarat Menyelesaikan Pendidikan Program Diploma III

**Disusun oleh:**

[NAMA LENGKAP MAHASISWA]

NIM : [XXXXXXXXXX]

**PROGRAM STUDI MANAJEMEN INFORMATIKA**

**AKADEMI MANAJEMEN INFORMATIKA DAN KOMPUTER**

**AMIK POLIBISNIS**

**PERDAGANGAN, 2026**

---

# LEMBAR PERSETUJUAN

**LEMBAR PERSETUJUAN**

Yang bertanda tangan di bawah ini, dosen pembimbing penulisan Proposal Tugas Akhir, dan Ketua Program Studi menyatakan bahwa Proposal Tugas Akhir dari:

[NAMA LENGKAP MAHASISWA]

NIM : [XXXXXXXXXX]

Dengan Judul:

**PERANCANGAN DAN IMPLEMENTASI SISTEM ABSENSI BIOMETRIK BERBASIS INTERNET OF THINGS (IoT) MENGGUNAKAN NODEMCU ESP8266 DAN SENSOR OPTICAL FINGERPRINT UNTUK EFISIENSI PENGELOLAAN ADMINISTRASI KEPOLISIAN SEKTOR (POLSEK)**

Telah diperiksa dan dinyatakan selesai, serta dapat diajukan dalam Seminar Proposal (Sempro).

Perdagangan, [Tanggal] [Bulan] 2026

**Disetujui oleh:**

Dosen Pembimbing I

________________________

[Nama Dosen Pembimbing I]

NIDN. [XXXXXXXXXXXX]

Dosen Pembimbing II

________________________

[Nama Dosen Pembimbing II]

NIDN. [XXXXXXXXXXXX]

Ketua Program Studi Manajemen Informatika

________________________

[Nama Ketua Program Studi]

NIDN. [XXXXXXXXXXXX]

---

# LEMBAR PENGESAHAN

**LEMBAR PENGESAHAN**

Yang bertanda tangan di bawah ini, Tim Penguji, dan Direktur AMIK Polibisnis menyatakan bahwa Proposal Tugas Akhir dari:

[NAMA LENGKAP MAHASISWA]

NIM : [XXXXXXXXXX]

Dengan judul:

**PERANCANGAN DAN IMPLEMENTASI SISTEM ABSENSI BIOMETRIK BERBASIS INTERNET OF THINGS (IoT) MENGGUNAKAN NODEMCU ESP8266 DAN SENSOR OPTICAL FINGERPRINT UNTUK EFISIENSI PENGELOLAAN ADMINISTRASI KEPOLISIAN SEKTOR (POLSEK)**

Telah selesai diujikan dan dinyatakan **LULUS** dalam Seminar Proposal (Sempro) Akademi Manajemen Informatika dan Komputer Polibisnis.

Perdagangan, [Tanggal] [Bulan] 2026

**Tim Penguji:**

Penguji I

________________________

[Nama Penguji I]

NIDN. [XXXXXXXXXXXX]

Penguji II

________________________

[Nama Penguji II]

NIDN. [XXXXXXXXXXXX]

**Disahkan oleh:**

Direktur AMIK Polibisnis

________________________

[Nama Direktur]

NIDN. [XXXXXXXXXXXX]

---

# PERNYATAAN ORISINALITAS

**PERNYATAAN ORISINALITAS**

Saya yang bertanda tangan di bawah ini:

Nama : [NAMA LENGKAP MAHASISWA]

NIM : [XXXXXXXXXX]

Program Studi : Manajemen Informatika

Menyatakan bahwa:

1. Sesungguhnya proposal tugas akhir yang saya susun merupakan hasil karya tulis saya sendiri. Adapun bagian-bagian tertentu dalam proposal tugas akhir yang saya peroleh dari hasil karya tulis orang lain, telah saya tuliskan sumbernya dengan jelas, sesuai dengan kaidah penulisan ilmiah.

2. Jika dalam pembuatan proposal tugas akhir ini baik pembuatan program secara keseluruhan terbukti dibuatkan oleh orang lain, maka saya bersedia menerima sanksi akademik yang diberikan, berupa:
   a. Pembatalan proposal tugas akhir dan mengulang penelitian serta mengajukan judul yang baru
   b. Pencabutan ijazah yang telah saya terima dan ijazah tersebut dinyatakan tidak sah

Demikian surat pernyataan ini saya buat dengan sesungguhnya tanpa ada paksaan dari pihak manapun.

Perdagangan, [Tanggal] [Bulan] 2026

Saya yang menyatakan,

[Materai Rp 10.000]

________________________

[Nama Lengkap Mahasiswa]

NIM : [XXXXXXXXXX]

---

# KATA PENGANTAR

**KATA PENGANTAR**

Puji dan syukur kepada Tuhan Yang Maha Esa atas kasih-Nya yang telah memberikan pengetahuan, pengalaman, kekuatan, dan kesempatan kepada penulis, sehingga mampu menyelesaikan proposal tugas akhir ini. Proposal yang berjudul "Perancangan dan Implementasi Sistem Absensi Biometrik Berbasis Internet of Things (IoT) Menggunakan NodeMCU ESP8266 dan Sensor Optical Fingerprint untuk Efisiensi Pengelolaan Administrasi Kepolisian Sektor (Polsek)" ini dimaksudkan sebagai salah satu syarat untuk menyelesaikan pendidikan program Diploma III AMIK Polibisnis.

Dalam proses penyusunan proposal tugas akhir ini, penulis telah banyak mendapat bimbingan, arahan, serta bantuan dari berbagai pihak. Oleh karena itu, sudah selayaknya penulis menyampaikan terima kasih yang sebesar-besarnya kepada:

1. Bapak/Ibu [Nama Ketua Yayasan], selaku Ketua Yayasan Pendidikan [Nama Yayasan]
2. Ibu [Nama Direktur], SE., M.Kom., selaku Direktur AMIK Polibisnis
3. Bapak/Ibu [Nama Ketua Prodi], M.Kom., selaku Ketua Program Studi Manajemen Informatika AMIK Polibisnis
4. Bapak/Ibu [Nama Dosen Pembimbing I], M.Kom., selaku Dosen Pembimbing I proposal tugas akhir
5. Bapak/Ibu [Nama Dosen Pembimbing II], M.Kom., selaku Dosen Pembimbing II proposal tugas akhir
6. Seluruh dosen Program Studi Manajemen Informatika, AMIK Polibisnis
7. Kapolsek [Nama Polsek] beserta seluruh jajaran personel yang telah berkenan memberikan data dan informasi untuk penelitian ini
8. Kedua orang tua dan keluarga yang selalu memberikan dukungan moral dan material
9. Seluruh civitas akademik AMIK Polibisnis

Proposal tugas akhir ini merupakan hasil karya penulis sendiri dan bukan merupakan plagiat. Meskipun penulis telah berusaha dengan maksimal, penulis menyadari masih terdapat berbagai kekurangan dan kesalahan. Oleh karena itu, kritik dan saran yang membangun sangat penulis harapkan untuk perbaikan di masa mendatang.

Akhir kata, penulis menyerahkan segala hasil usaha ini kepada Allah SWT, Tuhan Yang Maha Esa, semoga proposal tugas akhir ini dapat diterima serta memberikan manfaat bagi siapa pun yang membacanya.

Perdagangan, [Bulan] 2026

Penulis,

________________________

[Nama Lengkap Mahasiswa]

NIM : [XXXXXXXXXX]

---

# ABSTRAK

**ABSTRAK**

[NAMA LENGKAP MAHASISWA] ([XXXXXXXXXX]), Program Studi Manajemen Informatika, Akademi Manajemen Informatika dan Komputer Polibisnis, Perancangan dan Implementasi Sistem Absensi Biometrik Berbasis Internet of Things (IoT) Menggunakan NodeMCU ESP8266 dan Sensor Optical Fingerprint untuk Efisiensi Pengelolaan Administrasi Kepolisian Sektor (Polsek).

Penelitian ini bertujuan untuk merancang dan mengimplementasikan sistem absensi biometrik berbasis Internet of Things (IoT) menggunakan NodeMCU ESP8266 dan sensor sidik jari optical untuk meningkatkan efisiensi, akurasi, dan accountability dalam pengelolaan absensi personel di Kepolisian Sektor (Polsek). Sistem absensi manual yang selama ini digunakan rentan terhadap kecurangan seperti proxy attendance, tidak memiliki kemampuan monitoring real-time, serta membutuhkan waktu yang lama untuk proses rekap dan generate laporan. Penelitian ini menggunakan metode pengembangan sistem Waterfall yang meliputi analisis kebutuhan, perancangan sistem, implementasi, dan pengujian. Perancangan sistem meliputi arsitektur three-tier (physical layer, middleware layer, application layer), Entity Relationship Diagram (ERD), Data Flow Diagram (DFD), Use Case Diagram, Activity Diagram, dan Sequence Diagram. Implementasi hardware menggunakan NodeMCU ESP8266 sebagai mikrokontroler, sensor sidik jari optical R307/AS608 untuk autentikasi biometrik, dan OLED display SSD1306 untuk antarmuka visual. Implementasi software menggunakan PHP, MySQL, dan HTML/CSS/JavaScript dengan fitur autentikasi session-based, manajemen personel (CRUD), monitoring absensi real-time, sistem audit trail (system logs, device logs, API logs), dashboard analytics dengan Chart.js, serta export laporan Excel dan PDF. Hasil yang diharapkan dari penelitian ini adalah sebuah sistem absensi biometrik IoT yang mampu mengurangi kecurangan administrasi, meningkatkan efisiensi pengelolaan data absensi, menyediakan monitoring real-time, serta menghasilkan laporan dan analytics untuk evaluasi kinerja personel secara objektif dan berbasis data.

**Kata Kunci:** absensi biometrik; Internet of Things; NodeMCU ESP8266; sensor sidik jari; REST API; sistem informasi; PHP; MySQL

---

# ABSTRACT

**ABSTRACT**

[NAMA LENGKAP MAHASISWA] ([XXXXXXXXXX]), Study Program of Management Informatics, Akademi Manajemen Informatika dan Komputer Polibisnis, Design and Implementation of Biometric Attendance System Based on Internet of Things (IoT) Using NodeMCU ESP8266 and Optical Fingerprint Sensor for Efficiency of Administrative Management at Police Sector Office (Polsek).

This research aims to design and implement a biometric attendance system based on Internet of Things (IoT) using NodeMCU ESP8266 and optical fingerprint sensor to improve efficiency, accuracy, and accountability in the management of personnel attendance at Police Sector Office (Polsek). The manual attendance system currently used is vulnerable to fraud such as proxy attendance, lacks real-time monitoring capabilities, and requires a long time for recap and report generation processes. This research uses the Waterfall system development method which includes requirements analysis, system design, implementation, and testing. System design includes three-tier architecture (physical layer, middleware layer, application layer), Entity Relationship Diagram (ERD), Data Flow Diagram (DFD), Use Case Diagram, Activity Diagram, and Sequence Diagram. Hardware implementation uses NodeMCU ESP8266 as microcontroller, optical fingerprint sensor R307/AS608 for biometric authentication, and OLED display SSD1306 for visual interface. Software implementation uses PHP, MySQL, and HTML/CSS/JavaScript with session-based authentication features, personnel management (CRUD), real-time attendance monitoring, audit trail system (system logs, device logs, API logs), analytics dashboard with Chart.js, and Excel and PDF report export. The expected result of this research is a biometric IoT attendance system that is able to reduce administrative fraud, increase data management efficiency, provide real-time monitoring, and generate reports and analytics for objective personnel performance evaluation based on data.

**Keywords:** biometric attendance; Internet of Things; NodeMCU ESP8266; fingerprint sensor; REST API; information system; PHP; MySQL

---

# DAFTAR ISI

- **HALAMAN JUDUL** .............................................................................................................. i
- **LEMBAR PERSETUJUAN** ................................................................................................. ii
- **LEMBAR PENGESAHAN** .................................................................................................. iii
- **PERNYATAAN ORISINALITAS** ..................................................................................... iv
- **KATA PENGANTAR** ........................................................................................................ v
- **ABSTRAK** .......................................................................................................................... vi
- **ABSTRACT** ........................................................................................................................ vii
- **DAFTAR ISI** ......................................................................................................................... viii
- **DAFTAR GAMBAR** ........................................................................................................... ix
- **DAFTAR TABEL** ............................................................................................................... x

**BAB I PENDAHULUAN** ....................................................................................................... 1
1.1 Latar Belakang Masalah ...................................................................................................... 1
1.2 Identifikasi Masalah ............................................................................................................. 6
1.3 Batasan Masalah ................................................................................................................ 7
1.4 Rumusan Masalah .............................................................................................................. 8
1.5 Tujuan Penelitian ............................................................................................................... 9
1.6 Manfaat Penelitian ............................................................................................................. 10
1.7 Sistematika Penulisan ....................................................................................................... 12

**BAB II TINJAUAN PUSTAKA** ........................................................................................... 14
2.1 Sistem Informasi .................................................................................................................. 14
2.2 Internet of Things (IoT) .................................................................................................... 16
2.3 Teknologi Biometrik dan Sidik Jari .................................................................................. 18
2.4 Mikrokontroler ESP8266 dan NodeMCU ......................................................................... 21
2.5 Sensor Sidik Jari Optical R307/AS608 ........................................................................... 23
2.6 REST API dan Protokol HTTP .......................................................................................... 25
2.7 Sistem Basis Data MySQL/MariaDB ................................................................................ 27
2.8 Penelitian Terdahulu ........................................................................................................... 28
2.9 Kerangka Pemikiran ........................................................................................................... 32
2.10 Hipotesis ......................................................................................................................... 34

**BAB III METODOLOGI PENELITIAN** ............................................................................. 35
3.1 Model Pengembangan Sistem .............................................................................................. 35
3.2 Analisis Kebutuhan Sistem .................................................................................................. 36
3.3 Perancangan Sistem ........................................................................................................... 42
3.4 Perancangan Basis Data ....................................................................................................... 60
3.5 Perancangan Antarmuka .................................................................................................... 63
3.6 Rencana Pengujian Sistem ................................................................................................. 66
3.7 Jadwal Pelaksanaan Penelitian .............................................................................................. 70

**DAFTAR PUSTAKA** ............................................................................................................ 72

**LAMPIRAN**
- Lampiran 1 Daftar Komponen Hardware
- Lampiran 2 Perangkat Lunak yang Digunakan
- Lampiran 3 Konfigurasi Koneksi Hardware
- Lampiran 4 Struktur Folder Project

---

# DAFTAR GAMBAR

| No | Nama Gambar | Halaman |
|----|-------------|---------|
| Gambar 2.1 | Kerangka Pemikiran Penelitian | 33 |
| Gambar 2.2 | Arsitektur Sistem Three-Tier | 43 |
| Gambar 2.3 | Diagram Use Case Sistem Absensi Biometrik | 46 |
| Gambar 2.4 | Entity Relationship Diagram (ERD) | 49 |
| Gambar 2.5 | Data Flow Diagram Level 0 (Context Diagram) | 52 |
| Gambar 2.6 | Data Flow Diagram Level 1 (Decomposition) | 53 |
| Gambar 2.7 | Diagram Aktivitas Proses Absensi | 55 |
| Gambar 2.8 | Diagram Aktivitas Proses Enrollment | 56 |
| Gambar 2.9 | Diagram Sekuens Proses Check-in | 58 |
| Gambar 2.10 | Diagram Sekuens Proses Enrollment | 59 |

---

# DAFTAR TABEL

| No | Nama Tabel | Halaman |
|----|------------|---------|
| Tabel 2.1 | Daftar Kebutuhan Fungsional Sistem | 37-38 |
| Tabel 2.2 | Daftar Kebutuhan Non-Fungsional Sistem | 40-41 |
| Tabel 2.3 | Struktur Tabel Users | 60 |
| Tabel 2.4 | Struktur Tabel Attendance | 61 |
| Tabel 2.5 | Struktur Tabel System Logs | 61 |
| Tabel 2.6 | Struktur Tabel Device Logs | 62 |
| Tabel 2.7 | Struktur Tabel API Logs | 62 |
| Tabel 2.8 | Rencana Unit Testing | 66-67 |
| Tabel 2.9 | Rencana Integration Testing | 68 |
| Tabel 2.10 | Rencana System Testing | 68-69 |
| Tabel 2.11 | Rencana User Acceptance Testing (UAT) | 69 |
| Tabel 2.12 | Jadwal Pelaksanaan Penelitian | 70 |

---

# BAB I
# PENDAHULUAN

## 1.1 Latar Belakang Masalah

Perkembangan teknologi informasi dan komunikasi yang begitu pesat telah membawa transformasi signifikan dalam berbagai aspek kehidupan manusia, termasuk di sektor pemerintahan dan keamanan. Kepolisian Republik Indonesia sebagai salah satu lembaga penegak hukum utama terus berupaya melakukan modernisasi dan peningkatan kualitas pelayanan publik melalui penerapan teknologi informasi yang tepat guna. Berbagai inisiatif e-government dan smart policing telah diluncurkan guna meningkatkan efisiensi operasional serta transparansi dalam penyelenggaraan tugas kepolisian.

Di tingkat operasional lapangan, Kepolisian Sektor atau Polsek merupakan unit terdepan pelayanan kepolisian yang berada di wilayah kecamatan. Sebagai garda terdepan yang berinteraksi langsung dengan masyarakat, Polsek memiliki tanggung jawab besar dalam menangani berbagai permasalahan keamanan, mulai dari patroli rutin, penanganan kecelakaan, mediasi konflik sosial, hingga penanganan keadaan darurat. Dalam menjalankan fungsi-fungsi tersebut, ketersediaan personel yang terjadwal dengan baik menjadi faktor krusial yang menentukan keberhasilan operasional Polsek.

Namun demikian, pengamatan yang dilakukan peneliti di beberapa Polsek menunjukkan bahwa sistem pengelolaan absensi personel masih mengandalkan metode konvensional berupa buku agenda atau formulir tanda tangan manual. Metode tradisional ini, meskipun sederhana, memiliki berbagai kelemahan mendasar yang berpotensi mengurangi efektivitas administrasi dan manajemen personel.

Pertama, sistem absensi manual memiliki keterbatasan dalam aspek temporal dan spasial. Personel yang sedang melaksanakan tugas patroli di lapangan, menangani kejadian di lokasi kejadian, atau berada dalam perjalanan dinas tidak dapat melakukan absensi secara real-time karena harus kembali ke kantor untuk menandatangani buku absensi. Keterbatasan ini menciptakan celah administrasi yang signifikan, di mana data kehadiran tidak mencerminkan keberadaan aktual personel yang sedang bertugas di luar kantor. Akibatnya, evaluasi kinerja dan kedisiplinan personel menjadi kurang akurat dan objektif.

Kedua, rentang kecurangan dan manipulasi data merupakan ancaman serius dalam sistem manual. Praktik tanda tangan palsu oleh pihak lain atas nama personel yang tidak hadir, pengisian absensi untuk jam-jam yang berbeda tanpa kehadiran fisik, serta modifikasi data pasca-facto sulit untuk dideteksi dan diverifikasi dalam sistem konvensional. Kurangnya mekanisme autentikasi yang kuat membuat sistem absensi manual rentan terhadap berbagai bentuk kecurangan administrasi.

Ketiga, inefisiensi pengolahan data administratif menjadi beban kerja yang signifikan bagi petugas administrasi. Setiap akhir bulan, petugas harus menghabiskan waktu berjam-jam untuk merekap manual data absensi dari buku agenda, menghitung jumlah kehadiran, memverifikasi keterlambatan, dan menyusun laporan periodik. Proses manual ini tidak hanya memakan waktu dan tenaga, tetapi juga sangat rentan terhadap kesalahan human error yang dapat berimplikasi pada ketidakakuratan laporan kehadiran.

Keempat, kurangnya transparansi dan kemampuan monitoring real-time menghambat Kapolsek dalam melaksanakan fungsi supervisi yang efektif. Dalam sistem manual, informasi mengenai kehadiran personel hanya tersedia dalam format hardcopy yang statis, sehingga Kapolsek tidak memiliki visibilitas real-time terhadap status kehadiran personel di lapangan. Keterlambatan informasi ini menghambat pengambilan keputusan strategis yang tepat waktu.

Kelima, aspek accountability dan audit trail dalam sistem manual sangat lemah. Ketika terjadi perselisihan atau kebutuhan investigasi terkait data kehadiran, sulit untuk melakukan verifikasi independen atau melacak history perubahan data karena tidak ada sistem logging yang otomatis. Kelemahan ini mengurangi tingkat akuntabilitas dalam pengelolaan administrasi personel.

Menyikapi berbagai permasalahan tersebut, perkembangan teknologi Internet of Things (IoT) dan sistem biometrik menawarkan solusi yang menjanjikan. Internet of Things dapat didefinisikan sebagai paradigma teknologi di mana objek-objek fisik dilengkapi dengan kemampuan sensing, processing, dan komunikasi untuk terhubung ke jaringan internet [1]. Teknologi biometrik, khususnya sistem identifikasi berbasis sidik jari, menawarkan metode autentikasi yang inheren dan unik untuk setiap individu.

Integrasi antara teknologi IoT dan biometrik menghasilkan beberapa keunggulan komparatif: autentikasi berbasis sidik jari menghilangkan risiko proxy attendance; konektivitas real-time melalui jaringan WiFi memungkinkan data absensi langsung tersinkronisasi dengan server pusat; otomatisasi proses absensi mengurangi beban kerja administrasi; serta kemampuan logging dan audit trail yang otomatis meningkatkan accountability dan transparansi.

Dalam implementasi hardware, platform NodeMCU ESP8266 dengan modul WiFi built-in menawarkan solusi yang ekonomis namun powerful untuk aplikasi IoT. Dengan kemampuan processing yang memadai dan konektivitas WiFi 802.11 b/g/n, ESP8266 dapat terintegrasi dengan infrastruktur jaringan existing di Polsek [2]. Sensor sidik jari optical seperti R307 atau AS608 telah teruji dalam berbagai aplikasi access control dengan resolusi 500 DPI yang memenuhi standar FBI untuk aplikasi biometrik professional [3].

Pada sisi software, arsitektur client-server dengan web application berbasis PHP dan MySQL/MariaDB menawarkan fleksibilitas dan kemudahan deployment. PHP sebagai server-side scripting language yang mature memungkinkan pengembangan fitur-fitur kompleks seperti autentikasi session-based, CRUD operations, export laporan ke Excel dan PDF, serta visualisasi data menggunakan library JavaScript seperti Chart.js [4].

Berdasarkan pertimbangan-pertimbangan di atas, penelitian ini bertujuan untuk mengembangkan sistem absensi biometrik berbasis IoT yang mengintegrasikan NodeMCU ESP8266 dengan sensor sidik jari optical dan web application berbasis PHP-MySQL. Sistem ini dirancang untuk menjawab permasalahan administrasi personel di Polsek dengan menyediakan solusi yang akurat, real-time, terotomatisasi, dan teraudit.

## 1.2 Identifikasi Masalah

Berdasarkan paparan latar belakang yang telah diuraikan, identifikasi masalah dalam penelitian ini adalah sebagai berikut:

1. Sistem absensi manual yang masih digunakan di Polsek rentan terhadap manipulasi data dan praktik kecurangan administrasi seperti proxy attendance dan tanda tangan palsu, sehingga mengurangi kevalidan dan integritas data kehadiran personel sebagai dasar evaluasi kinerja.

2. Tidak adanya sistem monitoring kehadiran personel secara real-time menghambat Kapolsek dalam melakukan fungsi supervisi efektif dan pengambilan keputusan operasional yang tepat waktu, terutama dalam situasi keadaan darurat yang memerlukan respon cepat.

3. Proses rekap absensi manual yang dilakukan pada akhir periode memakan waktu dan sumber daya administrasi yang signifikan, serta sangat rentan terhadap kesalahan pengolahan data (human error) yang dapat berimplikasi pada ketidakakuratan laporan.

4. Kurangnya sistem audit trail yang dapat melacak dan merekam aktivitas administrasi, perubahan data, serta history operasional sistem, sehingga mengurangi tingkat accountability dan transparency dalam pengelolaan data absensi.

5. Tidak adanya kemampuan analytics dan visualisasi data untuk menganalisis pola kehadiran, tren kedisiplinan, serta kinerja personel secara kuantitatif, yang dibutuhkan untuk perencanaan sumber daya manusia yang berbasis data.

## 1.3 Batasan Masalah

Agar penelitian ini dapat terfokus, terukur, dan dapat diselesaikan dalam batasan waktu serta sumber daya yang tersedia, maka ruang lingkup masalah dalam penelitian ini dibatasi sebagai berikut:

1. Sistem absensi difokuskan pada penggunaan teknologi biometrik sidik jari sebagai metode autentikasi utama, dengan kapasitas maksimal 127 template sidik jari yang dapat disimpan pada sensor optical R307/AS608.

2. Implementasi hardware menggunakan NodeMCU ESP8266 development kit sebagai mikrokontroler utama, sensor sidik jari optical tipe R307 atau kompatibel (AS608), dan display OLED 0.96 inch SSD1306 dengan interface I2C untuk antarmuka visual pada device.

3. Sistem beroperasi pada jaringan WiFi lokal (LAN) dengan protokol komunikasi HTTP REST API antara device IoT dan server web. Implementasi HTTPS dan cloud deployment tidak termasuk dalam cakupan penelitian ini.

4. Web application dibangun menggunakan bahasa pemrograman PHP versi 7.4 atau lebih tinggi, dengan basis data MySQL/MariaDB 10.4 atau lebih tinggi, running pada local server environment XAMPP.

5. Cakupan pengguna sistem terbatas pada administrator (Kapolsek atau petugas administrasi yang ditunjuk) dan personel Polsek sebagai end-user yang melakukan absensi.

6. Fitur analisis difokuskan pada statistik deskriptif kehadiran harian, mingguan, dan bulanan, serta visualisasi performa individual personel.

7. Penelitian dilakukan di satu lokasi Polsek sebagai studi kasus, dengan personel sebagai subjek pengujian sistem.

## 1.4 Rumusan Masalah

Berdasarkan latar belakang dan identifikasi masalah yang telah diuraikan, rumusan masalah dalam penelitian ini adalah:

"Bagaimana merancang dan mengimplementasikan sistem absensi biometrik berbasis Internet of Things (IoT) menggunakan NodeMCU ESP8266 dan sensor sidik jari optical yang dapat meningkatkan efisiensi, akurasi, accountability, dan kemampuan analisis dalam pengelolaan absensi personel di Kepolisian Sektor (Polsek)?"

## 1.5 Tujuan Penelitian

Tujuan dalam penulisan Tugas Akhir ini adalah memberikan pemahaman terhadap kemampuan penulis dalam berpikir secara logis dan ilmiah dalam menguraikan dan membahas suatu permasalahan serta dapat menuangkan secara sistematis dan terstruktur. Tujuan penelitian ini secara umum dan khusus adalah sebagai berikut:

### 1.5.1 Tujuan Umum

Mengembangkan sistem absensi biometrik berbasis Internet of Things (IoT) yang terintegrasi dengan web application untuk meningkatkan efisiensi, akurasi, dan accountability pengelolaan absensi personel di Kepolisian Sektor (Polsek).

### 1.5.2 Tujuan Khusus

1. Merancang arsitektur sistem absensi biometrik end-to-end yang meliputi physical layer (NodeMCU ESP8266, sensor sidik jari R307/AS608, OLED display), communication layer (WiFi dan REST API), serta application layer (web-based management system).

2. Mengimplementasikan web application dengan fitur-fitur lengkap meliputi: autentikasi session-based, manajemen personel (CRUD operations), monitoring absensi real-time dengan filter dan pagination, sistem audit trail dengan logging komprehensif, dashboard analytics dengan visualisasi data menggunakan Chart.js, serta kemampuan export laporan otomatis dalam format Excel dan PDF.

3. Mengembangkan dan mengimplementasikan REST API endpoint pada file `getdata.php` yang menangani komunikasi antara device IoT dan server, meliputi: request untuk enrollment fingerprint ID, konfirmasi successful enrollment, pengecekan delete request, serta processing attendance (check-in dan check-out).

4. Mengimplementasikan sistem audit trail dengan tiga kategori log: system logs untuk mencatat aktivitas administrasi (login, logout, CRUD operations), device logs untuk merekam aktivitas dari device IoT (scan, enroll, check-in/out), dan API logs untuk debugging dan performance monitoring.

5. Melakukan pengujian sistem secara komprehensif untuk mengukur parameter performa (response time, accuracy), keamanan (SQL injection prevention, XSS protection), serta kegunaan (usability testing dengan end-user).

## 1.6 Manfaat Penelitian

Manfaat dari hasil penelitian yang ditinjau dari pengembangan ilmu secara teoritis maupun praktis bagi kepentingan lembaga pendidikan (AMIK Polibisnis), pelaksana proyek, perusahaan, masyarakat, dan lainnya adalah sebagai berikut:

### 1.6.1 Manfaat Teoritis

1. Memberikan kontribusi pada pengembangan ilmu pengetahuan di bidang sistem informasi dan teknologi, khususnya integrasi Internet of Things dengan sistem biometrik dalam konteks administrasi keamanan dan governance.

2. Menjadi referensi dan literatur penelitian berikutnya dalam pengembangan sistem absensi cerdas menggunakan teknologi embedded system, web application, dan data analytics.

3. Mengaplikasikan dan memvalidasi teori-teori sistem informasi manajemen, arsitektur IoT, protokol komunikasi REST API, prinsip keamanan biometrik, serta metodologi pengembangan sistem dalam implementasi nyata.

4. Menghasilkan framework atau blueprint pengembangan sistem absensi IoT yang dapat diadopsi, dikembangkan, atau direplikasi oleh peneliti, praktisi, dan developer lain dalam konteks yang serupa.

### 1.6.2 Manfaat Praktis

**Bagi Institusi Polsek:**

1. Meningkatkan akurasi dan integritas data absensi personel melalui implementasi autentikasi biometrik sidik jari yang unik untuk setiap individu dan tidak dapat dipindahtangankan atau dipalsukan.

2. Memudahkan Kapolsek dan petugas administrasi dalam memantau kehadiran personel secara real-time melalui dashboard monitoring yang selalu up-to-date, sehingga meningkatkan kapabilitas supervisi dan pengambilan keputusan operasional.

3. Mengurangi signifikan beban kerja administrasi dengan otomatisasi proses pencatatan, rekap, dan generate laporan absensi.

4. Menyediakan sistem audit trail yang komprehensif untuk keperluan accountability, investigasi, dan compliance.

5. Mendapatkan kemampuan analytics dan business intelligence untuk menganalisis pola kehadiran dan mengoptimalkan perencanaan sumber daya manusia berbasis data.

**Bagi Personel Polsek:**

1. Kemudahan dan kecepatan dalam melakukan absensi dengan hanya menempelkan jari pada sensor.
2. Transparansi data kehadiran yang dapat diakses untuk pengecekan mandiri.
3. Kejelasan status absensi yang ditampilkan real-time pada OLED display di device.

**Bagi Peneliti:**

1. Memperoleh pengalaman praktis yang berharga dalam pengembangan sistem embedded dan web application.
2. Membangun portfolio project IoT yang relevan dengan kebutuhan industri dan pemerintahan.

## 1.7 Sistematika Penulisan

Untuk memberikan gambaran yang jelas mengenai struktur dan alur pembahasan, proposal tugas akhir ini disusun secara sistematis dalam beberapa bab sebagai berikut:

**BAB I PENDAHULUAN**
Bab ini berisi latar belakang masalah yang mendalam mengenai kelemahan sistem absensi manual di Polsek, identifikasi masalah yang komprehensif, rumusan masalah yang fokus, batasan masalah yang jelas, tujuan penelitian (umum dan khusus), manfaat penelitian (teoritis dan praktis), serta sistematika penulisan proposal.

**BAB II TINJAUAN PUSTAKA**
Bab ini memaparkan landasan teori-teori fundamental yang mendukung penelitian, meliputi: sistem informasi manajemen, Internet of Things dan arsitekturnya, sistem biometrik dan teknologi sidik jari, mikrokontroler ESP8266 dan NodeMCU, sensor sidik jari optical, protokol komunikasi REST API, serta sistem manajemen basis data MySQL. Bab ini juga menguraikan penelitian-penelitian terdahulu yang relevan, kerangka pemikiran penelitian, serta hipotesis penelitian.

**BAB III METODOLOGI PENELITIAN**
Bab ini berisi deskripsi detail mengenai model pengembangan sistem yang digunakan (Waterfall), analisis kebutuhan sistem yang komprehensif (fungsional dan non-fungsional), perancangan sistem secara lengkap meliputi arsitektur sistem, use case, ERD, DFD, diagram aktivitas, dan diagram sekuens. Bab ini juga menguraikan perancangan basis data, perancangan antarmuka (device dan web), rencana pengujian sistem (unit testing, integration testing, system testing, UAT), serta jadwal pelaksanaan penelitian.

---

# BAB II
# TINJAUAN PUSTAKA

## 2.1 Sistem Informasi

Sistem informasi manajemen (Management Information System/MIS) merupakan bidang disiplin ilmu yang mempelajari penerapan teknologi informasi dalam konteks organisasi untuk mendukung proses pengambilan keputusan, koordinasi, analisis, serta visualisasi informasi. Menurut Turban dan Aronson [5], sistem informasi manajemen didefinisikan sebagai sistem terintegrasi yang menyediakan informasi untuk mendukung operasi, manajemen, dan fungsi pengambilan keputusan dalam suatu organisasi.

Laudon dan Laudon [4] mengemukakan bahwa sistem informasi modern terdiri dari lima komponen utama: hardware (perangkat fisik seperti komputer dan peralatan jaringan), software (program dan aplikasi), data (fakta mentah yang diproses), procedures (kebijakan dan aturan operasional), serta people (pengguna dan pengelola sistem). Kelima komponen ini berinteraksi secara harmonis untuk menghasilkan informasi yang bernilai bagi organisasi.

Dalam konteks penelitian ini, sistem absensi biometrik berbasis IoT merepresentasikan implementasi konkret dari konsep sistem informasi manajemen. Hardware layer diwakili oleh NodeMCU ESP8266 dan sensor sidik jari, software layer meliputi firmware Arduino dan web application PHP, data layer berupa basis data MySQL yang menyimpan informasi personel dan absensi, procedures layer mencakup alur kerja absensi dan manajemen data, serta people layer melibatkan Kapolsek sebagai administrator dan personel sebagai end-user.

Sistem informasi manajemen yang efektif harus memenuhi beberapa kriteria kualitas informasi menurut DeLone dan McLean [6]: accuracy (ketepatan), completeness (kelengkapan), consistency (konsistensi), timeliness (ketepatan waktu), uniqueness (keunikan), dan validity (validitas).

## 2.2 Internet of Things (IoT)

Internet of Things (IoT) merupakan paradigma teknologi di mana objek-objek fisik dilengkapi dengan kemampuan sensing, processing, actuation, dan komunikasi untuk terhubung ke jaringan internet dan bertukar data secara otomatis tanpa intervensi manusia yang intensif. Menurut definisi dari International Telecommunication Union (ITU) pada tahun 2012, IoT adalah infrastruktur jaringan global yang dinamis dengan kemampuan self-configuring berdasarkan standar interoperable communication protocol, di mana objek fisik dan virtual memiliki identitas, atribut fisik, dan personalitas, serta menggunakan intelligent interface terintegrasi ke dalam information network [7].

Atzori et al. [1] dalam survey paper yang seminal menguraikan bahwa arsitektur IoT pada umumnya terdiri dari tiga layer utama yang saling terhubung:

**Perception Layer (Sensing Layer)** merupakan layer terbawah yang berfungsi sebagai interface antara dunia fisik dan dunia digital. Layer ini bertanggung jawab untuk mengumpulkan data dari lingkungan fisik melalui berbagai sensor dan aktuator. Dalam konteks penelitian ini, sensor sidik jari R307/AS608 menangkap data biometrik sidik jari personel dan mengkonversinya menjadi digital template.

**Network Layer (Transport Layer)** berfungsi sebagai infrastruktur komunikasi yang menghubungkan perception layer dengan application layer. Layer ini bertanggung jawab untuk transmisi data dari device IoT ke server atau cloud melalui berbagai teknologi konektivitas. Dalam penelitian ini, NodeMCU ESP8266 dengan kemampuan WiFi built-in menjalankan fungsi network layer dengan mengirimkan data melalui protokol HTTP ke web server.

**Application Layer (Service Layer)** merupakan layer tertinggi yang menyediakan layanan dan aplikasi untuk end-user berdasarkan data yang telah dikumpulkan dan diproses. Dalam penelitian ini, web application berbasis PHP/MySQL merepresentasikan application layer yang menyediakan dashboard monitoring absensi, manajemen data personel, sistem audit trail, analytics dan visualisasi, serta generate laporan.

## 2.3 Teknologi Biometrik dan Sidik Jari

Biometrik adalah teknologi dan metode identifikasi otomatis seseorang berdasarkan karakteristik fisiologis atau behavioral yang unik dan dapat diukur. Menurut Jain et al. [3], karakteristik fisiologis meliputi sidik jari, iris mata, wajah, DNA, tangan (palm print), serta geometri tangan.

Teknologi biometrik beroperasi berdasarkan prinsip bahwa setiap individu memiliki karakteristik yang unik dan dapat dibedakan dari individu lain. Proses kerja sistem biometrik umumnya melibatkan dua fase utama: enrollment dan verification/identification.

Sidik jari (fingerprint) merupakan karakteristik biometrik yang paling populer dan widely deployed dalam berbagai aplikasi. Keunggulan sidik jari didasarkan pada beberapa karakteristik:

**Uniqueness (Keunikan)**: Struktur ridge dan valley sidik jari terbentuk sejak fase prenatal dan stabil sepanjang hidup. Setiap individu memiliki pola sidik jari yang unik, bahkan pada identical twins yang memiliki DNA sama persis, pola sidik jarinya tetap berbeda.

**Permanence (Keabadian)**: Struktur dasar sidik jari tidak berubah sepanjang hidup kecuali mengalami trauma fisik berat. Ridge patterns, minutiae points, dan karakteristik lainnya tetap konsisten dari masa bayi hingga dewasa.

Sensor sidik jari optical seperti R307 bekerja dengan prinsip optical imaging menggunakan CMOS (Complementary Metal-Oxide-Semiconductor) sensor. Resolusi 500 DPI (dots per inch) adalah standar FBI untuk aplikasi biometrik professional [3].

## 2.4 Mikrokontroler ESP8266 dan NodeMCU

ESP8266 adalah System on Chip (SoC) WiFi yang dikembangkan oleh Espressif Systems. ESP8266 mengintegrasikan mikrokontroler 32-bit Tensilica L106 dengan kemampuan WiFi IEEE 802.11 b/g/n dalam single chip yang ekonomis [2].

Spesifikasi teknis ESP8266 meliputi:
- **Processor**: Tensilica L106 32-bit RISC architecture, clock speed hingga 80 MHz
- **Memory**: 64 KB instruction RAM, 96 KB data RAM, 4 MB external flash
- **WiFi**: IEEE 802.11 b/g/n, support WPA/WPA2 encryption
- **GPIO**: 16 GPIO pins dengan support PWM, I2C, SPI
- **Voltage**: Operating voltage 3.0V - 3.6V (typical 3.3V)

NodeMCU adalah open-source development kit yang mengemas ESP8266 ESP-12E module dengan USB-to-UART converter, voltage regulator, dan GPIO breakout pins dalam form factor yang convenient dan breadboard-friendly [2].

## 2.5 Sensor Sidik Jari Optical R307/AS608

Sensor sidik jari optical R307 adalah module fingerprint recognition yang diproduksi oleh Hangzhou Zhian Technology Co., Ltd. R307 menggunakan teknologi optical imaging dengan CMOS sensor beresolusi 500 DPI (dots per inch) [8].

Spesifikasi teknis R307:
- **Sensor Type**: Optical CMOS sensor, 500 DPI
- **Image Size**: 256 x 288 pixels
- **Interface**: UART (TTL logic level), baudrate default 57600 bps
- **Voltage**: DC 3.3V (operating range 3.0V - 3.6V)
- **Template Capacity**: 127 templates (R307) / 300 templates (AS608)
- **Matching Speed**: < 1 detik (1:1 verification), < 2 detik (1:N identification)
- **FAR (False Acceptance Rate)**: < 0.001%
- **FRR (False Rejection Rate)**: < 1%

## 2.6 REST API dan Protokol HTTP

Representational State Transfer (REST) adalah arsitektur desain software untuk sistem hypermedia distributed yang diperkenalkan oleh Roy Thomas Fielding dalam disertasi doktornya pada tahun 2000. REST bukanlah protocol atau standard, melainkan set of architectural constraints yang, bila diaplikasikan, memberikan karakteristik tertentu pada sistem [9].

HTTP (Hypertext Transfer Protocol) adalah protokol application layer yang paling umum digunakan untuk implementasi REST API. HTTP methods memiliki semantics yang jelas: GET (Retrieve), POST (Create), PUT (Update), DELETE (Remove).

Dalam konteks penelitian ini, REST API diimplementasikan pada file `getdata.php` yang berfungsi sebagai endpoint untuk komunikasi antara device IoT (NodeMCU ESP8266) dengan web server.

## 2.7 Sistem Basis Data MySQL/MariaDB

MySQL adalah open-source relational database management system (RDBMS) yang dikembangkan oleh MySQL AB (sekarang dimiliki oleh Oracle Corporation). MySQL menggunakan SQL (Structured Query Language) sebagai bahasa query dan mengikuti model relational database yang diperkenalkan oleh Edgar F. Codd pada tahun 1970 [10].

MariaDB adalah fork dari MySQL yang dikembangkan oleh original MySQL developers setelah akuisisi MySQL oleh Oracle. MariaDB bertujuan untuk tetap open-source dan compatible dengan MySQL, namun dengan improvement dan fitur tambahan. XAMPP menggunakan MariaDB sebagai default database server [10].

## 2.8 Penelitian Terdahulu

Penelitian-penelitian sebelumnya yang relevan dengan sistem absensi biometrik berbasis IoT telah banyak dilakukan. Tinjauan terhadap penelitian-penelitian ini memberikan gambaran state-of-the-art, best practices, serta gap yang dapat diisi oleh penelitian ini.

**Rahmad et al. [11]** dalam jurnal yang berjudul "Sistem Absensi Berbasis RFID Menggunakan NodeMCU ESP8266" mengembangkan sistem absensi untuk institusi pendidikan menggunakan kartu RFID sebagai identitas dan NodeMCU untuk komunikasi data ke server. Penelitian ini berhasil mengimplementasikan sistem yang efisien dengan response time rata-rata 2.3 detik dan akurasi pembacaan kartu 98%. Namun demikian, sistem RFID memiliki kelemahan fundamental karena kartu dapat dipindahtangankan, hilang, atau dipalsukan. Proxy attendance masih dimungkinkan karena tidak ada verifikasi identitas pemegang kartu.

**Wijaya dan Santoso [12]** dalam publikasi "Implementasi Face Recognition untuk Sistem Absensi menggunakan Raspberry Pi" mengembangkan sistem contactless attendance menggunakan pengenalan wajah dengan algoritma Haar Cascade untuk face detection dan Local Binary Pattern Histogram (LBPH) untuk face recognition. Hasil pengujian menunjukkan akurasi recognition 94% dengan waktu proses rata-rata 3.5 detik per face. Meskipun face recognition menawarkan contactless authentication, implementasi membutuhkan komputasi yang lebih tinggi dan biaya hardware lebih mahal.

**Chen et al. [13]** dalam paper "IoT-Based Biometric Attendance System with Cloud Integration" mengembangkan sistem absensi biometrik berbasis IoT dengan integrasi cloud menggunakan platform AWS. Hasil evaluasi menunjukkan latency rata-rata 1.8 detik untuk cloud sync. Perbedaan dengan penelitian ini: Penelitian Chen et al. menggunakan cloud deployment yang menambah complexity dan cost (AWS subscription), sedangkan penelitian ini menggunakan local server yang lebih sederhana dan ekonomis.

**Gap Analysis:**
Penelitian ini mengisi gap yang belum dijumpai pada penelitian sebelumnya: audit trail komprehensif (system/device/API logs), analytics dengan Chart.js, export laporan Excel/PDF dengan filtering, session-based authentication, dan konteks spesifik Polsek yang tidak ditemukan pada penelitian-penelitian terdahulu.

## 2.9 Kerangka Pemikiran

Berdasarkan uraian landasan teori dan tinjauan penelitian terdahulu, kerangka pemikiran penelitian ini dapat digambarkan sebagai berikut.

Input masalah yang teridentifikasi meliputi: sistem absensi manual yang rentan kecurangan, kurangnya monitoring real-time, inefisiensi administrasi, lemahnya audit trail, dan tidak adanya kemampuan analytics.

Proses pengembangan sistem meliputi empat layer: Hardware Layer (NodeMCU ESP8266, sensor R307, OLED SSD1306); Communication Layer (WiFi, HTTP REST API); Application Layer (PHP, MySQL); serta Security Layer (session auth, input validation, SQL/XSS prevention, logging).

Output yang dihasilkan adalah Sistem Absensi Biometrik IoT yang terintegrasi.

Outcome yang diharapkan meliputi: peningkatan efisiensi administrasi, peningkatan akurasi data absensi, kemampuan monitoring real-time, peningkatan accountability melalui audit trail, serta kemampuan analytics untuk evaluasi kinerja personel.

Gambar 2.1 menunjukkan visualisasi kerangka pemikiran penelitian ini.

<!-- GAMBAR: Tempatkan Diagram Kerangka Pemikiran di sini
     File: proposal_images/gambar_2_1_kerangka_pemikiran.png
     Tools: Draw.io, Visio, Lucidchart, PowerPoint
     Deskripsi: Diagram dengan 4 kolom (Input, Proses, Output, Outcome)
     Diposisikan setelah penjelasan kerangka pemikiran di Bab II
-->

**Gambar 2.1 Kerangka Pemikiran Penelitian**

Sumber: Diolah oleh Penulis (2026)

## 2.10 Hipotesis

Berdasarkan kerangka pemikiran dan tujuan penelitian yang telah diuraikan, hipotesis dalam penelitian ini adalah:

**H1**: Implementasi sistem absensi biometrik berbasis Internet of Things (IoT) menggunakan NodeMCU ESP8266 dan sensor sidik jari optical mampu meningkatkan efisiensi pengelolaan administrasi absensi personel di Kepolisian Sektor (Polsek) dibandingkan dengan sistem absensi manual yang selama ini digunakan.

**H2**: Sistem absensi biometrik IoT yang dikembangkan mampu menyediakan monitoring real-time, audit trail komprehensif, dan kemampuan analytics untuk evaluasi kinerja personel secara objektif dan berbasis data.

---

# BAB III
# METODOLOGI PENELITIAN

## 3.1 Model Pengembangan Sistem

Model pengembangan sistem yang digunakan dalam penelitian ini adalah **Model Waterfall** (Classical Waterfall Model) yang dikemukakan oleh Winston W. Royce pada tahun 1970. Model ini dipilih karena karakteristik penelitian yang bersifat struktural dengan requirement yang dapat didefinisikan dengan jelas dan komprehensif sejak tahap awal [14].

Tahapan Model Waterfall yang diterapkan dalam penelitian ini adalah:

**1. Communication (Requirements Analysis)**
Tahap ini melibatkan studi literatur, observasi lapangan di Polsek, wawancara dengan Kapolsek dan petugas administrasi, serta analisis dokumen untuk mengumpulkan dan menganalisis kebutuhan sistem secara komprehensif. Output tahap ini adalah dokumen Software Requirements Specification (SRS).

**2. Planning**
Tahap perencanaan meliputi penjadwalan aktivitas penelitian, estimasi resource yang diperlukan (hardware, software, human resource), identifikasi risk, serta perencanaan strategi mitigasi.

**3. Modeling (Design)**
Tahap perancangan meliputi perancangan arsitektur sistem secara keseluruhan, perancangan basis data (logical dan physical), perancangan antarmuka (UI/UX untuk web dan device), serta perancangan algoritma dan logika sistem.

**4. Construction (Implementation)**
Tahap implementasi melibatkan coding hardware (Arduino sketch untuk ESP8266), coding software (PHP web application), konfigurasi basis data (MySQL), serta integrasi komponen-komponen sistem.

**5. Deployment**
Tahap deployment mencakup instalasi sistem di environment target (Polsek), pelatihan pengguna (Kapolsek dan petugas administrasi), serta dokumentasi user manual dan technical manual.

## 3.2 Analisis Kebutuhan Sistem

Analisis kebutuhan sistem dilakukan untuk mengidentifikasi dengan jelas apa yang harus dikerjakan oleh sistem yang akan dikembangkan. Analisis ini membedakan antara kebutuhan fungsional (apa yang sistem harus lakukan) dan kebutuhan non-fungsional (bagaimana sistem harus bekerja).

### 3.2.1 Analisis Kebutuhan Fungsional

Functional requirements menjelaskan fungsi-fungsi spesifik yang harus disediakan oleh sistem. Tabel 2.1 menunjukkan daftar kebutuhan fungsional sistem.

**Tabel 2.1 Daftar Kebutuhan Fungsional Sistem**

| Kode | Kebutuhan | Deskripsi |
|------|-----------|-----------|
| FR-01 | Sistem Autentikasi | Mekanisme login dengan username dan password menggunakan session-based authentication dengan session timeout. Password disimpan dalam format hashed (bcrypt) |
| FR-02 | Manajemen Personel | Operasi CRUD (Create, Read, Update, Delete) pada data personel. Data meliputi: nama, finger ID (1-127), email, telepon, status |
| FR-03 | Registrasi Sidik Jari | Workflow enrollment: admin menambahkan personel dengan status "pending", device polling ke server, personel scan jari 2x, device confirm enrollment |
| FR-04 | Absensi Biometrik | Check-in/check-out dengan deteksi otomatis berdasarkan status absensi terakhir. Feedback visual di OLED display |
| FR-05 | Monitoring Real-Time | Dashboard dengan statistik (total personel, hadir hari ini, terlambat). Tabel riwayat dengan pagination |
| FR-06 | Filtering dan Search | Filter date range, search nama/ID, berlaku untuk dashboard, export, analytics |
| FR-07 | Generate Laporan | Export Excel (.xlsx) dan PDF (.pdf) dengan preview. Mencakup periode, detail absensi, ringkasan statistik |
| FR-08 | Dashboard Analytics | Visualisasi Chart.js: line chart daily attendance, bar chart hourly distribution, pie chart status, top 10 personel |
| FR-09 | Sistem Audit Trail | Tiga kategori log: system logs (login, CRUD), device logs (scan, enroll), API logs (endpoint, response time) |
| FR-10 | Manajemen Device | Support multiple device dengan device ID, lokasi, status koneksi |

### 3.2.2 Analisis Kebutuhan Non-Fungsional

Non-functional requirements menjelaskan karakteristik kualitas dan constraint yang harus dipenuhi oleh sistem. Tabel 2.2 menunjukkan daftar kebutuhan non-fungsional sistem.

**Tabel 2.2 Daftar Kebutuhan Non-Fungsional Sistem**

| Kategori | Kebutuhan | Target |
|----------|-----------|--------|
| **Performance** | API response time | < 3 detik |
| | Page load time | < 2 detik |
| | Database query | < 1 detik (10.000 records) |
| | Fingerprint matching | < 2 detik (1:N) |
| | Concurrent users | 5 admin sessions |
| **Reliability** | System uptime | 99% operational hours |
| | Data integrity | Retry mechanism untuk network failure |
| | MTBF hardware | Minimal 720 jam |
| **Security** | Session timeout | 30 menit idle |
| | Password hashing | bcrypt dengan salt |
| | SQL injection prevention | Prepared statements |
| | XSS prevention | htmlspecialchars |
| **Usability** | Interface | Intuitif dengan navigasi konsisten |
| | Responsive design | Mobile-friendly |
| | Task completion rate | > 90% |
| **Scalability** | Template capacity | 127/300 sidik jari |
| | Attendance records | 100.000 records |
| **Maintainability** | Code structure | Modular (functions.php, db.php) |
| | Documentation | Kode didokumentasikan |

## 3.3 Perancangan Sistem

Perancangan sistem adalah tahap transformasi dari kebutuhan (requirements) menjadi representasi blueprint yang dapat diimplementasikan.

### 3.3.1 Arsitektur Sistem

Sistem absensi biometrik berbasis IoT menggunakan arsitektur **three-tier** yang terdiri dari physical tier (device layer), middleware tier (communication layer), dan application tier (presentation dan business logic layer).

**Physical Tier (Device Layer)**
Terdiri dari device IoT yang ditempatkan di lokasi absensi. Komponen meliputi NodeMCU ESP8266 sebagai main controller, sensor sidik jari optical R307/AS608, OLED display SSD1306, dan power supply.

**Middleware Tier (Communication Layer)**
Menyediakan infrastruktur komunikasi antara device dan application server. Komponen meliputi WiFi network (LAN), HTTP protocol, dan REST API endpoint `getdata.php`.

**Application Tier (Presentation & Business Logic Layer)**
Adalah pusat logika bisnis dan antarmuka pengguna. Komponen meliputi Apache web server, PHP interpreter, MySQL/MariaDB basis data, HTML/CSS/JavaScript frontend, dan Chart.js library.

<!-- GAMBAR: Tempatkan Diagram Arsitektur Three-Tier di sini
     File: proposal_images/gambar_2_2_arsitektur_three_tier.png
     Tools: Draw.io, Visio, Lucidchart
     Deskripsi: 3 layer horizontal: Physical (Device), Middleware (WiFi/API), Application (Server/DB)
     Diposisikan di subbab 3.3.1 Arsitektur Sistem
-->

**Gambar 2.2 Arsitektur Sistem Three-Tier**

Sumber: Diolah oleh Penulis (2026)

### 3.3.2 Diagram Use Case

Diagram use case menggambarkan fungsionalitas sistem dari perspektif actor (pengguna atau sistem eksternal). Terdapat tiga aktor utama dalam sistem: Admin (Kapolsek/Petugas Administrasi), Personel (Anggota Polsek), dan Device (NodeMCU IoT).

<!-- GAMBAR: Tempatkan Diagram Use Case di sini
     File: proposal_images/gambar_2_3_use_case_diagram.png
     Tools: Draw.io, Visio, Lucidchart, PlantUML
     Deskripsi: 3 aktor (Admin, Personel, Device) dengan 10 use cases dan relasi include/extend
     Diposisikan di subbab 3.3.2 Diagram Use Case
-->

**Gambar 2.3 Diagram Use Case Sistem Absensi Biometrik**

Sumber: Diolah oleh Penulis (2026)

### 3.3.3 Entity Relationship Diagram (ERD)

ERD menggambarkan struktur data dan relasi antar entitas dalam basis data. Sistem menggunakan basis data relational dengan lima entitas utama: users, attendance, system_logs, device_logs, dan api_logs.

Tabel 2.3 sampai Tabel 2.7 menunjukkan struktur detail masing-masing tabel.

**Tabel 2.3 Struktur Tabel Users**

| Field | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| id | INT | PK, AI | Primary key, auto increment |
| name | VARCHAR(100) | NOT NULL | Nama lengkap personel |
| finger_id | INT | UNIQUE | ID sidik jari di sensor (1-127) |
| email | VARCHAR(100) | NULL | Email personel |
| phone | VARCHAR(20) | NULL | Nomor telepon |
| add_fingerid | TINYINT | DEFAULT 0 | Flag enrollment pending |
| del_fingerid | TINYINT | DEFAULT 0 | Flag delete pending |
| status | TINYINT | DEFAULT 0 | 0=Pending, 1=Active |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan |

**Tabel 2.4 Struktur Tabel Attendance**

| Field | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| id | INT | PK, AI | Primary key |
| user_id | INT | FK → users.id, ON DELETE CASCADE | Referensi ke personel |
| checkin_time | DATETIME | NOT NULL | Waktu check-in |
| checkout_time | DATETIME | NULL | Waktu check-out |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu record |

**Tabel 2.5 Struktur Tabel System Logs**

| Field | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| id | INT | PK, AI | Primary key |
| user_id | INT | FK → users.id, ON DELETE SET NULL | Referensi admin |
| action | VARCHAR(50) | NOT NULL | Jenis aktivitas |
| description | TEXT | NULL | Deskripsi detail |
| ip_address | VARCHAR(45) | NULL | IP address |
| user_agent | TEXT | NULL | Browser user agent |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu log |

**Tabel 2.6 Struktur Tabel Device Logs**

| Field | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| id | INT | PK, AI | Primary key |
| device_id | VARCHAR(50) | DEFAULT 'DEVICE_001' | Identifier device |
| action | VARCHAR(50) | NOT NULL | Jenis aktivitas |
| finger_id | INT | NULL | ID sidik jari |
| status | VARCHAR(20) | NULL | Status: SUCCESS/ERROR |
| message | TEXT | NULL | Pesan detail |
| ip_address | VARCHAR(45) | NULL | IP address device |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu log |

**Tabel 2.7 Struktur Tabel API Logs**

| Field | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| id | INT | PK, AI | Primary key |
| endpoint | VARCHAR(100) | NOT NULL | Endpoint yang diakses |
| method | VARCHAR(10) | NOT NULL | HTTP method |
| request_data | TEXT | NULL | Data request |
| response_data | TEXT | NULL | Data response |
| ip_address | VARCHAR(45) | NULL | IP address client |
| response_time_ms | INT | NULL | Waktu respons (ms) |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu log |

<!-- GAMBAR: Tempatkan Diagram ERD di sini
     File: proposal_images/gambar_2_4_erd_diagram.png
     Tools: MySQL Workbench, dbdiagram.io, Draw.io
     Deskripsi: 5 entitas (users, attendance, system_logs, device_logs, api_logs) dengan relasi 1:N
     Diposisikan setelah Tabel 2.3-2.7 di subbab 3.3.3 ERD
-->

**Gambar 2.4 Entity Relationship Diagram (ERD)**

Sumber: Diolah oleh Penulis (2026)

### 3.3.4 Data Flow Diagram (DFD)

DFD menggambarkan aliran data dalam sistem dari sumber ke tujuan melalui proses-proses.

**DFD Level 0 (Context Diagram)**
Context diagram menunjukkan sistem sebagai satu proses utama dengan interaksi ke entitas eksternal. External entities meliputi: Admin, Personel, dan Device.

<!-- GAMBAR: Tempatkan DFD Level 0 di sini
     File: proposal_images/gambar_2_5_dfd_level0.png
     Tools: Draw.io, Visio
     Deskripsi: Sistem pusat dengan 3 eksternal entities dan aliran data
     Diposisikan di subbab 3.3.4 DFD Level 0
-->

**Gambar 2.5 Data Flow Diagram Level 0 (Context Diagram)**

Sumber: Diolah oleh Penulis (2026)

**DFD Level 1 (Decomposition)**
DFD level 1 memecah sistem menjadi sub-proses yang lebih detail dengan 5 proses utama: P1 Autentikasi, P2 Manajemen Personel, P3 Enrollment, P4 Absensi, dan P5 Generate Laporan.

<!-- GAMBAR: Tempatkan DFD Level 1 di sini
     File: proposal_images/gambar_2_6_dfd_level1.png
     Tools: Draw.io, Visio
     Deskripsi: 5 proses (P1-P5) dengan data stores (D1-D6)
     Diposisikan setelah DFD Level 0 di subbab 3.3.4 DFD Level 1
-->

**Gambar 2.6 Data Flow Diagram Level 1 (Decomposition)**

Sumber: Diolah oleh Penulis (2026)

### 3.3.5 Diagram Aktivitas

Diagram aktivitas menggambarkan alur kerja (workflow) bisnis dan operasional sistem, khususnya untuk proses-proses kompleks.

**Proses Absensi**
Workflow absensi meliputi: personel tempelkan jari, sensor capture, matching finger_id, validasi, cek status (check-in/out), update basis data, tampil feedback OLED, dan catat logs.

<!-- GAMBAR: Tempatkan Activity Diagram Absensi di sini
     File: proposal_images/gambar_2_7_activity_absensi.png
     Tools: Draw.io, Visio, PlantUML
     Deskripsi: Flowchart proses absensi dari scan hingga selesai
     Diposisikan di subbab 3.3.5 Diagram Aktivitas - Proses Absensi
-->

**Gambar 2.7 Diagram Aktivitas Proses Absensi**

Sumber: Diolah oleh Penulis (2026)

**Proses Enrollment**
Workflow enrollment meliputi: admin login, tambah personel, device polling, personel scan 2x, matching, simpan template, confirm ke server, update status, dan catat logs.

<!-- GAMBAR: Tempatkan Activity Diagram Enrollment di sini
     File: proposal_images/gambar_2_8_activity_enrollment.png
     Tools: Draw.io, Visio, PlantUML
     Deskripsi: Flowchart proses enrollment dari tambah personel hingga selesai
     Diposisikan setelah Activity Diagram Absensi di subbab 3.3.5
-->

**Gambar 2.8 Diagram Aktivitas Proses Enrollment**

Sumber: Diolah oleh Penulis (2026)

### 3.3.6 Diagram Sekuens

Diagram sekuens menggambarkan interaksi antar objek dalam urutan waktu, menekankan pada message passing.

**Proses Check-in**
Personel → Device → Sensor → Device → Server → Database dengan 13 message passes.

<!-- GAMBAR: Tempatkan Sequence Diagram Check-in di sini
     File: proposal_images/gambar_2_9_sequence_checkin.png
     Tools: Draw.io, Visio, PlantUML
     Deskripsi: 5 lifelines (Personel, Device, Sensor, Server, Database) dengan message arrows
     Diposisikan di subbab 3.3.6 Diagram Sekuens - Proses Check-in
-->

**Gambar 2.9 Diagram Sekuens Proses Check-in**

Sumber: Diolah oleh Penulis (2026)

**Proses Enrollment**
Admin → Browser → Server → Database → Device → Sensor dengan 18+ message passes.

<!-- GAMBAR: Tempatkan Sequence Diagram Enrollment di sini
     File: proposal_images/gambar_2_10_sequence_enrollment.png
     Tools: Draw.io, Visio, PlantUML
     Deskripsi: 6 lifelines (Admin, Browser, Server, Database, Device, Sensor) dengan message arrows
     Diposisikan setelah Sequence Diagram Check-in di subbab 3.3.6
-->

**Gambar 2.10 Diagram Sekuens Proses Enrollment**

Sumber: Diolah oleh Penulis (2026)

## 3.4 Perancangan Basis Data

Perancangan basis data meliputi definisi struktur tabel, tipe data, constraints, indexes, dan relasi antar tabel. Skema basis data lengkap telah disajikan dalam Tabel 2.3 sampai Tabel 2.7.

SQL DDL (Data Definition Language) untuk pembuatan basis data dan tabel:

```sql
-- Membuat basis data
CREATE DATABASE IF NOT EXISTS biometricattendance 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE biometricattendance;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    finger_id INT NOT NULL UNIQUE,
    email VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    add_fingerid TINYINT(1) DEFAULT 0,
    del_fingerid TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_finger_id (finger_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- Tabel attendance
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    checkin_time DATETIME NOT NULL,
    checkout_time DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_checkin (checkin_time)
) ENGINE=InnoDB;

-- Tabel system_logs
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- Tabel device_logs
CREATE TABLE device_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_id VARCHAR(50) DEFAULT 'DEVICE_001',
    action VARCHAR(50) NOT NULL,
    finger_id INT,
    status VARCHAR(20),
    message TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_device (device_id),
    INDEX idx_action (action)
) ENGINE=InnoDB;

-- Tabel api_logs
CREATE TABLE api_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    endpoint VARCHAR(100) NOT NULL,
    method VARCHAR(10) NOT NULL,
    request_data TEXT,
    response_data TEXT,
    ip_address VARCHAR(45),
    response_time_ms INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_endpoint (endpoint),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;
```

## 3.5 Perancangan Antarmuka

Perancangan antarmuka bertujuan untuk menciptakan interface yang intuitif, efisien, dan user-friendly. Perancangan mencakup web interface untuk admin dan device interface (OLED display) untuk personel.

**Web Interface Design:**
- **Login Page**: Centered card dengan branding Polsek, input username/password, button login
- **Dashboard**: Header navigation, statistik cards, filter date range, tabel riwayat absensi dengan pagination
- **Manage Users**: Form tambah personel, tabel list personel dengan status, action buttons
- **Analytics**: Filter 7/14/30/90 hari, line chart daily attendance, bar chart hourly distribution, pie chart status, tabel top 10 personel
- **Logs**: Tab navigation (System/Device/API), filter by date/action, tabel logs dengan pagination
- **Export**: Filter date range, preview tabel, buttons Export Excel dan PDF

**Device Interface (OLED Display):**
- **Standby Screen**: "POLSEK [Nama] - Tempelkan Jari - [WiFi: ON]"
- **Scanning**: "SCANNING... [Progress] - Tunggu..."
- **Success Check-in**: "✓ - SELAMAT DATANG - [NAMA] - 08:15:30 WIB"
- **Success Check-out**: "👋 - SAMPAI JUMPA - [NAMA] - 17:00:45 WIB"
- **Error (Invalid)**: "✗ - TIDAK TERDAFTAR - Coba Lagi / Hubungi Admin"

## 3.6 Rencana Pengujian Sistem

Rencana pengujian sistem dirancang untuk memastikan kualitas dan keandalan sistem sebelum deployment. Pengujian mencakup unit testing, integration testing, system testing, dan user acceptance testing (UAT).

**Tabel 2.8 Rencana Unit Testing**

| Modul | Test Case | Expected Result |
|-------|-----------|-----------------|
| Autentikasi | Valid login | Session created, redirect dashboard |
| Autentikasi | Invalid password | Error message, stay on login |
| CRUD User | Add valid user | User created, logged to system_logs |
| CRUD User | Add duplicate finger_id | Error, reject duplicate |
| API Endpoint | Valid fingerprint ID | Return user data, record attendance |
| API Endpoint | Invalid fingerprint ID | Return "Invalid User" |
| Export | Generate Excel | File downloaded, data correct |
| Export | Generate PDF | File downloaded, formatting correct |
| Analytics | Filter 7 days | Chart updated with correct data |
| Pagination | Next page click | Display next set of records |

**Tabel 2.9 Rencana Integration Testing**

| Scenario | Komponen Terintegrasi | Kriteria Keberhasilan |
|----------|----------------------|----------------------|
| Device-Server Communication | NodeMCU ESP8266 ↔ getdata.php | Data attendance tersimpan dengan benar di basis data |
| Web-DB Integration | PHP ↔ MySQL | CRUD operations berhasil tanpa error |
| Export Functionality | PHP ↔ FPDF/PhpSpreadsheet | File PDF/Excel ter-generate dengan format yang benar |
| Real-time Monitoring | JavaScript AJAX ↔ PHP API | Dashboard update tanpa refresh halaman |

**Tabel 2.10 Rencana System Testing**

| Test Category | Metrics | Target | Status |
|---------------|---------|--------|--------|
| Performance | API response time | < 3 detik | Pass/Fail |
| Performance | Page load time | < 2 detik | Pass/Fail |
| Performance | Database query (10k records) | < 1 detik | Pass/Fail |
| Performance | Fingerprint matching (1:N) | < 2 detik | Pass/Fail |
| Security | SQL injection attack | Blocked | Pass/Fail |
| Security | XSS attack | Blocked | Pass/Fail |
| Security | Session hijacking | Prevented | Pass/Fail |
| Usability | Task completion rate | > 90% | Pass/Fail |
| Usability | Error recovery rate | > 95% | Pass/Fail |

**Tabel 2.11 Rencana User Acceptance Testing (UAT)**

| Test Scenario | Langkah | Expected Result |
|---------------|---------|-----------------|
| Login sebagai admin | 1. Buka login page<br>2. Masukkan username<br>3. Masukkan password<br>4. Klik Login | Berhasil login, redirect ke dashboard |
| Tambah 3 personel baru | 1. Klik "Tambah Personel"<br>2. Isi form (nama, finger ID)<br>3. Klik Submit | 3 personel tersimpan, status "pending enrollment" |
| Simulasi absensi check-in/out | 1. Personel scan jari di device<br>2. Tunggu feedback OLED | Check-in/out tercatat di basis data dan dashboard |
| Generate laporan mingguan | 1. Pilih menu Export<br>2. Set filter date range<br>3. Klik Download Excel/PDF | File laporan ter-download dengan data yang benar |
| View analytics dashboard | 1. Klik menu Analytics<br>2. Pilih filter 30 hari | Chart dan grafik tampil dengan data yang sesuai |

## 3.7 Jadwal Pelaksanaan Penelitian

**Tabel 2.12 Jadwal Pelaksanaan Penelitian**

| No | Kegiatan | Bulan 1 | Bulan 2 | Bulan 3 | Bulan 4 |
|----|----------|---------|---------|---------|---------|
| 1 | Studi Literatur | ████ | | | |
| 2 | Analisis Kebutuhan | ████ | | | |
| 3 | Perancangan Sistem | | ████ | | |
| 4 | Implementasi Hardware | | ████ | | |
| 5 | Implementasi Software | | | ████ | |
| 6 | Integrasi & Testing | | | ████ | |
| 7 | Dokumentasi | | | | ████ |
| 8 | Sidang Tugas Akhir | | | | ████ |

Keterangan: ████ = Periode pengerjaan aktif

---

# DAFTAR PUSTAKA

[1] L. Atzori, A. Iera, and G. Morabito, "The Internet of Things: A Survey," *Computer Networks*, vol. 54, no. 15, pp. 2787-2805, 2010.

[2] X. Dai, *ESP8266 SDK Programming Guide*, Espressif Systems, 2016.

[3] A. K. Jain, A. Ross, and S. Prabhakar, "An Introduction to Biometric Recognition," *IEEE Transactions on Circuits and Systems for Video Technology*, vol. 14, no. 1, pp. 4-20, 2004.

[4] K. C. Laudon and J. P. Laudon, *Management Information Systems: Managing the Digital Firm*, 14th ed. Pearson, 2016.

[5] E. Turban and J. E. Aronson, *Decision Support Systems and Intelligent Systems*, 7th ed. Pearson Prentice Hall, 2005.

[6] W. H. DeLone and E. R. McLean, "The DeLone and McLean Model of Information Systems Success: A Ten-Year Update," *Journal of Management Information Systems*, vol. 19, no. 4, pp. 9-30, 2003.

[7] ITU, "Overview of the Internet of Things," ITU-T Recommendation Y.2060, 2012.

[8] Hangzhou Zhian Technology Co., Ltd., "R307 Optical Fingerprint Module Datasheet," 2018.

[9] R. T. Fielding, *Architectural Styles and the Design of Network-based Software Architectures*, Ph.D. dissertation, University of California, Irvine, 2000.

[10] Oracle Corporation, *MySQL Documentation*, 2021. [Online]. Available: https://dev.mysql.com/doc/

[11] H. Rahmad, A. Susanto, and R. Wijaya, "Sistem Absensi Berbasis RFID Menggunakan NodeMCU ESP8266," *Proceedings of National Conference on Information Technology*, pp. 123-128, 2020.

[12] K. Wijaya and T. Santoso, "Implementasi Face Recognition untuk Sistem Absensi menggunakan Raspberry Pi," *Jurnal Informatika*, vol. 15, no. 1, pp. 67-78, 2021.

[13] W. Chen, Y. Liu, and M. Zhang, "IoT-Based Biometric Attendance System with Cloud Integration," *IEEE Conference on Industrial Electronics and Applications*, pp. 892-897, 2019.

[14] W. W. Royce, "Managing the Development of Large Software Systems," *Proceedings of IEEE WESCON*, pp. 1-9, 1970.

---

# LAMPIRAN

## Lampiran 1 Daftar Komponen Hardware

**Tabel L.1 Daftar Komponen Hardware**

| No | Komponen | Spesifikasi | Jumlah | Estimasi Harga |
|----|----------|-------------|--------|----------------|
| 1 | NodeMCU ESP8266 | ESP-12E, 4MB Flash, WiFi 802.11b/g/n | 1 unit | Rp 35.000 |
| 2 | Sensor Sidik Jari | R307 Optical Fingerprint, 500 DPI | 1 unit | Rp 85.000 |
| 3 | OLED Display | SSD1306, 0.96 inch, 128x64, I2C | 1 unit | Rp 25.000 |
| 4 | Breadboard | 830 tie-points | 1 unit | Rp 15.000 |
| 5 | Jumper Wires | Male-to-male, male-to-female | 40 pcs | Rp 15.000 |
| 6 | USB Cable | Micro USB untuk power/programming | 1 unit | Rp 10.000 |
| 7 | Power Adapter | 5V 2A USB Adapter | 1 unit | Rp 25.000 |
| | **TOTAL** | | | **Rp 210.000** |

## Lampiran 2 Perangkat Lunak yang Digunakan

**Tabel L.2 Perangkat Lunak yang Digunakan**

| No | Software | Versi | Fungsi |
|----|----------|-------|--------|
| 1 | XAMPP | 8.0+ | Web Server Stack (Apache, MySQL, PHP) |
| 2 | Arduino IDE | 1.8.x atau 2.x | Programming ESP8266 |
| 3 | Visual Studio Code | Latest | Code Editor |
| 4 | MySQL Workbench | 8.0+ | Database Management |
| 5 | Draw.io / diagrams.net | Web-based | Diagram Creation |
| 6 | Browser (Chrome/Firefox) | Latest | Testing Web Application |

## Lampiran 3 Konfigurasi Koneksi Hardware

**Tabel L.3 Wiring NodeMCU ESP8266 dengan Sensor R307**

| NodeMCU Pin | R307 Pin | Fungsi |
|-------------|----------|--------|
| D3 (GPIO 0) | TX | UART Receive dari Sensor |
| D4 (GPIO 2) | RX | UART Transmit ke Sensor |
| 3.3V | VCC | Power Supply (3.3V ONLY) |
| GND | GND | Ground |

**Tabel L.4 Wiring NodeMCU ESP8266 dengan OLED SSD1306**

| NodeMCU Pin | OLED Pin | Fungsi |
|-------------|----------|--------|
| D2 (GPIO 4) | SDA | I2C Data |
| D1 (GPIO 5) | SCL | I2C Clock |
| 3.3V | VCC | Power Supply |
| GND | GND | Ground |

**CATATAN PENTING:**
Sensor R307 HARUS menggunakan 3.3V, JANGAN menggunakan 5V karena dapat merusak sensor!

## Lampiran 4 Struktur Folder Project

```
anggun-iot/
├── arduino/
│   └── Fingerprint_Attendance.ino    # Kode Arduino untuk ESP8266
├── biometricattendance/              # Web Application
│   ├── index.php                     # Dashboard utama
│   ├── login.php                     # Halaman login
│   ├── logout.php                    # Logout handler
│   ├── ManageUsers.php               # Manajemen personel
│   ├── getdata.php                   # REST API endpoint
│   ├── db.php                        # Database configuration
│   ├── functions.php                 # Helper functions
│   ├── analytics.php                 # Analytics dashboard
│   ├── logs.php                      # Audit trail viewer
│   ├── export.php                    # Export to Excel handler
│   ├── export_pdf.php                # Export to PDF handler
│   └── css/                          # Stylesheet files
├── database.sql                      # Database schema
├── proposal_images/                  # Folder untuk gambar diagram
│   ├── gambar_2_1_kerangka_pemikiran.png
│   ├── gambar_2_2_arsitektur_three_tier.png
│   ├── gambar_2_3_use_case_diagram.png
│   ├── gambar_2_4_erd_diagram.png
│   ├── gambar_2_5_dfd_level0.png
│   ├── gambar_2_6_dfd_level1.png
│   ├── gambar_2_7_activity_absensi.png
│   ├── gambar_2_8_activity_enrollment.png
│   ├── gambar_2_9_sequence_checkin.png
│   └── gambar_2_10_sequence_enrollment.png
└── PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.md     # File proposal ini
```

---

*Proposal ini disusun untuk memenuhi persyaratan Seminar Proposal Tugas Akhir Program Studi Diploma III Manajemen Informatika AMIK Polibisnis.*

**AKADEMI MANAJEMEN INFORMATIKA DAN KOMPUTER**
**AMIK POLIBISNIS**
**PERDAGANGAN**

**2026**

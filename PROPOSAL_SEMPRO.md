# PROPOSAL TUGAS AKHIR
## PERANCANGAN DAN IMPLEMENTASI SISTEM ABSENSI BIOMETRIK BERBASIS INTERNET OF THINGS (IoT) MENGGUNAKAN NODEMCU ESP8266 DAN SENSOR SIDIK JARI UNTUK EFISIENSI ADMINISTRASI POLSEK

---

**Diajukan oleh:**
[NAMA MAHASISWA]
[NIM]

**Program Studi:**
Diploma III Manajemen Informatika / Teknik Komputer

**Institusi:**
[NAMA KAMPUS]

**Tahun:**
2026

---

# BAB I
# PENDAHULUAN

## 1.1 Latar Belakang Masalah

Era digitalisasi yang berkembang pesat telah membawa perubahan signifikan dalam berbagai aspek kehidupan, termasuk dalam pengelolaan administrasi pemerintahan dan institusi keamanan. Kepolisian Republik Indonesia sebagai salah satu lembaga penegak hukum terus berupaya meningkatkan kualitas pelayanan publik melalui penerapan teknologi informasi dan komunikasi. Di tingkat operasional, Polsek (Kepolisian Sektor) sebagai unit terdepan pelayanan kepolisian di wilayah menghadapi tantangan tersendiri dalam pengelolaan administrasi personel yang masih mengandalkan sistem konvensional.

Sistem absensi manual yang umumnya menggunakan buku agenda atau tanda tangan konvensional menimbulkan berbagai permasalahan fundamental. Pertama, keterbatasan waktu dan tempat menjadi hambatan bagi personel yang bertugas di lapangan. Personel yang sedang patroli atau menangani keadaan darurat di lokasi kejadian tidak dapat melakukan absensi secara timely, sehingga menciptakan celah administrasi yang berpotensi mempengaruhi evaluasi kinerja. Kedua, rentang kecurangan manipulasi data menjadi ancaman serius. Praktik tanda tangan palsu atau pengisian absensi oleh pihak lain tanpa kehadiran aktif personel sulit terdeteksi dalam sistem manual, mengakibatkan distorsi data kehadiran yang berdampak pada ketidakadilan dalam penilaian disiplin.

Ketiga, inefisiensi pengolahan data menjadi beban administrasi yang signifikan. Petugas administrasi harus menghabiskan waktu berjam-jam setiap akhir bulan untuk merekap data absensi secara manual, menghitung keterlambatan, dan menyusun laporan. Proses manual ini tidak hanya memakan waktu tetapi juga rawan terjadi kesalahan human error yang dapat berimplikasi pada ketidakakuratan laporan ke pimpinan. Keempat, kurangnya transparansi dan monitoring real-time menyebabkan Kapolsek kesulitan memantau kehadiran personel secara aktual. Keterlambatan informasi mengenai kehadiran personel menghambat pengambilan keputusan strategis terkait penempatan personel dan respon keadaan darurat.

Perkembangan teknologi Internet of Things (IoT) dan biometrik membuka peluang revolusioner untuk mengatasi permasalahan tersebut. Internet of Things memungkinkan perangkat-perangkat fisik terhubung ke jaringan internet untuk bertukar data dan berkomunikasi secara otomatis. Kombinasi teknologi ini dengan sensor biometrik sidik jari menghasilkan sistem absensi yang akurat, real-time, dan terintegrasi. Sidik jari sebagai karakteristik biologis unik setiap individu menawarkan keamanan identifikasi yang superior dibandingkan metode konvensional seperti kartu ID atau password yang dapat dipindahtangankan.

NodeMCU ESP8266 sebagai mikrokontroler berkemampuan WiFi yang ekonomis namun powerful, menjadi pilihan ideal untuk implementasi sistem IoT. Sensor sidik jari tipe optical seperti R307 atau AS608 telah teruji dalam berbagai aplikasi access control dan attendance system dengan tingkat akurasi tinggi. Integrasi kedua komponen ini dengan web application berbasis PHP dan MySQL menciptakan ekosistem sistem absensi end-to-end yang komprehensif.

Berdasarkan latar belakang tersebut, penulis tertarik untuk mengembangkan sistem absensi biometrik berbasis IoT yang dapat menjawab permasalahan administrasi Polsek. Penelitian ini bertujuan merancang dan mengimplementasikan sistem yang tidak hanya meningkatkan akurasi dan efisiensi absensi, tetapi juga menyediakan fitur analytics dan audit trail untuk mendukung pengambilan keputusan berbasis data. Sistem ini diharapkan menjadi prototype solusi digitalisasi administrasi kepolisian di tingkat sectoral yang dapat direplikasi di unit-unit Polsek lainnya.

## 1.2 Identifikasi Masalah

Berdasarkan paparan latar belakang di atas, identifikasi masalah yang dapat dirumuskan adalah sebagai berikut:

1. Sistem absensi manual yang masih digunakan di Polsek rentan terhadap manipulasi data dan praktik kecurangan administrasi, sehingga mengurangi kevalidan data kehadiran personel.

2. Tidak adanya sistem monitoring kehadiran personel secara real-time menghambat Kapolsek dalam melakukan supervisi efektif dan pengambilan keputusan operasional yang timely.

3. Proses rekap absensi manual memakan waktu dan sumber daya administrasi yang signifikan, serta rentan terhadap kesalahan pengolahan data (human error).

4. Kurangnya sistem audit trail yang dapat melacak aktivitas administrasi dan perubahan data, sehingga mengurangi accountability dan transparency dalam pengelolaan data absensi.

5. Belum adanya sistem analytics yang dapat menganalisis pola kehadiran dan kinerja personel untuk mendukung evaluasi dan perencanaan sumber daya manusia.

## 1.3 Pembatasan Masalah

Agar penelitian ini terfokus dan dapat diselesaikan dalam batasan waktu serta sumber daya yang tersedia, maka ruang lingkup masalah dibatasi sebagai berikut:

1. Sistem absensi difokuskan pada penggunaan teknologi biometrik sidik jari sebagai metode autentikasi, dengan kapasitas maksimal 127 template sidik jari sesuai spesifikasi sensor yang digunakan.

2. Implementasi hardware menggunakan NodeMCU ESP8266 sebagai mikrokontroler utama, sensor sidik jari optical R307 atau kompatibel (AS608), dan display OLED 0.96 inch untuk antarmuka device.

3. Sistem berjalan pada jaringan WiFi lokal (LAN) dengan komunikasi HTTP REST API antara device dan server, belum mencakup implementasi HTTPS atau cloud deployment.

4. Web application dibangun menggunakan bahasa pemrograman PHP dengan database MySQL/MariaDB, running pada local server environment XAMPP.

5. Cakupan pengguna sistem terbatas pada admin (Kapolsek) dan personel Polsek sebagai end-user yang melakukan absensi, belum mencakup integrasi dengan sistem kepegawaian regional atau pusat.

6. Fitur analisis difokuskan pada statistik kehadiran harian dan performa individual, belum mencakup prediksi menggunakan machine learning atau integrasi dengan sistem payroll.

## 1.4 Perumusan Masalah

Berdasarkan latar belakang dan identifikasi masalah, perumusan masalah dalam penelitian ini adalah:

**"Bagaimana merancang dan membangun sistem absensi biometrik berbasis Internet of Things (IoT) menggunakan NodeMCU ESP8266 dan sensor sidik jari yang dapat meningkatkan efisiensi, akurasi, dan accountability pengelolaan absensi personel di Polsek?"**

## 1.5 Tujuan Penelitian

Tujuan umum penelitian ini adalah mengembangkan sistem absensi biometrik berbasis IoT yang efisien dan dapat diimplementasikan di Polsek.

Adapun tujuan khusus penelitian ini adalah:

1. Merancang arsitektur sistem absensi biometrik end-to-end meliputi hardware layer (NodeMCU ESP8266 dan sensor R307), communication layer (REST API), dan application layer (web-based management system).

2. Mengimplementasikan web application untuk manajemen personel, monitoring absensi real-time, dan generate laporan otomatis dalam format Excel dan PDF.

3. Mengembangkan sistem audit trail yang mencatat aktivitas sistem, device, dan API calls untuk meningkatkan accountability dan traceability.

4. Mengimplementasikan fitur analytics dengan visualisasi data menggunakan Chart.js untuk analisis pola kehadiran dan kinerja personel.

5. Melakukan pengujian sistem untuk mengukur parameter performance, security, dan usability.

## 1.6 Manfaat Penelitian

### 1.6.1 Manfaat Teoritis

1. Memberikan kontribusi pada pengembangan ilmu pengetahuan di bidang sistem informasi dan teknologi, khususnya integrasi IoT dengan sistem biometrik dalam konteks administrasi keamanan.

2. Menjadi referensi penelitian berikutnya dalam pengembangan sistem absensi cerdas menggunakan teknologi embedded system dan web application.

3. Mengaplikasikan dan memvalidasi teori sistem informasi manajemen, arsitektur IoT, dan security biometrik dalam implementasi nyata.

4. Menghasilkan framework atau blueprint pengembangan sistem absensi IoT yang dapat diadopsi oleh peneliti atau praktisi lain.

### 1.6.2 Manfaat Praktis

1. Bagi Polsek:
   - Meningkatkan akurasi data absensi personel melalui identifikasi biometrik yang unik dan tidak dapat dipindahtangankan.
   - Memudahkan Kapolsek memantau kehadiran personel secara real-time melalui dashboard monitoring.
   - Mengurangi beban kerja administrasi dengan otomatisasi proses rekap absensi dan generate laporan.
   - Menyediakan audit trail untuk keperluan accountability dan investigasi jika diperlukan.

2. Bagi Personel:
   - Kemudahan melakukan absensi dengan scan sidik jari yang cepat dan praktis.
   - Transparansi data kehadiran yang dapat diakses untuk pengecekan mandiri.
   - Kejelasan status absensi (check-in/check-out) melalui display OLED di device.

3. Bagi Peneliti:
   - Memperoleh pengalaman praktis dalam pengembangan sistem embedded dan web-based application.
   - Membangun portfolio project IoT yang relevan dengan kebutuhan industri dan pemerintahan.

## 1.7 Sistematika Penulisan

Penulisan proposal tugas akhir ini disusun secara sistematis dalam beberapa bab sebagai berikut:

**BAB I PENDAHULUAN**
Berisi latar belakang masalah, identifikasi masalah, pembatasan masalah, perumusan masalah, tujuan penelitian, manfaat penelitian, dan sistematika penulisan.

**BAB II TINJAUAN PUSTAKA**
Berisi teori-teori fundamental yang mendukung penelitian meliputi: Internet of Things, sistem biometrik dan sidik jari, arsitektur REST API, NodeMCU ESP8266, serta penelitian-penelitian terkait.

**BAB III METODOLOGI PENELITIAN**
Berisi deskripsi model pengembangan sistem (Waterfall), analisis kebutuhan sistem, perancangan sistem (use case, ERD, DFD), perancangan database, dan rencana pengujian.

---

# BAB II
# TINJAUAN PUSTAKA

## 2.1 Landasan Teori

### 2.1.1 Internet of Things (IoT)

Internet of Things (IoT) merupakan paradigma teknologi di mana objek-objek fisik dilengkapi dengan kemampuan sensing, processing, dan communication untuk terhubung ke internet dan bertukar data secara otomatis. Menurut Atzori et al. (2010), IoT dapat didefinisikan sebagai infrastruktur jaringan global yang dinamis dengan kemampuan self-configuring berdasarkan standar dan interoperable communication protocol, di mana objek fisik dan virtual memiliki identitas, atribut fisik, dan personalitas, serta menggunakan intelligent interface terintegrasi ke dalam information network.

Arsitektur IoT umumnya terdiri dari tiga layer utama:

**a. Perception Layer (Sensing Layer)**
Layer ini berfungsi sebagai interface dengan dunia fisik, mengumpulkan data dari lingkungan melalui berbagai sensor dan aktuator. Dalam konteks penelitian ini, perception layer diwakili oleh sensor sidik jari R307 yang menangkap data biometrik sidik jari personel.

**b. Network Layer**
Layer ini bertanggung jawab untuk transmisi data dari perception layer ke processing layer. Teknologi komunikasi yang umum digunakan meliputi WiFi, Bluetooth, ZigBee, LoRa, dan cellular network. Dalam penelitian ini, NodeMCU ESP8266 dengan kemampuan WiFi built-in menjalankan fungsi network layer.

**c. Application Layer**
Layer ini menyediakan layanan dan aplikasi untuk end-user berdasarkan data yang telah diproses. Web application berbasis PHP/MySQL dalam penelitian ini merepresentasikan application layer yang menyajikan dashboard monitoring, manajemen data, dan laporan.

### 2.1.2 Sistem Biometrik dan Sidik Jari

Biometrik adalah teknologi identifikasi otomatis seseorang berdasarkan karakteristik fisiologis atau behavioral (Jain et al., 2004). Karakteristik fisiologis meliputi sidik jari, iris, wajah, DNA, dan palm print, sementara karakteristik behavioral meliputi signature, gait, dan voice pattern.

Sidik jari merupakan karakteristik biometrik yang paling populer digunakan karena memiliki keunggulan:
- **Uniqueness**: Setiap individu memiliki pola sidik jari yang unik, bahkan identik twins memiliki sidik jari berbeda.
- **Permanence**: Struktur ridge dan valley sidik jari tetap stabil sepanjang hidup, kecuali terjadi trauma fisik berat.
- **Acceptability**: Sidik jari non-intrusive dan umum diterima masyarakat sebagai metode identifikasi.
- **Collectability**: Data sidik jari relatif mudah diakuisisi menggunakan sensor optical, capacitive, atau ultrasonic.

Sensor sidik jari optical seperti R307 bekerja dengan prinsip capture gambar sidik jari menggunakan CMOS/CCD sensor dengan pencahayaan LED. Gambar yang diakuisisi kemudian diproses menggunakan algoritma minutiae extraction untuk mengidentifikasi ridge endings dan ridge bifurcations sebagai unique features.

### 2.1.3 Representational State Transfer (REST) API

REST (Representational State Transfer) adalah arsitektur desain software untuk sistem hypermedia distributed yang diperkenalkan oleh Roy Fielding pada tahun 2000. REST API menggunakan HTTP protocol untuk komunikasi client-server dengan prinsip:

- **Statelessness**: Setiap request dari client ke server harus berisi semua informasi yang diperlukan untuk dipahami, tidak ada session state yang disimpan di server.
- **Client-Server Architecture**: Client dan server terpisah dan dapat dikembangkan secara independen.
- **Cacheability**: Response harus didefinisikan sebagai cacheable atau non-cacheable.
- **Uniform Interface**: Resource diidentifikasi menggunakan URI, manipulasi resource melalui representasi, self-descriptive message, dan hypermedia sebagai engine of application state (HATEOAS).

Dalam penelitian ini, REST API diimplementasikan pada file `getdata.php` yang menerima HTTP POST request dari NodeMCU dengan parameter seperti `FingerID`, `Get_Fingerid`, dan `confirm_id`, kemudian mengembalikan response dalam format plain text.

### 2.1.4 NodeMCU ESP8266

NodeMCU adalah open-source firmware dan development kit untuk ESP8266 WiFi SoC (System on Chip) dari Espressif Systems. ESP8266 menawarkan:
- Tensilica L106 32-bit RISC processor dengan clock speed 80 MHz
- 64 KB instruction RAM dan 96 KB data RAM
- 4 MB external SPI flash memory (pada module NodeMCU)
- IEEE 802.11 b/g/n WiFi dengan support WPA/WPA2
- 16 GPIO pins dengan support PWM, I2C, SPI, dan 1-Wire
- Operating voltage 3.0V - 3.6V (typically 3.3V)

Keunggulan ESP8266 dibandingkan solusi WiFi tradisional (seperti menggunakan module WiFi eksternal dengan Arduino) adalah integrasi WiFi dan mikrokontroler dalam single chip dengan harga yang sangat ekonomis, menjadikannya pilihan ideal untuk aplikasi IoT cost-sensitive.

### 2.1.5 PHP dan MySQL

PHP (PHP: Hypertext Preprocessor) adalah server-side scripting language yang didesain khusus untuk web development. PHP menawarkan:
- Cross-platform compatibility (Windows, Linux, macOS)
- Support untuk berbagai database (MySQL, PostgreSQL, SQLite, MongoDB)
- Extensive library dan framework
- Large community support

MySQL adalah open-source relational database management system (RDBMS) yang menggunakan SQL (Structured Query Language). MySQL populer untuk aplikasi web karena:
- Performance tinggi dengan query caching dan indexing
- Scalability untuk handle large datasets
- Security features seperti SSL support dan user privilege management
- Replication capabilities untuk high availability

Kombinasi PHP dan MySQL (sering disebut stack LAMP: Linux, Apache, MySQL, PHP) telah menjadi fondasi untuk berbagai content management system dan web application skala besar.

## 2.2 Penelitian Terkait

### 2.2.1 Sistem Absensi RFID (Rahmad et al., 2020)

Penelitian oleh Rahmad et al. (2020) mengembangkan sistem absensi berbasis RFID (Radio Frequency Identification) untuk institusi pendidikan. Sistem menggunakan kartu RFID sebagai identitas dan NodeMCU untuk komunikasi data ke server. Hasil penelitian menunjukkan efisiensi waktu absensi meningkat, namun sistem masih memiliki kelemahan karena kartu RFID dapat dipindahtangankan dan hilang.

Perbedaan dengan penelitian ini: Sistem yang dikembangkan menggunakan biometrik sidik jari sebagai pengganti kartu RFID, menghilangkan risiko kehilangan kartu dan proxy attendance.

### 2.2.2 Sistem Absensi Face Recognition (Wijaya & Santoso, 2021)

Wijaya dan Santoso (2021) mengembangkan sistem absensi menggunakan pengenalan wajah dengan algoritma Haar Cascade dan Local Binary Pattern Histogram (LBPH). Sistem menggunakan Raspberry Pi dan kamera untuk capture dan recognisi wajah.

Perbedaan dengan penelitian ini: Meskipun face recognition menawarkan contactless authentication, implementasi membutuhkan komputasi lebih tinggi dan biaya hardware lebih mahal (Raspberry Pi vs ESP8266). Penelitian ini menggunakan sidik jari dengan ESP8266 sebagai solusi lebih ekonomis namun tetap akurat.

### 2.2.3 Sistem IoT untuk Smart Office (Kurniawan, 2022)

Kurniawan (2022) merancang sistem IoT untuk smart office yang mencakup access control, environmental monitoring, dan energy management menggunakan ESP32 dan berbagai sensor. Sistem menggunakan protokol MQTT untuk komunikasi dan dashboard Node-RED untuk visualisasi.

Relevansi dengan penelitian ini: Kedua penelitian menggunakan arsitektur IoT dengan ESP family microcontroller, namun penelitian ini fokus spesifik pada sistem absensi biometrik dengan fitur audit trail dan analytics yang lebih komprehensif.

### 2.2.4 Keunggulan Penelitian Ini

Berdasarkan tinjauan penelitian terkait, penelitian ini menawarkan kontribusi sebagai berikut:
1. Integrasi biometrik sidik jari dengan IoT menggunakan platform ekonomis (ESP8266 + R307).
2. Implementasi fitur audit trail lengkap (system logs, device logs, API logs) untuk accountability.
3. Dashboard analytics dengan visualisasi data menggunakan Chart.js untuk analisis pola kehadiran.
4. Export laporan dalam format Excel dan PDF untuk keperluan administrasi formal.
5. Sistem session-based authentication untuk keamanan web application.

## 2.3 Kerangka Pemikiran

Berdasarkan landasan teori dan tinjauan penelitian, kerangka pemikiran penelitian ini dapat digambarkan sebagai berikut:

```
Input: Kebutuhan Sistem Absensi Polsek
   ↓
Process:
  ├─ Hardware Layer (NodeMCU + R307 + OLED)
  ├─ Communication Layer (WiFi + REST API)
  ├─ Application Layer (PHP + MySQL + Chart.js)
  └─ Security Layer (Session Auth + Audit Trail)
   ↓
Output: Sistem Absensi Biometrik IoT
   ↓
Outcome:
  ├─ Efisiensi Administrasi ↑
  ├─ Akurasi Data ↑
  ├─ Real-time Monitoring ✓
  └─ Accountability ↑
```

---

# BAB III
# METODOLOGI PENELITIAN

## 3.1 Model Pengembangan Sistem

Model pengembangan sistem yang digunakan dalam penelitian ini adalah **Model Waterfall** (Classical Waterfall Model). Model ini dipilih karena penelitian bersifat struktural dengan requirement yang telah didefinisikan dengan jelas sejak awal, dan setiap fase dapat diselesaikan secara berurutan sebelum melanjutkan ke fase berikutnya.

Tahapan Model Waterfall yang diterapkan:
1. **Requirements Analysis** - Analisis kebutuhan fungsional dan non-fungsional sistem
2. **System Design** - Perancangan arsitektur sistem, database, dan interface
3. **Implementation** - Coding hardware (Arduino) dan software (PHP/MySQL)
4. **Testing** - Unit testing, integration testing, dan system testing
5. **Deployment** - Instalasi sistem dan pelatihan pengguna

## 3.2 Analisis Kebutuhan Sistem

### 3.2.1 Kebutuhan Fungsional (Functional Requirements)

**FR-01: Autentikasi Pengguna**
Sistem harus menyediakan mekanisme login dengan username dan password untuk mengakses web application.

**FR-02: Manajemen Personel**
Admin dapat menambah, mengedit, menghapus, dan melihat data personel termasuk registrasi sidik jari.

**FR-03: Absensi Biometrik**
Personel dapat melakukan check-in dan check-out menggunakan scan sidik jari pada device.

**FR-04: Monitoring Real-time**
Admin dapat melihat status kehadiran personel secara real-time melalui dashboard.

**FR-05: Laporan dan Export**
Sistem dapat generate laporan absensi dalam format Excel dan PDF dengan filter rentang waktu.

**FR-06: Analytics**
Sistem menyediakan visualisasi grafik untuk analisis pola kehadiran.

**FR-07: Audit Trail**
Sistem mencatat semua aktivitas (login, CRUD operation, device activity) dalam log.

### 3.2.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)

**NFR-01: Performance**
- API response time < 3 detik
- Fingerprint matching accuracy > 95%
- Web page load time < 2 detik

**NFR-02: Security**
- Session-based authentication
- SQL injection prevention
- XSS protection
- IP address tracking

**NFR-03: Usability**
- Interface intuitif dengan navigasi jelas
- Responsive design untuk mobile access
- Display OLED pada device untuk status feedback

**NFR-04: Reliability**
- System uptime 99% selama operational hours
- Data backup capability
- Error handling dan logging

**NFR-05: Scalability**
- Support hingga 127 template sidik jari (sesuai sensor capacity)
- Pagination untuk large dataset
- Database indexing untuk query optimization

## 3.3 Perancangan Sistem

### 3.3.1 Use Case Diagram

**Aktor:**
1. **Admin (Kapolsek)**: Mengelola sistem, monitoring absensi, generate laporan
2. **Personel**: Melakukan absensi dengan scan sidik jari
3. **Device (NodeMCU)**: Mengirim data fingerprint ke server

**Use Cases:**
- UC-01: Login/Logout
- UC-02: Kelola Personel (CRUD)
- UC-03: Registrasi Sidik Jari
- UC-04: Scan Absensi (Check-in/Check-out)
- UC-05: Monitoring Dashboard
- UC-06: Generate Laporan
- UC-07: View Analytics
- UC-08: View Logs

### 3.3.2 Entity Relationship Diagram (ERD)

**Entitas:**
1. **users** - Menyimpan data personel dan fingerprint ID
2. **attendance** - Menyimpan record absensi (check-in/out)
3. **system_logs** - Menyimpan audit trail aktivitas admin
4. **device_logs** - Menyimpan log aktivitas dari device
5. **api_logs** - Menyimpan log API calls

**Relasi:**
- users (1) --- (N) attendance
- users (1) --- (N) system_logs

### 3.3.3 Data Flow Diagram (DFD)

**DFD Level 0 (Context Diagram):**

External Entities:
- Admin (Kapolsek)
- Personel

Processes:
- Sistem Absensi Biometrik

Data Stores:
- Database biometricattendance

Data Flows:
- Login credentials, Personel data, Fingerprint data, Laporan

**DFD Level 1:**

Processes:
- P1: Autentikasi
- P2: Manajemen Personel
- P3: Proses Absensi
- P4: Generate Laporan
- P5: Monitoring dan Analytics

### 3.3.4 Arsitektur Sistem

**Layer 1 - Physical Layer (Hardware):**
- NodeMCU ESP8266 sebagai main controller
- Sensor R307 untuk fingerprint acquisition
- OLED SSD1306 untuk display status
- WiFi module (built-in ESP8266) untuk konektivitas

**Layer 2 - Communication Layer:**
- HTTP REST API untuk device-to-server communication
- JSON/text format untuk data exchange
- Local WiFi network (LAN)

**Layer 3 - Application Layer:**
- Apache web server (XAMPP)
- PHP 7.4+ untuk server-side scripting
- MySQL/MariaDB untuk data persistence
- Chart.js untuk data visualization

**Layer 4 - Presentation Layer:**
- HTML5, CSS3, JavaScript
- Responsive design dengan CSS Grid/Flexbox
- Font Awesome untuk icons

## 3.4 Perancangan Database

### 3.4.1 Tabel users
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    finger_id INT NOT NULL UNIQUE,
    email VARCHAR(100),
    phone VARCHAR(20),
    add_fingerid TINYINT(1) DEFAULT 0,
    del_fingerid TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3.4.2 Tabel attendance
```sql
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    checkin_time DATETIME NOT NULL,
    checkout_time DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 3.4.3 Tabel system_logs
```sql
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3.4.4 Tabel device_logs
```sql
CREATE TABLE device_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_id VARCHAR(50) DEFAULT 'DEVICE_001',
    action VARCHAR(50) NOT NULL,
    finger_id INT,
    status VARCHAR(20),
    message TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3.4.5 Tabel api_logs
```sql
CREATE TABLE api_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    endpoint VARCHAR(100) NOT NULL,
    method VARCHAR(10) NOT NULL,
    request_data TEXT,
    response_data TEXT,
    ip_address VARCHAR(45),
    response_time_ms INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 3.5 Perancangan Interface

### 3.5.1 Web Interface

**Halaman Login:**
- Form input username dan password
- Login button
- Error message handling

**Halaman Dashboard (index.php):**
- Statistik cards (total personel, hadir hari ini, terlambat)
- Filter tanggal dan search
- Tabel riwayat absensi dengan pagination
- Status badge (checked-in, completed, late)

**Halaman Manage Users:**
- Form tambah personel
- Tabel list personel dengan action buttons
- Modal konfirmasi delete
- Panduan pendaftaran sidik jari

**Halaman Analytics:**
- Date range filter (7, 14, 30, 90 hari)
- Line chart: daily attendance
- Bar chart: check-in distribution by hour
- Pie chart: status distribution
- Top 10 personel table

**Halaman Logs:**
- Tab navigation (System, Device, API)
- Filter by date
- Tabel logs dengan pagination
- Color-coded status badges

### 3.5.2 Device Interface (OLED)

**Layar Standby:**
```
┌────────────────┐
│  POLSEK ABC    │
│                │
│ Tempelkan Jari │
│                │
│ [WiFi: ON]     │
└────────────────┘
```

**Layar Scanning:**
```
┌────────────────┐
│   SCANNING...  │
│                │
│      👆        │
│                │
│  [Progress]    │
└────────────────┘
```

**Layar Success:**
```
┌────────────────┐
│     ✅         │
│                │
│  SELAMAT DATANG│
│  [NAMA USER]   │
│                │
│  08:15:30 WIB  │
└────────────────┘
```

## 3.6 Rencana Pengujian

### 3.6.1 Unit Testing

| Modul | Test Case | Expected Result |
|-------|-----------|-----------------|
| Autentikasi | Valid login | Session created, redirect dashboard |
| Autentikasi | Invalid password | Error message, stay on login |
| CRUD User | Add valid user | User created, logged |
| CRUD User | Add duplicate finger_id | Error, reject duplicate |
| API | Valid fingerprint ID | Return user data |
| API | Invalid fingerprint ID | Return "Invalid User" |

### 3.6.2 Integration Testing

| Scenario | Test Description |
|----------|------------------|
| Device-Server | Device POST fingerprint, server record attendance |
| Web-DB | Add user via web, verify in database |
| Export | Generate Excel/PDF, verify file integrity |
| Analytics | Filter date range, verify chart update |

### 3.6.3 System Testing

| Test Category | Metrics | Target |
|---------------|---------|--------|
| Performance | API response time | < 3 detik |
| Performance | Page load time | < 2 detik |
| Performance | Database query | < 1 detik |
| Security | SQL injection | Blocked |
| Security | XSS attack | Blocked |
| Usability | Task completion rate | > 90% |

### 3.6.4 User Acceptance Testing (UAT)

Responden: Kapolsek dan 5 personel Polsek

Scenario:
1. Login sebagai admin
2. Tambah 3 personel baru
3. Simulasi absensi check-in/out
4. Generate laporan mingguan
5. View analytics dashboard

Success Criteria:
- Semua scenario dapat diselesaikan tanpa bantuan
- Subjective satisfaction rating > 4/5
- Error rate < 5%

## 3.7 Jadwal Penelitian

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

---

**DAFTAR PUSTAKA**

Atzori, L., Iera, A., & Morabito, G. (2010). The Internet of Things: A Survey. *Computer Networks*, 54(15), 2787-2805.

Fielding, R. T. (2000). *Architectural Styles and the Design of Network-based Software Architectures* (Doctoral dissertation). University of California, Irvine.

Jain, A. K., Ross, A., & Prabhakar, S. (2004). An Introduction to Biometric Recognition. *IEEE Transactions on Circuits and Systems for Video Technology*, 14(1), 4-20.

Kurniawan, A. (2022). Rancang Bangun Sistem IoT untuk Smart Office menggunakan ESP32. *Jurnal Teknologi Informasi*, 18(2), 45-56.

Pressman, R. S., & Maxim, B. R. (2015). *Software Engineering: A Practitioner's Approach* (8th ed.). McGraw-Hill Education.

Rahmad, H., Susanto, A., & Wijaya, R. (2020). Sistem Absensi Berbasis RFID Menggunakan NodeMCU. *Proceedings of National Conference on Information Technology*, 123-128.

Sommerville, I. (2016). *Software Engineering* (10th ed.). Pearson.

Wijaya, K., & Santoso, T. (2021). Implementasi Face Recognition untuk Sistem Absensi menggunakan Raspberry Pi. *Jurnal Informatika*, 15(1), 67-78.

---

*Proposal ini disusun untuk memenuhi persyaratan Seminar Proposal Tugas Akhir.*

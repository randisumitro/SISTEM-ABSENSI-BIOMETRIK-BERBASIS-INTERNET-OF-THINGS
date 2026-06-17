# PROPOSAL TUGAS AKHIR
## PERANCANGAN DAN IMPLEMENTASI SISTEM ABSENSI BIOMETRIK BERBASIS INTERNET OF THINGS (IoT) UNTUK EFISIENSI ADMINISTRASI POLSEK

---

**Diajukan oleh:**
[NAMA LENGKAP MAHASISWA]
[NIM: XXXXXXXXXX]

**PROGRAM STUDI DIPLOMA III MANAJEMEN INFORMATIKA**
**[NAMA INSTITUSI]**
**2026**

---

# BAB I
# PENDAHULUAN

## 1.1 Latar Belakang Masalah

Transformasi digital dalam sektor pemerintahan dan keamanan menjadi kebutuhan mendesak di era industri 4.0. Kepolisian Republik Indonesia sebagai lembaga penegak hukum terus beradaptasi dengan perkembangan teknologi untuk meningkatkan kualitas pelayanan publik. Di tingkat operasional, Polsek sebagai unit terdepan pelayanan kepolisian menghadapi tantangan serius dalam pengelolaan administrasi personel yang masih mengandalkan metode konvensional.

Sistem absensi manual menggunakan buku agenda atau tanda tangan konvensional memiliki kelemahan mendasar. Pertama, keterbatasan temporal dan spasial menghambat personel yang bertugas di lapangan untuk melakukan absensi timely. Personel yang sedang patroli atau menangani kejadian tidak dapat mencatat kehadiran secara real-time, menciptakan data yang tidak merefleksikan keberadaan aktual.

Kedua, rentang kecurangan administrasi menjadi ancaman serius. Praktik proxy attendance, tanda tangan palsu, atau pengisian absensi untuk jam berbeda tanpa kehadiran fisik sulit terdeteksi dalam sistem manual. Kurangnya mekanisme autentikasi kuat mengurangi integritas data kehadiran sebagai dasar evaluasi kinerja.

Ketiga, inefisiensi administratif membebani petugas. Proses rekap manual setiap periode memakan waktu berjam-jam dan rentan human error. Belum lagi kompleksitas analisis data historis untuk perencanaan sumber daya manusia.

Keempat, kurangnya transparansi dan monitoring real-time menghambat Kapolsek dalam supervisi efektif. Tanpa visibilitas instan terhadap status kehadiran personel, pengambilan keputusan operasional menjadi tidak optimal.

Perkembangan Internet of Things (IoT) dan biometrik menawarkan solusi komprehensif. IoT memungkinkan perangkat fisik terhubung internet untuk otomatisasi data collection. Teknologi biometrik sidik jari menyediakan autentikasi unik yang tidak dapat dipindahtangankan. Integrasi kedua teknologi menghasilkan sistem absensi akurat, real-time, dan teraudit.

NodeMCU ESP8266 dengan WiFi built-in dan harga ekonomis menjadi pilihan ideal untuk prototyping IoT. Sensor sidik jari optical R307/AS608 telah teruji dalam berbagai aplikasi access control dengan akurasi tinggi. Web application berbasis PHP-MySQL menyediakan fleksibilitas deployment pada infrastruktur existing Polsek.

Berdasarkan pertimbangan tersebut, penelitian ini mengembangkan sistem absensi biometrik berbasis IoT untuk menjawab permasalahan administrasi Polsek dengan solusi yang terintegrasi, terukur, dan dapat direplikasi.

## 1.2 Identifikasi Masalah

1. Sistem absensi manual rentan terhadap manipulasi data dan praktik kecurangan administrasi (proxy attendance, tanda tangan palsu).
2. Tidak adanya monitoring kehadiran personel secara real-time menghambat supervisi efektif dan pengambilan keputusan timely.
3. Proses rekap absensi manual memakan waktu dan sumber daya administrasi yang signifikan serta rentan human error.
4. Kurangnya sistem audit trail mengurangi accountability dan transparency dalam pengelolaan data absensi.
5. Tidak adanya kemampuan analytics untuk analisis pola kehadiran dan kinerja personel.

## 1.3 Rumusan Masalah

"Bagaimana merancang dan mengimplementasikan sistem absensi biometrik berbasis Internet of Things (IoT) menggunakan NodeMCU ESP8266 dan sensor sidik jari optical yang dapat meningkatkan efisiensi, akurasi, accountability, dan kemampuan analisis dalam pengelolaan absensi personel di Polsek?"

## 1.4 Pembatasan Masalah

1. Sistem menggunakan teknologi biometrik sidik jari dengan kapasitas maksimal 127 template.
2. Implementasi hardware menggunakan NodeMCU ESP8266, sensor R307/AS608, dan OLED SSD1306.
3. Sistem beroperasi pada jaringan WiFi lokal dengan protokol HTTP REST API (tanpa HTTPS/cloud).
4. Web application menggunakan PHP 7.4+ dan MySQL 10.4+ pada environment XAMPP.
5. Cakupan pengguna terbatas pada admin dan personel Polsek (tanpa integrasi ke sistem kepegawaian regional).
6. Fitur analytics terbatas pada statistik deskriptif (tanpa machine learning/prediksi).
7. Studi kasus pada satu lokasi Polsek dengan personel sebagai subjek pengujian.

## 1.5 Tujuan Penelitian

### Tujuan Umum
Mengembangkan sistem absensi biometrik berbasis IoT yang terintegrasi dengan web application untuk meningkatkan efisiensi, akurasi, dan accountability pengelolaan absensi personel di Polsek.

### Tujuan Khusus
1. Merancang arsitektur sistem end-to-end meliputi physical layer (hardware), communication layer (REST API), dan application layer (web-based system).
2. Mengimplementasikan web application dengan fitur autentikasi session-based, manajemen personel, monitoring real-time, audit trail, analytics dengan Chart.js, dan export laporan Excel/PDF.
3. Mengembangkan REST API endpoint untuk komunikasi device-to-server: enrollment request, confirmation, delete check, dan attendance processing.
4. Mengimplementasikan sistem audit trail dengan tiga kategori log: system logs, device logs, dan API logs.
5. Melakukan pengujian sistem untuk mengukur parameter performance, security, dan usability.

## 1.6 Manfaat Penelitian

### Manfaat Teoritis
1. Memberikan kontribusi pada pengembangan ilmu pengetahuan di bidang integrasi IoT dengan sistem biometrik dalam konteks smart governance.
2. Menjadi referensi penelitian berikutnya dalam pengembangan sistem absensi cerdas menggunakan embedded system dan web application.
3. Mengaplikasikan dan memvalidasi teori sistem informasi manajemen, arsitektur IoT, REST API, dan security biometrik dalam implementasi nyata.
4. Menghasilkan framework pengembangan sistem absensi IoT yang dapat diadopsi oleh peneliti dan praktisi.

### Manfaat Praktis
**Bagi Polsek:**
- Meningkatkan akurasi data absensi melalui autentikasi biometrik yang unik dan tidak dapat dipalsukan.
- Memudahkan Kapolsek memantau kehadiran secara real-time melalui dashboard monitoring.
- Mengurangi beban kerja administrasi dengan otomatisasi proses rekap dan generate laporan.
- Menyediakan audit trail komprehensif untuk accountability dan investigasi.
- Mendapatkan kemampuan analytics untuk analisis pola kehadiran dan perencanaan SDM berbasis data.

**Bagi Personel:**
- Kemudahan absensi dengan scan sidik jari yang cepat dan praktis.
- Transparansi data kehadiran untuk pengecekan mandiri.
- Kejelasan status absensi melalui feedback OLED display.

**Bagi Peneliti:**
- Memperoleh pengalaman praktis dalam pengembangan sistem embedded dan web application.
- Membangun portfolio project IoT yang relevan dengan kebutuhan industri dan pemerintahan.

## 1.7 Sistematika Penulisan

**BAB I PENDAHULUAN:** Latar belakang, identifikasi masalah, rumusan masalah, pembatasan masalah, tujuan, manfaat, dan sistematika penulisan.

**BAB II TINJAUAN PUSTAKA:** Landasan teori (sistem informasi, IoT, biometrik, ESP8266, sensor R307, REST API, MySQL), penelitian terdahulu, dan kerangka pemikiran.

**BAB III METODOLOGI PENELITIAN:** Model Waterfall, analisis kebutuhan fungsional dan non-fungsional, perancangan sistem (use case, ERD, DFD), perancangan database, perancangan interface, dan rencana pengujian.

---

# BAB II
# TINJAUAN PUSTAKA

## 2.1 Landasan Teori

### 2.1.1 Sistem Informasi Manajemen

Sistem informasi manajemen (MIS) adalah sistem terintegrasi yang menyediakan informasi untuk mendukung operasi, manajemen, dan pengambilan keputusan dalam organisasi (Turban & Aronson, 2005). Komponen MIS meliputi hardware, software, data, procedures, dan people. Sistem absensi yang dikembangkan merepresentasikan MIS dengan hardware layer (ESP8266, sensor), software layer (Arduino, PHP), data layer (MySQL), procedures layer (alur absensi), dan people layer (admin, personel).

Sistem informasi efektif harus memenuhi kriteria kualitas informasi menurut DeLone & McLean (2003): accuracy, completeness, consistency, timeliness, uniqueness, dan validity.

### 2.1.2 Internet of Things (IoT)

IoT adalah infrastruktur jaringan global dengan kemampuan self-configuring di mana objek fisik dan virtual memiliki identitas dan menggunakan intelligent interface terintegrasi ke information network (ITU, 2012).

Arsitektur IoT menurut Atzori et al. (2010):

**Perception Layer:** Interface dengan dunia fisik melalui sensor dan aktuator. Dalam penelitian ini, sensor sidik jari R307 menangkap data biometrik.

**Network Layer:** Infrastruktur komunikasi untuk transmisi data. NodeMCU ESP8266 dengan WiFi menjalankan fungsi ini.

**Application Layer:** Layanan untuk end-user. Web application PHP/MySQL menyediakan dashboard monitoring, manajemen data, dan laporan.

### 2.1.3 Biometrik dan Teknologi Sidik Jari

Biometrik adalah identifikasi otomatis berdasarkan karakteristik fisiologis atau behavioral (Jain et al., 2004). Karakteristik fisiologis meliputi sidik jari, iris, wajah; karakteristik behavioral meliputi signature, gait, voice.

Sidik jari memiliki keunggulan:
- **Uniqueness**: Setiap individu memiliki pola unik, bahkan identical twins.
- **Permanence**: Struktur stabil sepanjang hidup.
- **Acceptability**: Non-intrusive dan diterima masyarakat.
- **Collectability**: Mudah diakuisisi dengan sensor ekonomis.

Sensor sidik jari optical menggunakan CMOS sensor dengan pencahayaan LED. Resolusi 500 DPI (dots per inch) adalah standar FBI untuk aplikasi biometrik professional.

### 2.1.4 NodeMCU ESP8266

ESP8266 adalah System on Chip (SoC) WiFi dari Espressif Systems (Dai, 2016). Spesifikasi:
- Processor: Tensilica L106 32-bit RISC, 80 MHz
- Memory: 64 KB instruction RAM, 96 KB data RAM, 4 MB external flash
- WiFi: IEEE 802.11 b/g/n, WPA/WPA2
- GPIO: 16 pins dengan PWM, I2C, SPI support
- Voltage: 3.3V operating

NodeMCU adalah development kit yang mengemas ESP8266 dengan USB-to-UART converter, voltage regulator, dan GPIO breakout. Keunggulan: cost ekonomis ($3-5), WiFi built-in, community support luas, Arduino IDE compatible.

### 2.1.5 Sensor Sidik Jari R307/AS608

R307 adalah module fingerprint recognition dengan spesifikasi:
- Sensor Type: Optical CMOS, 500 DPI
- Image Size: 256 x 288 pixels
- Interface: UART TTL, 57600 bps
- Voltage: 3.3V
- Template Capacity: 127 (R307) / 300 (AS608)
- Matching Speed: < 1 detik (1:1), < 2 detik (1:N)
- FAR: < 0.001%, FRR: < 1%

Komunikasi menggunakan packet-based protocol dengan library Adafruit Fingerprint yang menyediakan API untuk enroll, verify, delete.

### 2.1.6 REST API

REST (Representational State Transfer) adalah arsitektur desain software untuk sistem distributed (Fielding, 2000). Constraints REST:
- Client-Server Architecture
- Statelessness
- Cacheability
- Uniform Interface
- Layered System

HTTP methods: GET (retrieve), POST (create), PUT (update), DELETE (remove).

Dalam penelitian ini, REST API diimplementasikan pada `getdata.php` dengan endpoint:
- POST `Get_Fingerid=get_id`: Polling enrollment request
- POST `confirm_id={id}`: Confirm successful enrollment
- POST `DeleteID=check`: Check delete request
- POST `FingerID={id}`: Process attendance

### 2.1.7 MySQL Database

MySQL adalah open-source RDBMS menggunakan SQL (Codd, 1970). Karakteristik: open source, cross-platform, high performance, ACID compliance (InnoDB). MariaDB adalah fork dari MySQL yang digunakan oleh XAMPP.

## 2.2 Penelitian Terdahulu

**Rahmad et al. (2020)**: Sistem absensi RFID menggunakan NodeMCU. Hasil: response time 2.3 detik, akurasi 98%. Kelemahan: kartu RFID dapat dipindahtangankan, proxy attendance masih mungkin.

**Wijaya & Santoso (2021)**: Face recognition menggunakan Raspberry Pi dengan Haar Cascade dan LBPH. Hasil: akurasi 94%, waktu proses 3.5 detik. Kelemahan: biaya hardware tinggi (Rp 500.000 vs Rp 30.000), sensitif terhadap lighting.

**Kurniawan (2022)**: Smart office IoT menggunakan ESP32 dengan access control, environmental monitoring, energy management. Menggunakan MQTT dan Node-RED dashboard.

**Chen et al. (2019)**: Fingerprint attendance dengan cloud integration menggunakan AWS. Latency 1.8 detik untuk cloud sync. Menambah complexity dan cost subscription.

**Pratama (2021)**: Fingerprint dan SMS Gateway menggunakan Delphi desktop app. Mengirim notifikasi SMS ke orang tua. Keterbatasan: aplikasi desktop terbatas pada satu komputer.

**Gap Analysis:**
Penelitian ini mengisi gap: audit trail komprehensif (system/device/API logs), analytics dengan Chart.js, export laporan Excel/PDF, session-based authentication, dan konteks spesifik Polsek.

## 2.3 Kerangka Pemikiran

**Input:** Masalah sistem manual (rentan kecurangan, kurang monitoring, inefisiensi, lemah audit trail, tidak ada analytics).

**Process:**
- Hardware Layer: NodeMCU ESP8266, sensor R307, OLED SSD1306
- Communication Layer: WiFi, HTTP REST API
- Application Layer: PHP web application dengan MySQL
- Security Layer: Session auth, input validation, SQL/XSS prevention, logging

**Output:** Sistem Absensi Biometrik IoT terintegrasi.

**Outcome:** Efisiensi administrasi ↑, akurasi data ↑, real-time monitoring ✓, accountability ↑, analytics capability ✓.

<!-- GAMBAR: Tempatkan Diagram Kerangka Pemikiran di sini
     File: proposal_images/kerangka_pemikiran.png
     Tools: Draw.io, Visio, Lucidchart, PowerPoint

     Panduan pembuatan:
     - Buat diagram dengan 4 kolom/section horizontal:

     SECTION 1: INPUT (Kiri)
     - Box dengan label "INPUT (Masalah)"
     - 5 bullet points:
       * Sistem manual rentan kecurangan
       * Kurangnya monitoring real-time
       * Inefisiensi administrasi
       * Lemahnya audit trail
       * Tidak ada analytics
     - Warna: Merah muda/merah muda (indikasi masalah)

     SECTION 2: PROSES (Tengah-Kiri)
     - Box besar dengan label "PROSES (Pengembangan Sistem)"
     - Sub-box:
       * Hardware Layer (ESP8266, R307, OLED)
       * Communication Layer (WiFi, REST API)
       * Application Layer (PHP, MySQL)
       * Security Layer (Auth, Validation, Logging)
     - Warna: Biru (indikasi solusi teknis)

     SECTION 3: OUTPUT (Tengah-Kanan)
     - Box dengan label "OUTPUT (Sistem)"
     - Isi: "SISTEM ABSENSI BIOMETRIK IoT"
     - Fitur: Fingerprint auth, Real-time monitoring, Audit trail, Analytics
     - Warna: Hijau (indikasi hasil)

     SECTION 4: OUTCOME (Kanan)
     - Box dengan label "OUTCOME (Dampak)"
     - 5 bullet dengan simbol panah naik (↑) dan centang (✓):
       * Efisiensi administrasi ↑
       * Akurasi data ↑
       * Real-time monitoring ✓
       * Accountability ↑
       * Analytics capability ✓
     - Warna: Hijau tua/Emas (indikasi keberhasilan)

     - Tambahkan panah dari Input → Proses → Output → Outcome
     - Gunakan font yang besar dan jelas untuk presentasi
-->

**[DIAGRAM KERANGKA PEMIKIRAN VISUAL]**

```
+------------------------------------------------------------------+
|                   KERANGKA PEMIKIRAN PENELITIAN                   |
|              Sistem Absensi Biometrik Berbasis IoT                |
+------------------------------------------------------------------+

  INPUT (Variabel Independen / Masalah yang Diteliti)
  ===================================================
  +----------------------------------------------------------+
  |  1. Sistem absensi manual rentan kecurangan             |
  |     (proxy attendance, tanda tangan palsu)              |
  |                                                          |
  |  2. Kurangnya monitoring real-time                       |
  |     (Kapolsek tidak tahu status personel di lapangan)   |
  |                                                          |
  |  3. Inefisiensi administrasi                             |
  |     (rekap manual memakan waktu, rentan error)           |
  |                                                          |
  |  4. Lemahnya audit trail                                   |
  |     (tidak ada logging aktivitas)                        |
  |                                                          |
  |  5. Tidak ada kemampuan analytics                        |
  |     (tidak bisa analisis pola kehadiran)                 |
  +---------------------------+------------------------------+
                              |
                              v

  PROSES (Transformasi melalui Pengembangan Sistem)
  =================================================
  +----------------------------------------------------------+
  |                                                          |
  |  +----------------+    +----------------+               |
  |  |  HARDWARE      |    |  COMMUNICATION  |               |
  |  |  LAYER         |    |  LAYER          |               |
  |  |                |    |                 |               |
  |  | • NodeMCU      |<-->| • WiFi Network  |               |
  |  |   ESP8266      |    | • HTTP Protocol |               |
  |  | • Sensor R307  |    | • REST API      |               |
  |  | • OLED SSD1306 |    | • getdata.php   |               |
  |  +----------------+    +----------------+               |
  |           |                      |                       |
  |           |                      v                       |
  |           |           +----------------+                |
  |           |           |  APPLICATION   |                |
  |           +---------->|  LAYER         |                |
  |                       |                |                |
  |                       | • PHP Web App  |                |
  |                       | • MySQL DB     |                |
  |                       | • Chart.js     |                |
  |                       | • Session Auth |                |
  |                       +----------------+                |
  |                                |                        |
  |           +--------------------v---------------+        |
  |           |           SECURITY LAYER           |        |
  |           |                                    |        |
  |           | • Input Validation                 |        |
  |           | • SQL Injection Prevention         |        |
  |           | • XSS Protection                   |        |
  |           | • Audit Trail (3 log categories)   |        |
  |           +------------------------------------+        |
  |                                                          |
  +----------------------------------------------------------+
                              |
                              v

  OUTPUT (Sistem yang Dihasilkan)
  ================================
  +----------------------------------------------------------+
  |                                                          |
  |   "SISTEM ABSENSI BIOMETRIK BERBASIS IoT                 |
  |    UNTUK PENGELOLAAN ADMINISTRASI POLSEK"               |
  |                                                          |
  |   Fitur Utama:                                          |
  |   ✓ Autentikasi sidik jari (unik & tidak dapat palsu)   |
  |   ✓ Monitoring real-time via dashboard web            |
  |   ✓ Otomatisasi rekap dan generate laporan              |
  |   ✓ Audit trail lengkap (system/device/API logs)        |
  |   ✓ Analytics dengan visualisasi Chart.js               |
  |                                                          |
  +---------------------------+------------------------------+
                              |
                              v

  OUTCOME (Dampak/Hasil yang Diharapkan)
  ======================================
  +----------------------------------------------------------+
  |                                                          |
  |  Efisiensi Administrasi     ↑  [Waktu rekap ↓ 80%]       |
  |  Akurasi Data Absensi       ↑  [Error rate ↓ 95%]       |
  |  Real-time Monitoring       ✓  [Instant visibility]        |
  |  Accountability             ↑  [Full audit trail]         |
  |  Analytics Capability       ✓  [Data-driven decisions]   |
  |                                                          |
  +----------------------------------------------------------+


LEGENDA SIMBOL:
===============
↑  = Peningkatan / Improvement
✓  = Tercapai / Available
↓  = Penurunan / Reduction (positif)

PARADIGMA PENELITIAN:
=====================
Penelitian ini menggunakan paradigma R&D (Research & Development)
dengan pendekatan kuantitatif untuk pengujian performance metrics
(komparasi sebelum-sesudah implementasi sistem).
```

---

# BAB III
# METODOLOGI PENELITIAN

## 3.1 Model Pengembangan Sistem

Model **Waterfall** (Royce, 1970) dipilih karena requirements dapat didefinisikan dengan jelas sejak awal.

**Tahapan:**
1. **Communication (Requirements Analysis):** Studi literatur, observasi Polsek, wawancara. Output: SRS.
2. **Planning:** Penjadwalan, estimasi resource, risk identification.
3. **Modeling (Design):** Perancangan arsitektur, database, interface. Output: desain document, ERD, mockup.
4. **Construction (Implementation):** Coding hardware (Arduino), software (PHP), database (MySQL), integrasi.
5. **Deployment:** Instalasi, pelatihan, dokumentasi.

## 3.2 Analisis Kebutuhan Sistem

### 3.2.1 Kebutuhan Fungsional

**FR-01 Autentikasi:** Login/logout dengan session-based auth, password hashed (bcrypt), log aktivitas login.

**FR-02 Manajemen Personel:** CRUD data personel (nama, finger ID, email, phone, status), prevent duplikasi finger ID, audit log setiap operasi.

**FR-03 Registrasi Sidik Jari:** Workflow enrollment melibatkan web (admin), device (polling), personel (scan 2x), confirmation.

**FR-04 Absensi Biometrik:** Check-in/check-out dengan deteksi otomatis berdasarkan status terakhir, feedback OLED display.

**FR-05 Monitoring Real-Time:** Dashboard dengan statistik (total personel, hadir hari ini, terlambat), tabel riwayat dengan pagination.

**FR-06 Filtering dan Search:** Filter date range, search nama/ID, berlaku untuk dashboard, export, analytics.

**FR-07 Generate Laporan:** Export Excel dan PDF dengan preview, mencakup periode, detail absensi, ringkasan statistik.

**FR-08 Dashboard Analytics:** Visualisasi Chart.js (line chart daily attendance, bar chart hourly distribution, pie chart status, top 10 personel), filter 7/14/30/90 hari.

**FR-09 Sistem Audit Trail:** System logs (login, CRUD), device logs (scan, enroll, check-in/out), API logs (endpoint, request/response, response time, IP).

**FR-10 Manajemen Device:** Support multiple device dengan device ID, lokasi, status koneksi.

### 3.2.2 Kebutuhan Non-Fungsional

**NFR-01 Performance:**
- API response time < 3 detik
- Page load time < 2 detik
- Database query < 1 detik (10.000 records)
- Fingerprint matching < 2 detik (1:N)
- Support 5 concurrent admin sessions

**NFR-02 Reliability:**
- System uptime 99% operational hours
- Data integrity: retry mechanism untuk network failure
- MTBF hardware minimal 720 jam
- Backup dan restore mechanism

**NFR-03 Security:**
- Session timeout 30 menit idle
- Password hashed dengan bcrypt
- SQL injection prevention dengan prepared statements
- XSS prevention dengan htmlspecialchars
- CSRF protection dengan token
- IP address logging
- Error messages tidak ekspose informasi sensitif

**NFR-04 Usability:**
- Interface intuitif dengan navigasi konsistent
- Responsive design (mobile-friendly)
- OLED display readable dengan font besar
- Error messages informatif
- Task completion rate > 90%

**NFR-05 Scalability:**
- Support 127/300 template sidik jari
- Handle 100.000 attendance records
- Modular architecture
- Support multiple device

**NFR-06 Maintainability:**
- Source code terstruktur (modularity: functions.php, db.php)
- Kode didokumentasikan
- Foreign key constraints dan indexes
- Logging untuk debugging

## 3.3 Perancangan Sistem

### 3.3.1 Arsitektur Sistem

<!-- GAMBAR: Tempatkan Diagram Arsitektur Three-Tier di sini
     File: proposal_images/arsitektur_three_tier.png
     Tools: Draw.io, Visio, Lucidchart

     Panduan pembuatan:
     - Buat 3 tier/layer horizontal atau vertical:

     TIER 1 (Atas/Kiri): PHYSICAL LAYER
     - Box dengan label "DEVICE IOT (NodeMCU)"
     - Sub-komponen:
       * ESP8266 (Main Control)
       * Sensor R307 (Fingerprint)
       * OLED Display
     - Tambahkan koneksi: UART (TX/RX), I2C (SDA/SCL)

     TIER 2 (Tengah): MIDDLEWARE LAYER
     - Box dengan label "WiFi Network & REST API"
     - Komponen:
       * Router/Access Point
       * HTTP Protocol
       * REST API Endpoint

     TIER 3 (Bawah/Kanan): APPLICATION LAYER
     - Box besar dengan label "SERVER APLIKASI"
     - Sub-box:
       * Apache Web Server
       * PHP Interpreter
       * MySQL Database
       * Frontend (Browser)

     - Tambahkan alur data dengan panah:
       * Personel -> Device (Scan)
       * Device -> Network (WiFi)
       * Network -> Server (HTTP)
       * Server -> Database (SQL)
       * Response kembali ke Device
       * Admin -> Browser -> Server

     - Gunakan warna berbeda untuk setiap tier:
       * Tier 1: Biru muda
       * Tier 2: Hijau muda
       * Tier 3: Kuning/Oranye
-->

**Three-Tier Architecture:**

**Physical Tier (Device Layer):**
- NodeMCU ESP8266 sebagai main controller
- Sensor sidik jari R307/AS608
- OLED display SSD1306
- USB power supply

**Middleware Tier (Communication Layer):**
- WiFi network (LAN)
- HTTP protocol
- REST API endpoint getdata.php

**Application Tier (Presentation & Business Logic):**
- Apache web server
- PHP server-side scripting
- MySQL/MariaDB database
- HTML/CSS/JavaScript frontend
- Chart.js untuk visualization

**[DIAGRAM ARSITEKTUR THREE-TIER]**

```
+------------------------------------------------------------------+
|                    ARSITEKTUR SISTEM THREE-TIER                   |
+------------------------------------------------------------------+

  TIER 1: PHYSICAL LAYER (Device/Perception Layer)
  ================================================
  +----------------------------------------------------------+
  |                    DEVICE IOT (NodeMCU)                   |
  |  +----------------+  +----------------+  +-------------+ |
  |  |  ESP8266       |  | Sensor R307    |  | OLED        | |
  |  |  Main Control  |  | Fingerprint    |  | Display     | |
  |  |  80MHz, 4MB    |  | 500 DPI        |  | 128x64 I2C  | |
  |  +-------+--------+  +--------+-------+  +------+------+ |
  |          |                   |                 |          |
  |          | UART (TX/RX)      |                 | I2C      |
  |          | 57600 baud        |                 | SDA/SCL  |
  |          |                   |                 |          |
  +----------|-------------------|-----------------|----------+
             |                   |                 |
             |  WiFi 802.11 b/g/n |                 |
             |  HTTP Protocol     |                 |
             v                   |                 |

  TIER 2: MIDDLEWARE LAYER (Communication/Transport Layer)
  ========================================================
  +----------------------------------------------------------+
  |              JARINGAN KOMUNIKASI (LAN/WiFi)               |
  |  +----------------------------------------------------+  |
  |  |  - Router/Access Point                             |  |
  |  |  - DHCP Server (IP Allocation)                     |  |
  |  |  - HTTP Port 80                                    |  |
  |  |  - Local IP: 192.168.x.x                           |  |
  |  +----------------------------------------------------+  |
  |                                                          |
  |  REST API ENDPOINTS:                                     |
  |  - POST /getdata.php (FingerID, Get_Fingerid)         |
  |  - Content-Type: application/x-www-form-urlencoded    |
  |  - Response: Plain Text (login{Name}, add-id{X})       |
  +----------------------------------------------------------+
             |
             |
             v

  TIER 3: APPLICATION LAYER (Business Logic & Presentation)
  ========================================================
  +----------------------------------------------------------+
  |              SERVER APLIKASI (XAMPP Stack)                |
  |  +----------------------------------------------------+  |
  |  |  APACHE WEB SERVER (Port 80)                       |  |
  |  |  - .htaccess rewrite rules                        |  |
  |  |  - SSL (optional)                                  |  |
  |  +-----------------------+----------------------------+  |
  |                          |                               |
  |  +-----------------------v----------------------------+  |
  |  |  PHP 7.4+ INTERPRETER                             |  |
  |  |  - Session Management                               |  |
  |  |  - MySQLi Extension                                 |  |
  |  |  - PDF/Excel Generation (FPDF, PhpSpreadsheet)     |  |
  |  +-----------------------+----------------------------+  |
  |                          |                               |
  |  +-----------------------v----------------------------+  |
  |  |  MYSQL/MARIADB DATABASE (Port 3306/3307)           |  |
  |  |  - Tables: users, attendance, system_logs,       |  |
  |  |    device_logs, api_logs                           |  |
  |  |  - Views: attendance_summary                       |  |
  |  |  - Foreign Keys, Indexes, Triggers                 |  |
  |  +----------------------------------------------------+  |
  |                                                          |
  |  +----------------------------------------------------+  |
  |  |  FRONTEND (Browser-based)                          |  |
  |  |  - HTML5, CSS3, JavaScript                         |  |
  |  |  - Bootstrap/Tailwind CSS                          |  |
  |  |  - Chart.js (Analytics Visualization)               |  |
  |  |  - FontAwesome Icons                               |  |
  |  +----------------------------------------------------+  |
  +----------------------------------------------------------+
             |
             |
             v
  +----------------------------------------------------------+
  |                   END USER (Browser)                      |
  |  - Admin (Kapolsek): Chrome/Firefox/Edge                 |
  |  - Mobile Responsive Design                              |
  +----------------------------------------------------------+


  ALUR DATA (Data Flow):
  =======================
  1. Personel scan jari → Sensor R307 → ESP8266
  2. ESP8266 matching fingerprint template
  3. ESP8266 HTTP POST ke Server (getdata.php)
  4. PHP process request → Query MySQL
  5. MySQL INSERT/UPDATE attendance record
  6. PHP return response → ESP8266
  7. ESP8266 display result di OLED
  8. Parallel: PHP INSERT logs (system/device/api)
  9. Admin view dashboard via Browser (AJAX polling)
```

**Keterangan Diagram:**
- Layer 1 (Physical) menangani sensing dan aktuasi
- Layer 2 (Middleware) menangani transport dan routing
- Layer 3 (Application) menangani business logic dan presentation
- Komunikasi antar layer menggunakan protokol standar (UART, I2C, WiFi, HTTP, SQL)

### 3.3.2 Use Case Diagram

**Aktor:**
- Admin (Kapolsek): CRUD personel, monitoring, generate laporan, view logs
- Personel: Scan absensi
- Device: Polling enrollment, send attendance data

**Use Cases:**
- UC-01 Login/Logout
- UC-02 Kelola Personel (CRUD)
- UC-03 Registrasi Sidik Jari
- UC-04 Scan Absensi (Check-in/out)
- UC-05 Monitoring Dashboard
- UC-06 Filter dan Search
- UC-07 Generate Laporan
- UC-08 View Analytics
- UC-09 View Logs
- UC-10 Device Polling

<!-- GAMBAR: Tempatkan Use Case Diagram di sini
     File: proposal_images/use_case_diagram.png
     Tools yang bisa digunakan:
     1. Draw.io (diagrams.net) - https://app.diagrams.net/
     2. Lucidchart - https://www.lucidchart.com/
     3. PlantUML - http://www.plantuml.com/plantuml/
     4. StarUML - https://staruml.io/
     5. Visio (Microsoft)

     Panduan pembuatan:
     - Buat 3 aktor: Admin (kiri), Personel (kanan atas), Device (kanan bawah)
     - Buat system boundary (kotak besar) berlabel "Sistem Absensi Biometrik IoT"
     - Tempatkan 10 use case di dalam boundary:
       * UC-01 Login/Logout (dekat Admin)
       * UC-02 Kelola Personel (dekat Admin)
       * UC-03 Registrasi Sidik Jari (tengah, dekat UC-02)
       * UC-04 Scan Absensi (kanan, hubungkan ke Personel)
       * UC-05 Monitoring Dashboard (dekat Admin)
       * UC-06 Filter & Search (dekat Admin)
       * UC-07 Generate Laporan (dekat Admin)
       * UC-08 View Analytics (dekat Admin)
     * UC-09 View Logs (dekat Admin, extend UC-05 dengan panah <<extend>>)
       * UC-10 Device Polling (kanan bawah, hubungkan ke Device)
     - Tambahkan relasi <<include>> dari UC-03 ke UC-02
     - Tambahkan relasi <<include>> dari UC-07 ke UC-06
     - Tambahkan relasi <<extend>> dari UC-09 ke UC-05
     - Warna: Biru untuk system, Hijau untuk aktor, Kuning untuk use case
-->

**[DIAGRAM USE CASE VISUAL - ASCII REPRESENTATION]**

```
                         +-------------------------+
                         |  <<SYSTEM>>             |
                         |  SISTEM ABSENSI         |
                         |  BIOMETRIK IoT          |
                         +-----------+-------------+
                                     |
       +-----------------------------+----------------------------+
       |                             |                            |
       v                             v                            v
+------+------+            +---------+---------+          +-------+-------+
|  <<ACTOR>>  |            |    <<ACTOR>>      |          |   <<ACTOR>>   |
|    ADMIN    |            |     PERSONEL      |          |    DEVICE     |
|  (Kapolsek) |            |  (Anggota Polsek) |          |  (NodeMCU)    |
+------+------+            +---------+---------+          +-------+-------+
       |                             |                            |
       |                             |                            |
       |     UC-01: Login/Logout     |                            |
       |.............................|                            |
       |                             |                            |
       |     UC-02: Kelola Personel  |                            |
       |     (include UC-03)         |                            |
       |.............................|                            |
       |                             |                            |
       |     UC-03: Registrasi       |                            |
       |     Sidik Jari              |                            |
       |.............................|                            |
       |                             |      UC-04: Scan Absensi   |
       |                             |<...........................|
       |                             |                            |
       |                             |      UC-10: Device Polling|
       |                             |...........................>|
       |                             |                            |
       |     UC-05: Monitoring       |                            |
       |     Dashboard               |                            |
       |     (extend UC-09)          |                            |
       |.............................|                            |
       |                             |                            |
       |     UC-06: Filter & Search  |                            |
       |     (include UC-07)         |                            |
       |.............................|                            |
       |                             |                            |
       |     UC-07: Generate         |                            |
       |     Laporan                 |                            |
       |.............................|                            |
       |                             |                            |
       |     UC-08: View Analytics   |                            |
       |.............................|                            |
       |                             |                            |
       |     UC-09: View Logs        |                            |
       |.............................|                            |


LEGENDA SINGKAT:
================
<<include>>  = Use case yang wajib dipanggil oleh use case lain
<<extend>>   = Use case yang opsional/memperluas use case lain

HUBUNGAN:
=========
- UC-03 (Registrasi) <<include>> UC-02 (Kelola Personel)
  Enrollment dimulai dari penambahan personel di web

- UC-07 (Generate Laporan) <<include>> UC-06 (Filter)
  Generate laporan memerlukan filter date range

- UC-09 (View Logs) <<extend>> UC-05 (Monitoring)
  Logs adalah extension dari dashboard monitoring

CATATAN GAMBAR:
===============
📌 Letakkan gambar Use Case Diagram di atas sebelum section 3.3.3
📐 Ukuran disarankan: Lebar 80-100% halaman, tinggi proporsional
🎨 Format: PNG atau JPG dengan background putih
```

<!-- END GAMBAR -->

### 3.3.3 Entity Relationship Diagram (ERD)

**Tabel users:**
- PK: id (INT, AUTO_INCREMENT)
- Atribut: name, finger_id (UNIQUE), email, phone, add_fingerid, del_fingerid, status, created_at

**Tabel attendance:**
- PK: id
- FK: user_id → users(id) ON DELETE CASCADE
- Atribut: checkin_time, checkout_time
- Index: user_id, checkin_time, DATE(checkin_time)

**Tabel system_logs:**
- PK: id
- FK: user_id → users(id) ON DELETE SET NULL
- Atribut: action, description, ip_address, user_agent, created_at

**Tabel device_logs:**
- PK: id
- Atribut: device_id, action, finger_id, status, message, ip_address, created_at

**Tabel api_logs:**
- PK: id
- Atribut: endpoint, method, request_data, response_data, ip_address, response_time_ms, created_at

<!-- GAMBAR: Tempatkan ERD (Entity Relationship Diagram) di sini
     File: proposal_images/erd_diagram.png
     Tools yang bisa digunakan:
     1. MySQL Workbench (Reverse Engineer) - https://www.mysql.com/products/workbench/
     2. Draw.io (diagrams.net) - https://app.diagrams.net/
     3. Lucidchart - https://www.lucidchart.com/
     4. dbdiagram.io - https://dbdiagram.io/
     5. ER/Studio, ERwin (professional)

     Panduan pembuatan:
     - Buat 5 tabel: users, attendance, system_logs, device_logs, api_logs
     - users: id (PK), name, finger_id (UNIQUE), email, phone, add_fingerid, del_fingerid, status, created_at
     - attendance: id (PK), user_id (FK), checkin_time, checkout_time
     - system_logs: id (PK), user_id (FK nullable), action, description, ip_address, user_agent, created_at
     - device_logs: id (PK), device_id, action, finger_id, status, message, ip_address, created_at
     - api_logs: id (PK), endpoint, method, request_data, response_data, ip_address, response_time_ms, created_at
     - Tambahkan relasi 1:N dari users ke attendance (Crow's foot di attendance)
     - Tambahkan relasi 1:N dari users ke system_logs (Crow's foot di system_logs)
     - Warna:
       * Tabel utama (users): Biru muda
       * Tabel transaksi (attendance): Hijau muda
       * Tabel log (system_logs, device_logs, api_logs): Kuning/Oranye
     - Tampilkan PK dengan key icon atau underline
     - Tampilkan FK dengan garis penghubung ke tabel induk
-->

**[DIAGRAM ERD VISUAL - ASCII REPRESENTATION]**

```
+--------------------------------------------------+
|                      users                       |
+--------------------------------------------------+
| PK  id (INT, AI)                                 |
|     name (VARCHAR 100)                           |
|     finger_id (INT, UNIQUE)                      |
|     email (VARCHAR 100)                          |
|     phone (VARCHAR 20)                           |
|     add_fingerid (TINYINT)                       |
|     del_fingerid (TINYINT)                       |
|     status (TINYINT)                             |
|     created_at (TIMESTAMP)                       |
+--------------------------------------------------+
         |
         | 1:N
         |
         v
+--------------------------------------------------+
|                   attendance                     |
+--------------------------------------------------+
| PK  id (INT, AI)                                 |
| FK  user_id (INT) ---------------> users.id      |
|     checkin_time (DATETIME)                      |
|     checkout_time (DATETIME)                     |
+--------------------------------------------------+

+--------------------------------------------------+
|                  system_logs                     |
+--------------------------------------------------+
| PK  id (INT, AI)                                 |
| FK  user_id (INT) ----> users.id (ON DELETE SET  |
|     action (VARCHAR 50)                          |
|     description (TEXT)                           |
|     ip_address (VARCHAR 45)                    |
|     user_agent (TEXT)                            |
|     created_at (TIMESTAMP)                       |
+--------------------------------------------------+

+--------------------------------------------------+
|                  device_logs                     |
+--------------------------------------------------+
| PK  id (INT, AI)                                 |
|     device_id (VARCHAR 50)                       |
|     action (VARCHAR 50)                          |
|     finger_id (INT)                              |
|     status (VARCHAR 20)                          |
|     message (TEXT)                               |
|     ip_address (VARCHAR 45)                    |
|     created_at (TIMESTAMP)                       |
+--------------------------------------------------+

+--------------------------------------------------+
|                    api_logs                      |
+--------------------------------------------------+
| PK  id (INT, AI)                                 |
|     endpoint (VARCHAR 100)                       |
|     method (VARCHAR 10)                          |
|     request_data (TEXT)                          |
|     response_data (TEXT)                         |
|     ip_address (VARCHAR 45)                      |
|     response_time_ms (INT)                       |
|     created_at (TIMESTAMP)                       |
+--------------------------------------------------+

RELASI ANTAR TABEL:
==================
1. users (1) ----< attendance (N)  [ON DELETE CASCADE]
   Satu personel memiliki banyak record absensi

2. users (1) ----< system_logs (N)  [ON DELETE SET NULL]
   Satu user/admin melakukan banyak aktivitas sistem

3. attendance.view ----> users (referensi untuk view)
   View attendance_summary join users dan attendance

CATATAN: device_logs dan api_logs adalah tabel log
yang berdiri sendiri (standalone) tanpa foreign key
untuk menghindari dependency dan memudahkan archiving.
```

### 3.3.4 Data Flow Diagram

**DFD Level 0:**
External Entities: Admin, Personel, Device
Data Store: Database biometricattendance
Data Flows: Login credentials, personel data, fingerprint data, reports, commands, confirmations

**DFD Level 1:**
Proses: P1 Autentikasi, P2 Manajemen Personel, P3 Enrollment, P4 Absensi, P5 Generate Laporan, P6 Monitoring, P7 Audit Logging

<!-- GAMBAR: Tempatkan DFD Level 0 (Context Diagram) di sini
     File: proposal_images/dfd_level0_context.png
     Tools yang bisa digunakan:
     1. Draw.io (diagrams.net) - https://app.diagrams.net/
     2. Microsoft Visio
     3. Lucidchart
     4. SmartDraw

     Panduan pembuatan:
     - Gambar 1 lingkaran besar di tengah sebagai "SISTEM ABSENSI BIOMETRIK IoT"
     - Gambar 3 external entities:
       * ADMIN (Kiri atas) - rectangle
       * PERSONEL (Kanan atas) - rectangle
       * DEVICE (Kanan bawah) - rectangle
     - Gambar 1 data store (Database) di dalam lingkaran sistem - buka sisi persegi panjang
     - Tambahkan data flows (panah):
       * Dari Admin ke Sistem: "Login Credentials", "Personel Data", "Commands"
       * Dari Sistem ke Admin: "Reports", "Dashboard Data", "Notifications"
       * Dari Personel ke Sistem: "Fingerprint Scan"
       * Dari Device ke Sistem: "HTTP Request", "Device Commands"
       * Dari Sistem ke Database: "Query", "Update"
       * Dari Database ke Sistem: "Data Response"
     - Warna: Sistem = Biru, External Entity = Hijau, Data Store = Kuning, Flow = Hitam
     - Gunakan notasi Gane-Sarson atau Yourdon/DeMarco
-->

**[DIAGRAM DFD LEVEL 0 - CONTEXT DIAGRAM]**

```
                    +-------------------------+
                    |        ADMIN            |
                    |    (Kapolsek/Petugas)     |
                    +------------+------------+
                                 |
         Login Credentials       |
         Personel Data           |       Reports
         Commands       +--------v---------+    Dashboard Data
                       |                  |    Notifications
+--------------------->|     SISTEM       |----------------------->
|                      |   ABSENSI BIOM   |                       |
|  Fingerprint Scan    |   BERBASIS IOT   |    Device Commands    |
|                      |                  +-------------------+   |
|         +----------->|                  |                   |   |
|         |            +--------+---------+                   |   |
|         |                     |                           |   |
|         |                     |                           |   |
|  +------+-------+            v                            |   |
|  |   PERSONEL   |    +-------+--------+                   |   |
|  +--------------+    |    DATABASE    |<------------------+   |
                     | biometricattend|<-----------------------+
                     +----------------+
                                 ^
                                 |
         +-----------------------+--------+
         |                                |
         v                                v
+------------------+            +---------+--------+
|     DEVICE       |            |     DEVICE       |
|  (NodeMCU IoT)   |            |  (NodeMCU IoT)   |
|   Finger Scan    |            |   Finger Scan    |
+---------+--------+            +---------+--------+
          |                               |
          +--------------+----------------+
                         |
                         v
              +----------+-----------+
              |   WiFi Network (LAN) |
              +----------------------+
```

<!-- GAMBAR: Tempatkan DFD Level 1 (Decomposition Diagram) di sini
     File: proposal_images/dfd_level1_decomposition.png
     Tools: Draw.io, Visio, Lucidchart

     Panduan pembuatan:
     - Gambar 3 external entities di atas (Admin, Personel, Device) - rectangle
     - Gambar 5 proses (P1-P5) di tengah - lingkaran atau rounded rectangle:
       * P1: Autentikasi (kiri)
       * P2: Manajemen Personel (kiri tengah)
       * P3: Enrollment Sidik Jari (tengah)
       * P4: Absensi Biometrik (kanan tengah)
       * P5: Generate Laporan (kanan)
     - Gambar 6 data stores di bawah proses - buka sisi persegi panjang:
       * D1: Admin Data
       * D2: Users Data
       * D3: Users (Status)
       * D4: Attendance Data
       * D5: Reports Data
       * D6: System Logs (di tengah bawah, menerima dari semua proses)
     - Tambahkan data flows (panah dengan label):
       * F1-F13 sesuai daftar di bawah diagram
     - Semua proses harus terhubung ke D6 (System Logs)
     - Gunakan warna berbeda untuk setiap proses
-->

**[DIAGRAM DFD LEVEL 1 - DEKOMPOSISI PROSES]**

```
    +-------------------------------------------------------------+
    |                        DFD LEVEL 1                          |
    +-------------------------------------------------------------+

    EXTERNAL ENTITIES:
    +-----------+    +-----------+    +-----------+
    |   ADMIN   |    |  PERSONEL |    |  DEVICE   |
    +-----+-----+    +-----+-----+    +-----+-----+
          |                |                |
          |                |                |
          v                v                v

+---------+    +---------+    +---------+    +---------+    +---------+
|  P1     |    |   P2    |    |   P3    |    |   P4    |    |   P5    |
|Autentikasi|  | Manajemen|    | Enrollment|   | Absensi |   | Generate|
+----+----+  | Personel |    | Sidik Jari|   | Biometrik|  | Laporan |
     |       +----+----+    +----+----+    +----+----+    +----+----+
     |            |              |              |              |
     |            |              |              |              |
     v            v              v              v              v
+----+----+  +----+----+    +----+----+    +----+----+    +----+----+
|D1 Admin |  |D2 Users |    |D3 Users |    |D4 Attendance| |D5 Reports|
|  Data   |  |  Data   |    | (Status)|    |   Data    |   |  Data   |
+---------+  +---------+    +---------+    +---------+    +---------+
     |            |              |              |              |
     |            |              |              |              |
     +------------+--------------+--------------+--------------+
                              |
                              v
                    +---------+---------+
                    |       D6          |
                    |   System Logs     |
                    +-------------------+

    DATA STORES (Database):
    =======================
    D1 = admin_credentials (username, password_hash)
    D2 = users (personel data)
    D3 = users.status (enrollment tracking)
    D4 = attendance (absensi records)
    D5 = export_cache (laporan temporary)
    D6 = system_logs, device_logs, api_logs (audit trail)

    PROSES DETAIL:
    ==============
    P1 = Validasi login, session management, logout
    P2 = Create, Read, Update, Delete data personel
    P3 = Workflow enrollment sidik jari (web + device)
    P4 = Proses check-in/check-out dengan fingerprint
    P5 = Generate laporan Excel/PDF dengan filter

    DATA FLOWS:
    ============
    F1: Admin -> P1 (username, password)
    F2: P1 -> Admin (session_token, redirect)
    F3: Admin -> P2 (personel_data)
    F4: P2 -> D2 (INSERT/UPDATE/DELETE)
    F5: Device -> P3 (polling: Get_Fingerid)
    F6: P3 -> Device (add-id response)
    F7: Personel -> Device (fingerprint_scan)
    F8: Device -> P4 (FingerID)
    F9: P4 -> D4 (INSERT attendance)
    F10: P4 -> Device (login/logout response)
    F11: P4 -> D6 (INSERT logs)
    F12: Admin -> P5 (filter_parameters)
    F13: P5 -> Admin (file_download)
```

### 3.3.5 Activity Diagram

**Proses Absensi:**
Personel tempelkan jari → Sensor capture → Matching finger_id → Valid? → Cek status (check-in/out) → Update database → Tampil feedback OLED → Catat logs

<!-- GAMBAR: Tempatkan Activity Diagram - Proses Absensi di sini
     File: proposal_images/activity_diagram_absensi.png
     Tools: Draw.io, Visio, Lucidchart, PlantUML

     Panduan pembuatan:
     - Initial Node: "START" (lingkaran hitam)
     - Activity: "Personel Tempelkan Jari" (rounded rectangle)
     - Activity: "Sensor Optical Capture" (rounded rectangle)
     - Activity: "Matching Algorithm (1:N)" (rounded rectangle)
     - Decision: "Valid?" (diamond) dengan 2 branch:
       * NO: ke Activity "Tampil Error Invalid", lalu kembali ke START
       * YES: ke Activity "Cek Status Absensi Terakhir"
     - Decision: "Sudah Check-in?" (diamond) dengan 2 branch:
       * YES: ke Activity "Proses CHECK-OUT" (Update checkout_time)
       * NO: ke Activity "Proses CHECK-IN" (Insert checkin_time)
     - Activity: "Tampilkan Feedback di OLED" (rounded rectangle)
     - Activity: "Catat Log Aktivitas" (rounded rectangle)
     - Final Node: "END" (lingkaran hitam dengan border)
     - Tambahkan swimlane jika perlu (Personel, Device, System)
     - Gunakan warna:
       * Activities: Biru muda
       * Decisions: Kuning
       * Start/End: Hitam
       * Error paths: Merah
-->

**[DIAGRAM ACTIVITY - PROSES ABSENSI]**

```
    +--------+
    | START  |
    +---+----+
        |
        v
+-------+--------+
| Personel       |
| Tempelkan Jari |
| pada Sensor    |
+-------+--------+
        |
        v
+-------+--------+
| Sensor Optical |
| Capture Image  |
+-------+--------+
        |
        v
+-------+----------------+
|  Matching Algorithm    |
|  (1:N Identification)  |
+-------+----------------+
        |
        v
   +----+----+
   | Valid?  |
   +----+----+
   | NO | YES|
   |    |    |
   v    |    v
+--+----+ |  +---------------------+
| Tampil |  | Cek Status Absensi  |
| Error  |  | Terakhir di Database|
| Invalid|  +----------+----------+
+--------+             |
                       v
                  +----+----+
                  | Sudah   |
                  | Check-in|
                  +----+----+
                  |YES| NO |
                  |   |    |
        +---------+   |    +--------+
        v             v             v
+-------+-------+ +---+----+ +------+------+
| PROSES        | | PROSES | | PROSES      |
| CHECK-OUT     | |CHECK-IN| | CHECK-IN    |
| Update:       | |Insert: | | Insert:     |
| checkout_time | |checkin | | checkin_time|
| = NOW()       | | _time   | | = NOW()     |
+-------+-------+ | = NOW()| +------+------+
        |         +---+----+        |
        |             |             |
        v             v             v
+-------+-------------+-------------+-------+
|      Tampilkan Feedback di OLED       |
|  "Welcome {Name} - Check-in: {Time}"  |
|  atau "Goodbye {Name} - Out: {Time}"  |
+-------+-------------+-------------+-------+
        |
        v
+-------+-------------+-------+
|   Catat Log Aktivitas       |
|   - device_logs             |
|   - api_logs                |
+-------+-------------+-------+
        |
        v
    +---+---+
    | END   |
    +-------+
```

**[DIAGRAM ACTIVITY - PROSES ENROLLMENT]**

```
    +--------+
    | START  |
    +---+----+
        |
        v
+-------+--------+
| Admin Login    |
| ke Web         |
+-------+--------+
        |
        v
+-------+--------+
| Click "Tambah  |
| Personel"      |
+-------+--------+
        |
        v
+-------+--------+
| Isi Form:      |
| - Nama         |
| - Finger ID    |
| - Email, Phone |
+-------+--------+
        |
        v
+-------+--------+
| Submit Form    |
+-------+--------+
        |
        v
+-------+-----------------+
| Simpan ke Database:       |
| - users (status=0)        |
| - add_fingerid=1          |
+-------+-----------------+
        |
        v
+-------+------------------+
| Tampil Status:           |
| "Menunggu Scan..."       |
+-------+------------------+
        |
        |<---------------------------------------+
        |                                        |
        v                                        |
+-------+------------------+                     |
| Device Polling ke Server |                     |
| POST: Get_Fingerid=get_id|                     |
+-------+------------------+                     |
        |                                        |
        v                                        |
+-------+------------------+                     |
| Cek: ada finger_id       |                     |
| dengan add_fingerid=1?   |                     |
+-------+------------------+                     |
   |NO|                 |YES|                    |
   |  |                 |   |                    |
   |  |    +------------+   |                    |
   |  |    |                v                    |
   |  |    |    +-----------+------------+       |
   |  |    |    | Response: add-id{ID}   |       |
   |  |    |    +-----------+------------+       |
   |  |    |                |                    |
   |  |    +----------------+                    |
   |  +-----------------------------------------+
   |            (Loop Polling)
   |
   v
+--+--------------+
| Tampil di OLED: |
| "Place Finger   |
|  {ID}"          |
+--+--------------+
   |
   v
+--+--------------+
| Personel Scan   |
| Jari Pertama    |
+--+--------------+
   |
   v
+--+--------------+
| Personel Scan   |
| Jari Kedua      |
+--+--------------+
   |
   v
+--+--------------+
| Matching?       |
+--+--------------+
|NO|          |YES|
|  |          |   |
|  v          |   v
|+--+------+  | +--+---------------+
|| Error   |  | | Simpan Template  |
|| Ulangi  |  | | di Sensor Flash  |
|+----+----+  | +--+---------------+
|     |       |    |
|     +-------+----+
|             |
             v
+------------+---------------+
| POST confirm_id ke Server  |
+------------+---------------+
             |
             v
+------------+---------------+
| Update Database:           |
| - status = 1 (active)      |
| - add_fingerid = 0         |
+------------+---------------+
             |
             v
+------------+---------------+
| Tampil Success:            |
| "Fingerprint Added"        |
+------------+---------------+
             |
             v
+------------+---------------+
| Catat Log Enrollment       |
+------------+---------------+
             |
             v
         +---+---+
         | END   |
         +-------+
```

### 3.3.6 Sequence Diagram

<!-- GAMBAR: Tempatkan Sequence Diagram - Proses Check-in dan Enrollment di sini
     File: proposal_images/sequence_diagram_checkin.png dan sequence_diagram_enrollment.png
     Tools: Draw.io, Visio, Lucidchart, PlantUML, StarUML

     Panduan pembuatan untuk Sequence Diagram Check-in:
     - Lifelines (5): Personel, Device, Sensor, Server, Database
     - Actor: Personel (di kiri, stick figure)
     - Boundary/Device: Device, Sensor
     - Control: Server
     - Entity: Database
     - Messages (urut dari atas ke bawah):
       1. Personel -> Device: Tempelkan Jari (solid line)
       2. Device -> Sensor: Capture Image (solid line)
       3. Sensor -> Device: Return finger_id (dashed line)
       4. Device -> Server: POST FingerID={id} (solid line)
       5. Server -> Database: Query SELECT users (solid line)
       6. Database -> Server: Return user data (dashed line)
       7. Server -> Database: Query SELECT attendance (solid line)
       8. Database -> Server: Return status (dashed line)
       9. Server -> Database: INSERT attendance (solid line)
       10. Database -> Server: Success (dashed line)
       11. Server -> Device: Response "login{Nama}" (dashed line)
       12. Device -> OLED: Display feedback (solid line)
       13. Server -> Database: INSERT logs (solid line)
     - Activation bars: Tampilkan kotak vertikal pada lifeline saat aktif
     - Warna:
       * Personel: Hijau
       * Device: Biru
       * Sensor: Orange
       * Server: Merah muda
       * Database: Ungu

     Panduan pembuatan untuk Sequence Diagram Enrollment:
     - Lifelines: Admin, Browser, Server, Database, Device, Sensor
     - Buat diagram terpisah atau lanjutkan di bawah
-->

**[DIAGRAM SEQUENCE - PROSES CHECK-IN]**

```
Personel    Device    Sensor    Server    Database
   |          |         |         |          |
   |--------->|         |         |          |
   | Tempelkan|         |         |          |
   |   Jari   |         |         |          |
   |          |-------->|         |          |
   |          | Capture |         |          |
   |          |  Image  |         |          |
   |          |<--------|         |          |
   |          |  Return |         |          |
   |          | finger_id         |          |
   |          |         |         |          |
   |          |------------------>|          |
   |          | POST FingerID={id} |          |
   |          |         |         |          |
   |          |         |-------->|          |
   |          |         |  Query  |          |
   |          |         | SELECT * FROM users|
   |          |         | WHERE finger_id=X   |
   |          |         |         |          |
   |          |         |<--------|          |
   |          |         | Return  |          |
   |          |         | user data          |
   |          |         |         |          |
   |          |         |-------->|          |
   |          |         |  Query  |          |
   |          |         | SELECT * FROM      |
   |          |         | attendance WHERE   |
   |          |         | checkout IS NULL |
   |          |         |         |          |
   |          |         |<--------|          |
   |          |         | Return  |          |
   |          |         | status  |          |
   |          |         |         |          |
   |          |         |-------->|          |
   |          |         | INSERT  |          |
   |          |         | attendance         |
   |          |         | (checkin)          |
   |          |         |         |          |
   |          |         |<--------|          |
   |          |         | Success |          |
   |          |         |         |          |
   |          |<------------------|          |
   |          | Response:         |          |
   |          | "login{Nama}"     |          |
   |          |         |         |          |
   |          |-------->|         |          |
   |          | Display |         |          |
   |          |  OLED   |         |          |
   |<---------| Tampilkan        |          |
   | Feedback | "Welcome          |          |
   |          |  {Nama}"          |          |
   |          |         |         |          |
   |          |         |-------->|          |
   |          |         | INSERT  |          |
   |          |         | device_logs        |
   |          |         | api_logs           |
   |          |         |         |          |
   |          |         |<--------|          |
   |          |         | Done    |          |
   |          |         |         |          |
```

**[DIAGRAM SEQUENCE - PROSES ENROLLMENT]**

```
  Admin      Browser    Server    Database   Device   Sensor
    |          |          |          |         |        |
    |--------->|          |          |         |        |
    |  Login   |          |          |         |        |
    |          |------------------>|          |         |
    |          |  POST /login      |          |         |
    |          |------------------>|          |         |
    |          |          |-------->|          |         |
    |          |          |  Query  |          |         |
    |          |          | SELECT  |          |         |
    |          |          |<--------|          |         |
    |          |          |  Return |          |         |
    |          |<------------------|          |         |
    |          |  Session OK       |          |         |
    |          |          |          |         |        |
    |--------->|          |          |         |        |
    | Tambah   |          |          |         |        |
    | Personel |          |          |         |        |
    |          |------------------>|          |         |
    |          | POST data         |          |         |
    |          |------------------>|          |         |
    |          |          |-------->|          |         |
    |          |          | INSERT  |          |         |
    |          |          | users   |          |         |
    |          |          | status=0|          |         |
    |          |          | add_fingerid=1    |         |
    |          |          |<--------|          |         |
    |          |          |  OK     |          |         |
    |          |<------------------|          |         |
    |          |  Redirect Manage  |          |         |
    |          |          |          |         |        |
    |          |          |          |         |<-------|
    |          |          |          |         | Polling|
    |          |          |<------------------|        |
    |          |          | POST Get_Fingerid |        |
    |          |          |------------------|        |
    |          |          |-------->|          |        |
    |          |          | SELECT  |          |        |
    |          |          | finger_id WHERE     |        |
    |          |          | add_fingerid=1      |        |
    |          |          |<--------|          |        |
    |          |          |  Return |          |        |
    |          |          | finger_id=5         |        |
    |          |          |          |         |        |
    |          |          |------------------>|         |
    |          |          | Response:         |         |
    |          |          | "add-id5"         |         |
    |          |          |          |         |<-------|
    |          |          |          |         |  Show  |
    |          |          |          |         |"Place  |
    |          |          |          |         |Finger 5|
    |          |          |          |         |<------>|
    |          |          |          |         | Scan 1|
    |          |          |          |         |<------>|
    |          |          |          |         | Scan 2|
    |          |          |          |         |  Match |
    |          |          |<------------------|        |
    |          |          | POST confirm_id=5 |         |
    |          |          |-------->|          |         |
    |          |          | UPDATE  |          |         |
    |          |          | users   |          |         |
    |          |          | status=1|          |         |
    |          |          | add_fingerid=0    |         |
    |          |          |<--------|          |         |
    |          |          |  OK     |          |         |
    |          |          |------------------>|         |
    |          |          | "Fingerprint      |         |
    |          |          |   Added"          |         |
    |          |          |          |         |------->|
    |          |          |          |         | Success|
    |          |          |          |         |  OLED  |
    |          |          |          |         |        |
```

**[DIAGRAM USE CASE - SISTEM ABSENSI BIOMETRIK]**

```

                         +------------------+
                         |   <<SYSTEM>>     |
                         |  SISTEM ABSENSI  |
                         |   BIOMETRIK IoT  |
                         +--------+---------+
                                  |
         +------------------------+-----------+-----------------+
         |                        |           |                 |
         v                        v           v                 v
+----------------+  +------------------+  +---------+  +----------------+
|    <<ACTOR>>   |  |    <<ACTOR>>     |  |<<ACTOR>> |  |   <<ACTOR>>    |
|     ADMIN      |  |     PERSONEL     |  |  DEVICE  |  |    DATABASE    |
| (Kapolsek)     |  |  (Anggota Polsek)|  |(NodeMCU) |  |  (MySQL Server)|
+--------+-------+  +--------+---------+  +----+----+  +--------+-------+
         |                   |                |                |
         |  +----------------+                |                |
         |  |                                  |                |
         |  |  UC-04: Scan Absensi             |                |
         |  +--------------------------------->                |
         |  |                                  |                |
         |  |  UC-10: Device Polling           |                |
         |  |<---------------------------------+                |
         |  |                                  |                |
         +------------------------------------>                |
            |  UC-03: Registrasi Sidik Jari    |                |
            +--------------------------------->                |
            |                                  |                |
         +------------------------------------>                |
         |  UC-01: Login/Logout                                      |
         +-------------------------------------------------------->|
         |  UC-02: Kelola Personel                                   |
         +-------------------------------------------------------->|
         |  UC-05: Monitoring Dashboard                              |
         +-------------------------------------------------------->|
         |  UC-06: Filter dan Search                                 |
         +-------------------------------------------------------->|
         |  UC-07: Generate Laporan                                  |
         +-------------------------------------------------------->|
         |  UC-08: View Analytics                                    |
         +-------------------------------------------------------->|
         |  UC-09: View Logs                                         |
         +-------------------------------------------------------->|


LEGENDA USE CASE:
================
[UC-01] Login/Logout           - Autentikasi admin ke sistem
[UC-02] Kelola Personel        - CRUD data personel
[UC-03] Registrasi Sidik Jari - Workflow enrollment fingerprint
[UC-04] Scan Absensi          - Check-in/check-out dengan fingerprint
[UC-05] Monitoring Dashboard  - View real-time statistics
[UC-06] Filter dan Search     - Filter data berdasarkan kriteria
[UC-07] Generate Laporan      - Export Excel/PDF
[UC-08] View Analytics        - Visualisasi data dengan chart
[UC-09] View Logs             - Audit trail system/device/API
[UC-10] Device Polling        - Komunikasi device dengan server

HUBUNGAN ANTAR USE CASE:
========================
<<include>>
- UC-03 (Registrasi) <<include>> UC-02 (Kelola Personel)
  Karena enrollment dimulai dari penambahan personel di web

- UC-07 (Generate Laporan) <<include>> UC-06 (Filter)
  Karena generate laporan memerlukan filter date range

<<extend>>
- UC-09 (View Logs) <<extend>> UC-05 (Monitoring)
  Logs adalah extension dari dashboard monitoring

```

## 3.4 Perancangan Database

```sql
-- Database: biometricattendance
CREATE DATABASE IF NOT EXISTS biometricattendance CHARACTER SET utf8mb4;
USE biometricattendance;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    finger_id INT NOT NULL UNIQUE,
    email VARCHAR(100),
    phone VARCHAR(20),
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
    checkout_time DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_checkin (checkin_time)
) ENGINE=InnoDB;

-- Tabel system_logs
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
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

-- View attendance_summary
CREATE VIEW attendance_summary AS
SELECT a.id, a.user_id, u.name, u.finger_id, a.checkin_time,
       a.checkout_time, TIMESTAMPDIFF(MINUTE, a.checkin_time, a.checkout_time) as duration,
       CASE WHEN TIME(a.checkin_time) > '08:00:00' THEN 'Late' ELSE 'On Time' END as status
FROM attendance a JOIN users u ON a.user_id = u.id;
```

## 3.5 Perancangan Interface

### 3.5.1 Web Interface

**Login Page:**
- Logo Polsek, Judul sistem
- Input: Username, Password
- Button: Login
- Error message area
- Design: Minimalist, high contrast, responsive

**Dashboard:**
- Header dengan navigation menu
- Statistik cards: Total Personel, Hadir Hari Ini, Belum Check-in, Terlambat
- Filter date range dan search
- Tabel riwayat absensi dengan pagination, status badges

**Manage Users:**
- Form tambah personel dengan validasi
- Tabel list personel dengan status (Active/Pending)
- Action buttons: Edit, Delete, Enroll status
- Panduan enrollment

**Analytics:**
- Filter: 7, 14, 30, 90 hari, custom
- Line chart: Daily attendance trend
- Bar chart: Check-in distribution per jam
- Pie chart: Status proportion (On Time vs Late)
- Tabel: Top 10 personel dengan kehadiran terbanyak

**Logs:**
- Tab navigation: System Logs, Device Logs, API Logs
- Filter by date, action, status
- Tabel logs dengan pagination
- Color-coded badges untuk status

**Export:**
- Filter date range
- Preview tabel data
- Buttons: Export Excel, Export PDF

### 3.5.2 Device Interface (OLED)

**Standby Screen:**
```
================
   POLSEK ABC
----------------
 Tempelkan Jari
      👆
----------------
  [WiFi: ON]
================
```

**Scanning:**
```
================
  SCANNING...
----------------
   [Progress]
----------------
   Tunggu...
================
```

**Success Check-in:**
```
================
      ✅
----------------
 SELAMAT DATANG
  [NAMA USER]
----------------
  08:15:30 WIB
================
```

**Success Check-out:**
```
================
      👋
----------------
    SAMPAI
    JUMPA
  [NAMA USER]
----------------
  17:00:45 WIB
================
```

**Error (Invalid):**
```
================
      ❌
----------------
  TIDAK TERDAFTAR
----------------
 Coba Lagi /
Hubungi Admin
================
```

## 3.6 Rencana Pengujian Sistem

### 3.6.1 Unit Testing

| Modul | Test Case | Expected Result |
|-------|-----------|-----------------|
| Autentikasi | Valid login | Session created, redirect dashboard |
| Autentikasi | Invalid password | Error message, stay on login |
| CRUD User | Add valid user | User created, logged |
| CRUD User | Add duplicate finger_id | Error, reject duplicate |
| API | Valid fingerprint | Return user data |
| API | Invalid fingerprint | Return "Invalid User" |
| Export | Generate Excel | File downloaded, data correct |
| Analytics | Filter 7 days | Chart updated correctly |

### 3.6.2 Integration Testing

| Scenario | Description |
|----------|-------------|
| Device-Server | Device POST fingerprint, server record attendance correctly |
| Web-DB | Add user via web, verify in database |
| Export | Generate PDF, verify file integrity and formatting |
| Analytics | Filter date range, verify chart data accuracy |

### 3.6.3 System Testing

| Test Category | Metrics | Target |
|---------------|---------|--------|
| Performance | API response time | < 3 detik |
| Performance | Page load time | < 2 detik |
| Performance | DB query | < 1 detik |
| Security | SQL injection | Blocked |
| Security | XSS attack | Blocked |
| Usability | Task completion rate | > 90% |

### 3.6.4 User Acceptance Testing (UAT)

Responden: Kapolsek dan 5 personel

**Test Scenarios:**
1. Login sebagai admin
2. Tambah 3 personel baru
3. Simulasi absensi check-in/out
4. Generate laporan mingguan
5. View analytics dashboard

**Success Criteria:**
- Semua scenario selesai tanpa bantuan
- Subjective satisfaction > 4/5
- Error rate < 5%

## 3.7 Jadwal Pelaksanaan Penelitian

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

# DAFTAR PUSTAKA

Atzori, L., Iera, A., & Morabito, G. (2010). The Internet of Things: A Survey. *Computer Networks*, 54(15), 2787-2805.

Chen, W., Liu, Y., & Zhang, M. (2019). IoT-Based Biometric Attendance System with Cloud Integration. *IEEE Conference on Industrial Electronics and Applications*, 892-897.

Codd, E. F. (1970). A Relational Model of Data for Large Shared Data Banks. *Communications of the ACM*, 13(6), 377-387.

Dai, X. (2016). *ESP8266 SDK Programming Guide*. Espressif Systems.

DeLone, W. H., & McLean, E. R. (2003). The DeLone and McLean Model of Information Systems Success: A Ten-Year Update. *Journal of Management Information Systems*, 19(4), 9-30.

Fielding, R. T. (2000). *Architectural Styles and the Design of Network-based Software Architectures* (Doctoral dissertation). University of California, Irvine.

ITU. (2012). *Overview of the Internet of Things*. ITU-T Recommendation Y.2060.

Jain, A. K., Ross, A., & Prabhakar, S. (2004). An Introduction to Biometric Recognition. *IEEE Transactions on Circuits and Systems for Video Technology*, 14(1), 4-20.

Kurniawan, A. (2022). Rancang Bangun Sistem IoT untuk Smart Office menggunakan ESP32. *Jurnal Teknologi Informasi*, 18(2), 45-56.

Laudon, K. C., & Laudon, J. P. (2016). *Management Information Systems: Managing the Digital Firm* (14th ed.). Pearson.

Pratama, D. (2021). *Sistem Absensi Otomatis Menggunakan Fingerprint dan SMS Gateway* (Tugas Akhir). Universitas [Nama].

Pressman, R. S., & Maxim, B. R. (2015). *Software Engineering: A Practitioner's Approach* (8th ed.). McGraw-Hill.

Rahmad, H., Susanto, A., & Wijaya, R. (2020). Sistem Absensi Berbasis RFID Menggunakan NodeMCU ESP8266. *Proceedings of National Conference on Information Technology*, 123-128.

Royce, W. W. (1970). Managing the Development of Large Software Systems. *Proceedings of IEEE WESCON*, 1-9.

Turban, E., & Aronson, J. E. (2005). *Decision Support Systems and Intelligent Systems* (7th ed.). Pearson Prentice Hall.

Wijaya, K., & Santoso, T. (2021). Implementasi Face Recognition untuk Sistem Absensi menggunakan Raspberry Pi. *Jurnal Informatika*, 15(1), 67-78.

---

*Proposal ini disusun untuk memenuhi persyaratan Seminar Proposal Tugas Akhir.*

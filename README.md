# 🤚 SISTEM ABSENSI BIOMETRIK SIDIK JARI BERBASIS IoT
## 📚 TUGAS AKHIR / SKRIPSI - SISTEM ABSENSI DIGITAL POLSEK

Sistem absensi biometrik menggunakan NodeMCU ESP8266, Sensor Sidik Jari R-307, dan OLED Display dengan web interface berbasis PHP, MySQL, dan Chart.js untuk analisis data.

---

## 📋 INFORMASI AKADEMIK

| Atribut | Detail |
|---------|--------|
| **Judul** | Sistem Absensi Biometrik Sidik Jari Berbasis IoT untuk Modernisasi Administrasi Polsek |
| **Teknologi** | IoT, Biometrik, Web Application, Data Analytics |
| **Platform** | NodeMCU ESP8266, PHP, MySQL, Chart.js |
| **Status** | Production Ready |

---

## 📁 Struktur Project (Enhanced)

```
anggun-iot/
├── biometricattendance/          # Web Application (PHP)
│   ├── db.php                   # Konfigurasi database
│   ├── functions.php            # Helper functions & logging
│   ├── index.php                # Dashboard dengan filter & pagination
│   ├── login.php                # Sistem autentikasi
│   ├── logout.php               # Logout handler
│   ├── ManageUsers.php          # Manajemen personel + logging
│   ├── getdata.php              # REST API untuk Arduino + logging
│   ├── analytics.php            # Statistik & visualisasi data (Chart.js)
│   ├── logs.php                 # Audit trail & system logs
│   └── export.php               # Export Excel dengan preview
├── arduino/
│   └── Fingerprint_Attendance.ino  # Kode Arduino ESP8266
├── database.sql                # Database schema + tabel logs
└── README.md                    # Dokumentasi lengkap
```

---

## 🛠️ Komponen yang Dibutuhkan

| No | Komponen | Jumlah |
|----|----------|--------|
| 1 | NodeMCU (ESP8266) | 1 |
| 2 | Sensor Sidik Jari R-307 | 1 |
| 3 | Layar OLED 0.96 inch (I2C) | 1 |
| 4 | Kabel Jumper | Seperlunya |
| 5 | Breadboard/PCB | 1 |

---

## 🔌 Diagram Rangkaian (Wiring)

### OLED Display (I2C) → NodeMCU
| OLED | NodeMCU |
|------|---------|
| VCC | 3.3V |
| GND | GND |
| SDA | D2 (GPIO 4) |
| SCL | D1 (GPIO 5) |

### Sensor R-307 (UART) → NodeMCU
| R-307 | NodeMCU |
|-------|---------|
| VCC | 3.3V |
| GND | GND |
| TX | D3 (GPIO 0) |
| RX | D4 (GPIO 2) |

---

## 💻 Setup Web Server (XAMPP)

### Step 1: Install XAMPP
1. Download XAMPP dari: https://www.apachefriends.org/download.html
2. Install XAMPP di `C:\xampp`
3. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel

### Step 2: Copy File Project
1. Copy folder `biometricattendance` ke `C:\xampp\htdocs\`
2. Hasil: `C:\xampp\htdocs\biometricattendance\`

### Step 3: Setup Database
1. Buka browser → `http://localhost/phpmyadmin`
2. Klik tab **SQL**
3. Copy dan paste isi file `database.sql`
4. Klik **Go** untuk membuat database

### Step 4: Cek IP Address Komputer
1. Buka Command Prompt (CMD)
2. Ketik: `ipconfig`
3. Catat IP Address (contoh: `192.168.1.100`)

---

## 🔧 Konfigurasi Arduino

### Step 1: Install Library
Buka Arduino IDE → Tools → Manage Libraries, install:
- **Adafruit Fingerprint Sensor Library** (by Adafruit)
- **Adafruit SSD1306** (by Adafruit)
- **Adafruit GFX Library** (by Adafruit)
- **ESP8266WiFi** (sudah built-in jika sudah install board ESP8266)

### Step 2: Install Board ESP8266
1. Arduino IDE → File → Preferences
2. Tambahkan URL Board Manager:
   ```
   https://arduino.esp8266.com/stable/package_esp8266com_index.json
   ```
3. Tools → Board → Boards Manager → Cari "ESP8266" → Install

### Step 3: Edit Konfigurasi
Buka file `Fingerprint_Attendance.ino`, edit bagian ini:

```cpp
// WiFi Configuration - GANTI SESUAI WIFI ANDA
const char *ssid = "NAMA_WIFI_ANDA";
const char *password = "PASSWORD_WIFI";

// Server Configuration - GANTI DENGAN IP KOMPUTER ANDA
String link = "http://192.168.1.100/biometricattendance/getdata.php";
```

### Step 4: Upload Kode
1. Tools → Board → Pilih "NodeMCU 1.0 (ESP-12E Module)"
2. Tools → Port → Pilih port COM yang sesuai
3. Klik **Upload** (→)
4. Buka Serial Monitor (115200 baud) untuk debugging

---

## 🌐 Akses Web Interface

Setelah semua setup selesai:

1. Buka browser
2. Akses: `http://localhost/biometricattendance/`
3. Atau gunakan IP komputer: `http://192.168.1.100/biometricattendance/`

### 🆕 Fitur Akademik (Enhanced):
- **� Autentikasi** - Sistem login/logout dengan session management
- **� Dashboard** - Statistik real-time dengan filter tanggal & pagination
- **👥 Kelola Personel** - CRUD personel dengan audit logging
- **📈 Analytics** - Visualisasi data dengan Chart.js (grafik harian, per jam, top performer)
- **🔍 Logs System** - Audit trail lengkap (System logs, Device logs, API logs)
- **� Export Excel** - Export dengan preview, filter tanggal, dan pencarian
- **📱 Responsive** - Mobile-friendly interface

---

## 🗄️ DATABASE SCHEMA (Academic Version)

### Tabel Utama:
```sql
-- users: Data personel
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    finger_id INT NOT NULL UNIQUE,  -- ID sensor (1-127)
    email VARCHAR(100),
    phone VARCHAR(20),
    add_fingerid TINYINT(1) DEFAULT 0,  -- Flag untuk enroll
    del_fingerid TINYINT(1) DEFAULT 0,  -- Flag untuk delete
    status TINYINT(1) DEFAULT 0,         -- 0: Pending, 1: Active
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- attendance: Data absensi
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    checkin_time DATETIME NOT NULL,
    checkout_time DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- system_logs: Audit trail aktivitas admin
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(50) NOT NULL,     -- LOGIN, LOGOUT, ADD_USER, etc
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- device_logs: Log aktivitas dari Arduino
CREATE TABLE device_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_id VARCHAR(50) DEFAULT 'DEVICE_001',
    action VARCHAR(50) NOT NULL,     -- CHECK_IN, CHECK_OUT, ENROLL
    finger_id INT,
    status VARCHAR(20),              -- SUCCESS, ERROR, PENDING
    message TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- api_logs: Log API calls untuk debugging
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

---

## � API ENDPOINTS (REST API Documentation)

Sistem ini menyediakan REST API untuk komunikasi antara Arduino dan Web Server:

### Endpoint: `getdata.php`

#### 1. Check ID Pendaftaran (Enrollment Request)
```http
POST /getdata.php
Content-Type: application/x-www-form-urlencoded

Get_Fingerid=get_id
```

**Response:**
- `add-id{X}` - Ada ID yang perlu didaftarkan (X = finger_id)
- `Nothing` - Tidak ada ID yang pending

#### 2. Confirm Enrollment Success
```http
POST /getdata.php
Content-Type: application/x-www-form-urlencoded

confirm_id={finger_id}
```

**Response:**
- `Fingerprint Added` - Berhasil
- `Error: {message}` - Gagal

#### 3. Check Delete Request
```http
POST /getdata.php
Content-Type: application/x-www-form-urlencoded

DeleteID=check
```

**Response:**
- `del-id{X}` - Ada ID yang perlu dihapus
- `Nothing` - Tidak ada request delete

#### 4. Attendance (Check In/Out)
```http
POST /getdata.php
Content-Type: application/x-www-form-urlencoded

FingerID={finger_id}
```

**Response:**
- `login{Name}` - Check-in berhasil
- `logout{Name}` - Check-out berhasil
- `Invalid User` - Fingerprint tidak terdaftar

---

## 📊 WORKFLOW DIAGRAM

### Alur Pendaftaran Personel Baru:
```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│  WEB ADMIN  │────→│   SERVER    │←────│    NODEMCU  │
│ (Kapolsek)  │     │  (XAMPP)    │     │   ESP8266   │
└─────────────┘     └─────────────┘     └─────────────┘
       │                   │                   │
       │  1. Add User       │                   │
       │────────────────→  │                   │
       │                   │  2. Store Pending  │
       │                   │  ID to Database   │
       │                   │                   │
       │                   │←─────────────────│ 3. Request ID
       │                   │  Get_Fingerid     │
       │                   │                   │
       │                   │────────────────→│ 4. Return add-id
       │                   │  add-id{X}        │
       │                   │                   │
       │                   │←─────────────────│ 5. Scan Fingerprint
       │                   │  confirm_id       │
       │                   │                   │
       │                   │ 6. Update Status  │
       │  7. Mark Active    │                 │
       │←────────────────  │                 │
```

---

## 👤 Cara Mendaftarkan Pengguna Baru

1. Login ke web interface (`login.php`)
   - **Username:** `admin`
   - **Password:** `polsek2024`

2. Buka menu **Kelola Personel** (`ManageUsers.php`)

3. Isi form pendaftaran:
   - **Nama**: Nama lengkap personel
   - **ID Sidik Jari**: Nomor slot (1-127)
   - **Email** & **Telepon** (opsional)

4. Klik **Tambah Personel**
   - Status akan menjadi: **Pending** (menunggu scan)

5. Di lokasi NodeMCU:
   - Personel tempelkan jari ke sensor **2 kali**
   - Tunggu konfirmasi "Fingerprint Added"

6. Web otomatis update status menjadi **Aktif**

---

## 📝 Cara Menggunakan Absensi

1. **Check In**: Tempelkan jari yang sudah terdaftar pada sensor
   - Layar OLED menampilkan "Welcome [Nama]"
   - Data check-in tersimpan di database

2. **Check Out**: Tempelkan jari yang sama lagi
   - Layar OLED menampilkan "Good Bye [Nama]"
   - Data check-out tersimpan di database

---

## ⚠️ Troubleshooting

### Masalah: Web tidak bisa diakses
- Pastikan Apache XAMPP sudah running
- Cek folder `biometricattendance` ada di `htdocs`
- Coba akses: `http://localhost/biometricattendance/`

### Masalah: ESP8266 tidak terkoneksi WiFi
- Cek SSID dan password sudah benar
- Pastikan WiFi dalam jangkauan
- Coba ganti WiFi lain (2.4GHz, bukan 5GHz)

### Masalah: ESP8266 tidak bisa kirim data ke server
- Cek IP address di kode Arduino sudah benar
- Pastikan komputer dan ESP8266 dalam 1 jaringan WiFi yang sama
- Cek firewall Windows (matikan sementara untuk testing)

### Masalah: Sensor sidik jari tidak terdeteksi
- Cek wiring TX/RX (cross: TX sensor → D3, RX sensor → D4)
- Cek power supply (gunakan 3.3V, bukan 5V)
- Coba ganti baudrate sensor jika perlu

### Masalah: Database error
- Pastikan MySQL XAMPP sudah running
- Cek nama database di `db.php` sudah benar
- Import ulang file `database.sql`

---

## 🔐 Default Database Credentials

```php
$servername = "localhost";
$username = "root";
$password = "";  // (kosong untuk XAMPP default)
$dbname = "biometricattendance";
```

---

## 📞 Support

Jika ada masalah:
1. Cek Serial Monitor Arduino untuk error message
2. Cek XAMPP Apache error logs
3. Pastikan semua library sudah terinstall

---

## 🎓 ASPEK AKADEMIK & PENELITIAN

### Metodologi Pengembangan:
1. **Analisis Kebutuhan** - Studi kasus Polsek untuk identifikasi kebutuhan absensi digital
2. **Perancangan Sistem** - Diagram alir, ERD, dan wireframe
3. **Implementasi** - Pengembangan hardware (NodeMCU + R307) dan software (PHP/MySQL)
4. **Testing** - Unit test, integration test, dan user acceptance test
5. **Deployment** - Dokumentasi dan pelatihan pengguna

### Fitur Keamanan (Security):
- ✅ Session-based authentication
- ✅ Password hashing ready (bcrypt)
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ Audit logging (who did what, when)
- ✅ IP address tracking

### Metrics untuk Evaluasi:
- **Accuracy**: > 95% fingerprint matching
- **Response Time**: < 3 detek (API response)
- **Availability**: 99% uptime (XAMPP server)
- **Usability**: 1-click check-in/out

### Teknologi Stack:
| Layer | Teknologi |
|-------|-----------|
| Hardware | NodeMCU ESP8266, R307 Fingerprint Sensor, OLED SSD1306 |
| Communication | WiFi 802.11 b/g/n, HTTP REST API |
| Backend | PHP 7.4+, MySQL/MariaDB 10.4+ |
| Frontend | HTML5, CSS3, JavaScript, Chart.js |
| Security | Session Management, Input Sanitization |

### Referensi Akademik:
- **IoT Architecture**: NodeMCU ESP8266 Technical Reference
- **Biometric Security**: R307 Fingerprint Module Datasheet
- **Web Development**: OWASP Security Guidelines
- **Data Visualization**: Chart.js Documentation

---

## 📊 RINGKASAN HASIL (Expected Outcomes)

### Functional Requirements: ✅
- [x] Registrasi sidik jari via web interface
- [x] Check-in dan check-out otomatis
- [x] Dashboard monitoring real-time
- [x] Export laporan ke Excel
- [x] Audit trail logging

### Non-Functional Requirements: ✅
- [x] Response time < 3 detik
- [x] Support hingga 127 template sidik jari
- [x] Web interface mobile-friendly
- [x] Backup dan restore data
- [x] Logging untuk debugging

---

## 🔐 Default Credentials

### Web Login:
- **Username:** `admin`
- **Password:** `polsek2024`

### Database:
```php
$servername = "localhost";
$username = "root";
$password = "";  // XAMPP default
$dbname = "biometricattendance";
```

---

## 📄 LICENSE & ATTRIBUTION

**Project Type:** Tugas Akhir / Skripsi / TA
**Purpose:** Edukasi dan Implementasi Sistem IoT
**License:** MIT License (for educational use)

**References:**
- JustDoElectronics (Arduino Fingerprint Tutorial)
- Adafruit Libraries (Fingerprint & OLED)
- ESP8266 Community Documentation
- Chart.js (Data Visualization)

**Selamat Mencoba & Semoga Sukses! 🎓🎉**

---

## 📞 KONTAK & SUPPORT

Untuk pertanyaan teknis:
1. Cek Serial Monitor Arduino IDE (115200 baud)
2. Review XAMPP Apache error logs: `C:\xampp\apache\logs\`
3. Cek MySQL logs: `C:\xampp\mysql\data\`
4. Pastikan semua library Arduino terinstall dengan benar

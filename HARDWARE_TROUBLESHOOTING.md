# 📋 ANALISIS MASALAH & TROUBLESHOOTING HARDWARE
## Panduan Merakit NodeMCU + Sensor Sidik Jari + OLED

---

## ⚠️ MASALAH YANG SERING TERJADI SAAT RAKIT

### 1. KONEKSI DATABASE / WEB ERROR

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **"Connection refused"** | MySQL XAMPP belum start | Start MySQL di XAMPP Control Panel |
| **"Unknown database"** | Database belum dibuat | Import `database.sql` di phpMyAdmin |
| **"Access denied"** | Username/password salah | Cek `db.php` - default: root/(kosong) |
| **Port error (3306/3307)** | MySQL pakai port non-standar | Ubah `db.php`: `localhost:3307` |
| **WiFi tidak konek** | SSID/password salah di kode | Edit `Fingerprint_Attendance.ino` line WiFi config |
| **"Cannot connect to server"** | IP address server salah | Cek IP komputer dengan `ipconfig`, update di Arduino code |

**Langkah Cek:**
```
1. XAMPP Control Panel → Start Apache ✓ → Start MySQL ✓
2. Browser: http://localhost/phpmyadmin ✓
3. Cek database "biometricattendance" ada ✓
4. CMD: ipconfig → catat IPv4 Address
5. Edit Arduino: String link = "http://[IP_ANDA]/biometricattendance/getdata.php";
```

---

### 2. SENSOR SIDIK JARI ERROR

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **"Sensor not found"** | Wiring TX/RX terbalik | Cek: TX sensor → D3, RX sensor → D4 |
| **"Sensor not found"** | VCC ke 5V (bukan 3.3V) | Pindah ke pin 3.3V! 5V bisa rusak sensor |
| **"Sensor not found"** | Kabel jumper longgar | Pastikan koneksi firm, ganti kabel jika perlu |
| **Scan selalu gagal** | Jari terlalu kering/basah | Lap jari, pastikan bersih |
| **Scan selalu gagal** | Posisi jari tidak tepat | Posisikan jari tengah di sensor, tekan merata |
| **Akurasi rendah** | Sensor kotor | Lap lensa sensor dengan kain microfiber |
| **Enroll gagal** | Sudah ada 127 template | Hapus template lama via web atau reset sensor |

**Langkah Cek Sensor:**
```cpp
// Tambahkan di setup() Arduino untuk testing
Serial.println("\n\nAdafruit Fingerprint Sensor Test");
if (finger.verifyPassword()) {
  Serial.println("✓ Sensor OK!");
} else {
  Serial.println("✗ Sensor ERROR - Cek wiring!");
  while(1) { delay(1); }
}
```

---

### 3. OLED DISPLAY ERROR

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **Layar blank/hitam** | SDA/SCL terbalik | Cek: SDA → D2, SCL → D1 |
| **Layar blank/hitam** | I2C address salah | Coba address 0x3C atau 0x3D |
| **Layar blank/hitam** | VCC ke 5V | Pindah ke 3.3V |
| **Layar noise/static** | Kabel jumper longgar | Perbaiki koneksi |
| **Text tidak muncul** | Library SSD1306 tidak terinstall | Install via Library Manager |

**Test OLED Address:**
```cpp
// Sketch I2C Scanner
#include <Wire.h>
void setup() {
  Wire.begin(D2, D1); // SDA, SCL
  Serial.begin(115200);
  for (byte i = 8; i < 120; i++) {
    Wire.beginTransmission(i);
    if (Wire.endTransmission() == 0) {
      Serial.print("Found at 0x"); Serial.println(i, HEX);
    }
  }
}
void loop(){}
```

---

### 4. WIFI & KOMUNIKASI ERROR

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **"Connecting..." terus** | SSID/password salah | Edit kode Arduino, perhatikan case sensitive |
| **"Connecting..." terus** | WiFi 5G (bukan 2.4G) | ESP8266 hanya support 2.4GHz |
| **"Connecting..." terus** | Signal lemah | Dekatkan ke router atau pakai WiFi extender |
| **HTTP request gagal** | IP address server salah | Update IP di `link` variable |
| **HTTP request gagal** | Firewall Windows aktif | Matikan firewall sementara atau buka port 80 |
| **HTTP request gagal** | Folder project salah | Pastikan di `htdocs/anggun-iot/biometricattendance/` |
| **Response lama/timeout** | Network congestion | Cek koneksi, restart router |

**Debug WiFi:**
```cpp
// Tambahkan di loop() untuk monitoring
Serial.print("WiFi Status: ");
Serial.println(WiFi.status()); // 3 = WL_CONNECTED
Serial.print("IP: ");
Serial.println(WiFi.localIP());
Serial.print("RSSI: ");
Serial.println(WiFi.RSSI()); // Signal strength (semakin negatif semakin lemah)
```

---

### 5. WEB INTERFACE ERROR

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **Halaman putih/blank** | PHP error | Cek XAMPP Apache logs: `C:\xampp\apache\logs\error.log` |
| **"Undefined variable"** | Variabel belum diinisialisasi | Cek `functions.php` sudah di-include |
| **"Headers already sent"** | Ada output sebelum session_start() | Pastikan tidak ada space/karakter sebelum `<?php` |
| **Tabel kosong** | Database belum diisi data | Tambah data personel dulu di ManageUsers |
| **Chart tidak muncul** | Chart.js tidak load | Cek koneksi internet (CDN) atau download lokal |
| **CSS berantakan** | File tidak ditemukan | Cek path file, pastikan folder `biometricattendance` benar |

---

### 6. UPLOAD ARDUINO ERROR

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **"Port not found"** | Driver CH340/CP210x belum install | Install driver USB to UART |
| **"Upload failed"** | Board salah dipilih | Pilih "NodeMCU 1.0 (ESP-12E Module)" |
| **"Upload failed"** | COM port sedang dipakai | Tutup Serial Monitor, coba port lain |
| **"Compilation error"** | Library belum install | Install: Adafruit Fingerprint, SSD1306, GFX |
| **ESP8266 reset loop** | Power supply tidak cukup | Gunakan USB port dengan power bagus atau power bank |

---

## 🔧 CHECKLIST SEBELUM RAKIT

### Pre-Assembly:
- [ ] Semua komponen lengkap (NodeMCU, R307/AS608, OLED, kabel jumper)
- [ ] XAMPP terinstall dan running (Apache + MySQL)
- [ ] Database `biometricattendance` sudah dibuat
- [ ] Arduino IDE terinstall dengan library ESP8266
- [ ] Driver CH340/CP210x sudah terinstall
- [ ] WiFi 2.4GHz tersedia dengan SSID/password diketahui

### Wiring Check:
- [ ] **OLED**: VCC→3.3V, GND→GND, SDA→D2, SCL→D1
- [ ] **Sensor**: VCC→3.3V, GND→GND, TX→D3, RX→D4
- [ ] **Double check**: Tidak ada pin 5V ke sensor!

### Software Check:
- [ ] IP address komputer sudah diketahui (`ipconfig`)
- [ ] Arduino sketch sudah diupdate dengan IP dan WiFi credentials
- [ ] File `db.php` sudah dikonfigurasi dengan benar
- [ ] Semua library Arduino sudah terinstall

---

## 🚨 EMERGENCY RESET

**Kalau semua error, coba langkah ini:**

1. **Reset Hardware:**
   - Cabut semua kabel dari NodeMCU
   - Hubungkan hanya USB ke komputer
   - Upload sketch `Blink` untuk test board
   - Kalau berhasil, rakit ulang satu per satu

2. **Reset Database:**
   ```sql
   -- phpMyAdmin SQL
   DROP DATABASE IF EXISTS biometricattendance;
   CREATE DATABASE biometricattendance;
   -- Import ulang database.sql
   ```

3. **Reset Arduino:**
   - Tools → Erase Flash → All Flash Contents
   - Upload ulang sketch fingerprint

4. **Hard Reset NodeMCU:**
   - Tekan tombol FLASH sambil tekan RESET
   - Lepaskan RESET, kemudian lepaskan FLASH
   - ESP8266 dalam mode flash mode

---

## 📞 WHATSAPP GROUP / SUPPORT

Kalau masih error setelah semua langkah di atas:
1. Screenshot Serial Monitor Arduino
2. Screenshot error XAMPP
3. Screenshot wiring hardware
4. Kirim ke dosen pembimbing / teman yang sudah berhasil

**Catat error message persis seperti apa** - itu sangat memb troubleshooting!

---

**Semoga rakit berhasil! 🔧✨**

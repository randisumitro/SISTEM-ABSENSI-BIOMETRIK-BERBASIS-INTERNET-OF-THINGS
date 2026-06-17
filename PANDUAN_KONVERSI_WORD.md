# PANDUAN KONVERSI PROPOSAL KE MICROSOFT WORD
## Format AMIK Polibisnis 2025

---

## A. PERSIAPAN SEBELUM KONVERSI

### 1. File yang Diperlukan
- `PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.md` (file proposal utama)
- Folder `proposal_images/` dengan 10 gambar diagram:
  - `gambar_2_1_kerangka_pemikiran.png`
  - `gambar_2_2_arsitektur_three_tier.png`
  - `gambar_2_3_use_case_diagram.png`
  - `gambar_2_4_erd_diagram.png`
  - `gambar_2_5_dfd_level0.png`
  - `gambar_2_6_dfd_level1.png`
  - `gambar_2_7_activity_absensi.png`
  - `gambar_2_8_activity_enrollment.png`
  - `gambar_2_9_sequence_checkin.png`
  - `gambar_2_10_sequence_enrollment.png`

### 2. Software yang Diperlukan
- Microsoft Word 2016 atau lebih baru
- Draw.io / diagrams.net (untuk generate gambar jika belum ada)
- PlantUML (online: www.plantuml.com/plantuml)

---

## B. SETTING HALAMAN DI MICROSOFT WORD

### 1. Margin (Sesuai Panduan AMIK Polibisnis)
```
Margin Atas:    3 cm
Margin Bawah:   3 cm
Margin Kiri:    4 cm (untuk jilid/binding)
Margin Kanan:   3 cm
```

**Cara Setting:**
1. Buka Word → Layout → Margins → Custom Margins
2. Atur nilai sesuai di atas
3. Klik OK

### 2. Ukuran Kertas
```
Format: A4 (21 x 29.7 cm)
Orientasi: Portrait
```

---

## C. FORMAT FONT DAN SPASI

### 1. Font Utama (Teks)
```
Font: Times New Roman
Size: 12 pt
Style: Normal (Regular)
Alignment: Justify (rata kiri dan kanan)
```

### 2. Spasi Baris
```
Teks Utama (BAB I-III):        2 spasi (Double)
Daftar Pustaka:                1 spasi untuk baris dalam satu referensi
                               2 spasi antar referensi
Daftar Isi/Gambar/Tabel:       1 spasi
Abstrak:                       1 spasi
Kutipan >3 baris:              1 spasi
Judul Gambar/Tabel:            1 spasi
```

**Cara Setting:**
1. Select All (Ctrl+A)
2. Home → Paragraph → Line Spacing
3. Pilih "Double" untuk teks utama
4. Atur Before/After paragraph: 0 pt

### 3. Indentasi Paragraf
```
Indentasi awal paragraf: 1.25 cm (5 spasi / 1 tab)
```

**Cara Setting:**
1. Home → Paragraph → Indentation
2. Special: First line
3. By: 1.25 cm

---

## D. STRUKTUR HALAMAN DAN NOMOR HALAMAN

### 1. Bagian Awal (Romawi Kecil: i, ii, iii...)
Halaman yang menggunakan nomor romawi:
- Halaman Judul (Sampul Dalam) - **TANPA NOMOR** tapi dihitung sebagai i
- Lembar Persetujuan - ii
- Lembar Pengesahan - iii
- Pernyataan Orisinalitas - iv
- Kata Pengantar - v
- Abstrak - vi
- Abstract - vii
- Daftar Isi - viii
- Daftar Gambar - ix
- Daftar Tabel - x

**Cara Setting Nomor Romawi:**
1. Insert → Page Number → Bottom of Page → Plain Number 2 (tengah bawah)
2. Format Page Numbers → Number format: i, ii, iii...
3. Start at: i
4. Pada Halaman Judul: Hapus nomor (tetapi tetap dihitung dalam counter)

### 2. Bagian Isi (Angka Arab: 1, 2, 3...)
Mulai dari BAB I sampai akhir lampiran

**Cara Setting:**
1. Letakkan cursor di awal BAB I
2. Layout → Breaks → Next Page (Section Break)
3. Insert → Page Number → Top of Page → Plain Number 3 (kanan atas)
4. Format Page Numbers → Number format: 1, 2, 3...
5. Start at: 1
6. UNCHECK "Link to Previous" agar terpisah dari nomor romawi

---

## E. FORMAT JUDUL DAN SUB JUDUL

### 1. Cover/Sampul Depan
```
Font: Times New Roman
Judul Utama: 14 pt, Bold, ALL CAPS, Center
Nama/Judul Laporan: 12 pt, Bold, Center
Identitas Mahasiswa: 12 pt, Center
Nama Institusi: 12 pt, Bold, Center
Tahun: 14 pt, Bold, Center
```

### 2. Judul Bab
```
Format: BAB I (Romawi besar)
Font: Times New Roman, 14 pt, Bold, ALL CAPS, Center
Contoh: BAB I PENDAHULUAN

Sub Bab:
1.1 Latar Belakang Masalah (Arabic, Bold)
1.1.1 Sub-sub bab (Arabic, Regular)
```

### 3. Penomoran Heading
**Cara Setting di Word:**
1. Home → Multilevel List → Define New Multilevel List
2. Level 1: BAB I (Roman numerals)
3. Level 2: 1.1, 1.2 (Arabic with period)
4. Level 3: 1.1.1, 1.1.2 (Arabic with period)

---

## F. FORMAT TABEL

### Spesifikasi Tabel (Sesuai Panduan AMIK Polibisnis)
```
Nomor: Tabel 2.1, Tabel 2.2, dst. (berdasarkan bab)
Judul: Times New Roman, 12 pt, Bold, Center, ALL CAPS setiap awal kata
Isi Tabel: Times New Roman, 11 pt, 1 spasi
Border: Standard table borders
Spacing: 2 spasi antara tabel dengan teks sebelumnya
```

### Contoh Format:
**Tabel 2.1 Daftar Kebutuhan Fungsional**

| Kode | Kebutuhan | Deskripsi |
|------|-----------|-----------|
| FR-01 | Sistem Autentikasi | Mekanisme login... |

Sumber: Diolah oleh Penulis (2026)

### Cara Membuat di Word:
1. Insert → Table → sesuaikan kolom dan baris
2. Isi data
3. Select tabel → Table Design → Borders → All Borders
4. Judul tabel: Center, Bold, 12pt
5. Isi: 11pt, rata kiri/tengah sesuai kebutuhan

---

## G. FORMAT GAMBAR/DIAGRAM

### Spesifikasi Gambar (Sesuai Panduan AMIK Polibisnis)
```
Penomoran: Gambar 2.1, Gambar 2.2, dst. (berdasarkan bab)
Judul: Times New Roman, 12 pt, Bold, Center
Sumber: Times New Roman, 10 pt, Italic, Center
diletakkan DI BAWAH gambar
Jarak: 2 spasi antara teks dengan gambar
```

### Contoh Format:
[SPASI 2]
[GAMBAR/DIAGRAM]
**Gambar 2.1 Kerangka Pemikiran**
*Sumber: Diolah oleh Penulis (2026)*
[SPASI 3]

### Cara Insert Gambar di Word:
1. Letakkan cursor di posisi yang ditandai "GAMBAR:"
2. Insert → Pictures → This Device
3. Pilih file gambar dari folder proposal_images/
4. Format Picture → Wrap Text → In Line with Text
5. Alignment: Center
6. Size: sesuaikan dengan lebar halaman (max 15 cm lebar)

### Daftar Gambar yang Harus Diinsert:

| No | Lokasi di Dokumen | File Gambar |
|----|-------------------|-------------|
| 1 | Bab II, setelah sub 2.9 | gambar_2_1_kerangka_pemikiran.png |
| 2 | Bab III, sub 3.3.1 | gambar_2_2_arsitektur_three_tier.png |
| 3 | Bab III, sub 3.3.2 | gambar_2_3_use_case_diagram.png |
| 4 | Bab III, sub 3.3.3 (setelah tabel struktur) | gambar_2_4_erd_diagram.png |
| 5 | Bab III, sub 3.3.4 DFD Level 0 | gambar_2_5_dfd_level0.png |
| 6 | Bab III, sub 3.3.4 DFD Level 1 | gambar_2_6_dfd_level1.png |
| 7 | Bab III, sub 3.3.5 Activity Absensi | gambar_2_7_activity_absensi.png |
| 8 | Bab III, sub 3.3.5 Activity Enrollment | gambar_2_8_activity_enrollment.png |
| 9 | Bab III, sub 3.3.6 Sequence Check-in | gambar_2_9_sequence_checkin.png |
| 10 | Bab III, sub 3.3.6 Sequence Enrollment | gambar_2_10_sequence_enrollment.png |

---

## H. FORMAT DAFTAR PUSTAKA (IEEE STYLE)

### Spesifikasi Format:
```
Font: Times New Roman, 12 pt
Alignment: Left (rata kiri), hanging indent 1 cm
Spasi: 1 spasi untuk baris dalam satu referensi
       2 spasi antar referensi
Format: [1], [2], [3] (kotak), urut sesuai kemunculan di teks
```

### Contoh:
```
[1] L. Atzori, A. Iera, and G. Morabito, "The Internet of Things: A 
    Survey," Computer Networks, vol. 54, no. 15, pp. 2787-2805, 2010.

[2] X. Dai, ESP8266 SDK Programming Guide, Espressif Systems, 2016.
```

**Cara Setting Hanging Indent:**
1. Select seluruh daftar pustaka
2. Home → Paragraph → Special: Hanging
3. By: 1 cm
4. Alignment: Left

---

## I. LANGKAH-LANGKAH KONVERSI LENGKAP

### Step 1: Copy-Paste Isi Proposal
1. Buka file `PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.md`
2. Select All (Ctrl+A) → Copy (Ctrl+C)
3. Buka Microsoft Word (blank document)
4. Paste (Ctrl+V)

### Step 2: Atur Format Global
1. Select All (Ctrl+A)
2. Set Font: Times New Roman, 12 pt
3. Set Alignment: Justify
4. Set Line Spacing: Double (2 spasi)
5. Set First Line Indent: 1.25 cm
6. Set Margins: Atas 3cm, Bawah 3cm, Kiri 4cm, Kanan 3cm

### Step 3: Format Bagian Awal (Halaman Romawi)
1. Buat section break sebelum Halaman Judul
2. Set page numbering: i, ii, iii...
3. Hapus nomor di Halaman Judul (tetapi counter tetap jalan)
4. Format setiap halaman awal sesuai template

### Step 4: Format Bagian Isi (BAB I-III)
1. Buat section break sebelum BAB I
2. Set page numbering: 1, 2, 3... (start from 1)
3. Format judul bab: BAB I PENDAHULUAN (14pt, Bold, ALL CAPS, Center)
4. Format sub bab: 1.1 Latar Belakang (12pt, Bold)

### Step 5: Insert Gambar
1. Cari marker "<!-- GAMBAR:"
2. Hapus marker komentar tersebut
3. Insert gambar sesuai file yang disebutkan
4. Format: Center, 12pt Bold untuk judul, 10pt Italic untuk sumber
5. Pastikan jarak spasi sesuai panduan

### Step 6: Format Tabel
1. Cari tabel dalam dokumen
2. Atur border dan alignment
3. Format judul tabel: Center, Bold, 12pt
4. Format isi: 11pt, 1 spasi

### Step 7: Format Daftar Pustaka
1. Pindah ke bagian DAFTAR PUSTAKA
2. Atur hanging indent 1 cm
3. Spasi: 1 spasi dalam referensi, 2 spasi antar referensi
4. Pastikan urutan [1], [2], [3] sesuai kemunculan di teks

### Step 8: Final Review
1. Cek semua halaman dari awal sampai akhir
2. Verifikasi penomoran halaman (romawi dan arab terpisah)
3. Verifikasi posisi gambar dan tabel
4. Cek daftar isi, daftar gambar, daftar tabel
5. Save as .docx dan .pdf

---

## J. GENERATE GAMBAR DIAGRAM (JIKA BELUM ADA)

### Opsi 1: Menggunakan PlantUML (Online)
1. Buka http://www.plantuml.com/plantuml/
2. Buka file `proposal_images/diagrams_plantuml.txt`
3. Copy salah satu block diagram (@startuml...enduml)
4. Paste ke website PlantUML
5. Submit → Download PNG
6. Save ke folder proposal_images/ dengan nama yang sesuai

### Opsi 2: Menggunakan Draw.io (diagrams.net)
1. Buka https://app.diagrams.net/
2. Create New Diagram
3. Pilih template yang sesuai atau blank
4. Gambar diagram sesuai panduan yang ada di file markdown
5. File → Export as → PNG
6. Save dengan nama yang sesuai

### Opsi 3: Menggunakan Microsoft Visio
1. Buka Microsoft Visio
2. Pilih template UML atau Basic Flowchart
3. Gambar diagram sesuai spesifikasi
4. Save as PNG atau copy-paste langsung ke Word

---

## K. CHECKLIST SEBELUM SUBMIT

### Format dan Layout
- [ ] Margin: Atas 3cm, Bawah 3cm, Kiri 4cm, Kanan 3cm
- [ ] Font: Times New Roman 12pt
- [ ] Spasi teks utama: Double (2 spasi)
- [ ] Spasi daftar pustaka: 1 spasi (dalam referensi), 2 spasi (antar referensi)
- [ ] Indentasi paragraf: 1.25 cm

### Penomoran Halaman
- [ ] Bagian awal: Romawi kecil (i, ii, iii...) di tengah bawah
- [ ] Halaman Judul: TANPA NOMOR (tapi dihitung)
- [ ] Bagian isi: Arab (1, 2, 3...) di kanan atas

### Gambar dan Tabel
- [ ] 10 gambar diagram sudah diinsert dengan benar
- [ ] Judul gambar: 12pt, Bold, Center, "Gambar X.X Judul"
- [ ] Sumber gambar: 10pt, Italic, Center, di bawah gambar
- [ ] Tabel: 11pt, 1 spasi, dengan border
- [ ] Judul tabel: 12pt, Bold, Center, "Tabel X.X Judul"

### Struktur Dokumen
- [ ] Halaman Cover/Sampul (terpisah)
- [ ] Halaman Judul (i)
- [ ] Lembar Persetujuan (ii)
- [ ] Lembar Pengesahan (iii)
- [ ] Pernyataan Orisinalitas (iv)
- [ ] Kata Pengantar (v)
- [ ] Abstrak Indonesia (vi)
- [ ] Abstract Inggris (vii)
- [ ] Daftar Isi (viii)
- [ ] Daftar Gambar (ix)
- [ ] Daftar Tabel (x)
- [ ] BAB I - III (1 - akhir)
- [ ] Daftar Pustaka
- [ ] Lampiran

### Konten
- [ ] Abstrak Indonesia: 120-250 kata
- [ ] Abstract Inggris: 120-250 kata
- [ ] Kata kunci: maksimal 5 kata, huruf kecil, titik koma, urut abjad
- [ ] Daftar pustaka: minimal 5 jurnal dan 5 buku (max 5 tahun)
- [ ] Format kutipan IEEE dengan [1], [2], [3]
- [ ] Hipotesis ada di Bab II

---

## L. CATATAN PENTING

### Hal yang Sering Salah:
1. **Nomor halaman tidak terpisah** antara romawi dan arab → Gunakan Section Break
2. **Margin kiri kurang dari 4cm** → Perlu untuk jilid/binding
3. **Font bukan Times New Roman** → Harus konsisten
4. **Gambar tidak di-center** → Harus center alignment
5. **Sumber gambar tidak italic** → Harus Times New Roman 10pt Italic
6. **Daftar pustaka tidak hanging indent** → Set di Paragraph settings
7. **Spasi tidak konsisten** → Perhatikan 2 spasi untuk teks, 1 spasi untuk daftar

### Tips:
1. Selalu buat backup sebelum mengubah format besar
2. Gunakan "Show/Hide ¶" (Ctrl+Shift+8) untuk melihat spasi dan enter
3. Gunakan Section Break untuk memisahkan format halaman
4. Save versi .docx untuk edit, versi .pdf untuk submit
5. Print preview sebelum final submit untuk cek layout

---

## M. FILE OUTPUT

### Setelah konversi selesai, Anda akan memiliki:

1. **File Word:**
   - `PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.docx`

2. **File PDF:**
   - `PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.pdf`

3. **Folder Gambar:**
   - `proposal_images/` (10 file PNG)

### Untuk Submit ke Prodi:
- 4 eksemplar proposal (tidak dijilid) - serahkan 1 minggu sebelum sempro
- Softcopy .docx dan .pdf
- File program/alat (diupload ke Google Drive AMIK Polibisnis)

---

**Dokumen ini dibuat sesuai Panduan Penyusunan Tugas Akhir AMIK Polibisnis 2025**

**Semoga sukses dalam Seminar Proposal!**

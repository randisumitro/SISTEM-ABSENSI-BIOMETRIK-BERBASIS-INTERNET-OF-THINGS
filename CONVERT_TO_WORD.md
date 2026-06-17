# 📄 CARA CONVERT PROPOSAL KE FILE WORD (.docx)

## Metode 1: Copy-Paste Langsung ke Word (Paling Mudah)

### Langkah-langkah:

1. **Buka file** `PROPOSAL_SEMPRO.md` di VS Code

2. **Tekan** `Ctrl + A` (Select All) kemudian `Ctrl + C` (Copy)

3. **Buka Microsoft Word**

4. **Paste** dengan `Ctrl + V`

5. **Format yang perlu diperbaiki:**
   - Judul bab: Pilih style "Heading 1" (Ctrl+Alt+1)
   - Sub bab: Pilih style "Heading 2" (Ctrl+Alt+2)
   - Body text: Style "Normal"
   - Tabel: Format sesuai kebutuhan

6. **Save as** `.docx`

---

## Metode 2: Gunakan Website Online Converter

### Langkah 1: Convert MD → HTML
1. Buka browser: https://pandoc.org/try/
2. Upload file `PROPOSAL_SEMPRO.md`
3. Pilih output: HTML
4. Download hasil HTML

### Langkah 2: HTML → Word
1. Buka Microsoft Word
2. File → Open → Pilih file HTML yang dihasilkan
3. Word akan otomatis convert ke format DOCX
4. Save as `.docx`

---

## Metode 3: Install Pandoc (Untuk yang Tech-savvy)

### Install Pandoc:
```powershell
# Download dari https://pandoc.org/installing.html
# Atau pakai chocolatey:
choco install pandoc
```

### Convert Command:
```powershell
cd D:\xampp\htdocs\anggun-iot
pandoc PROPOSAL_SEMPRO.md -o PROPOSAL_SEMPRO.docx --reference-doc=template.docx
```

---

## Metode 4: Gunakan Typora (Recommended)

1. **Download & Install Typora**: https://typora.io/

2. **Buka file** `PROPOSAL_SEMPRO.md` di Typora

3. **File → Export → Microsoft Word (.docx)**

4. **Selesai!** Format akan otomatis rapi.

---

## 🎨 FORMAT STANDAR PROPOSAL WORD

### Template yang Harus Ada:

**Cover:**
- Logo Kampus (jika ada)
- Judul Lengkap
- Nama, NIM
- Program Studi
- Institusi
- Tahun

**Halaman Awal:**
- Halaman Persetujuan Pembimbing
- Halaman Pengesahan
- Abstrak (Bahasa Indonesia & Inggris)
- Daftar Isi (Otomatis dari Word)
- Daftar Tabel
- Daftar Gambar

**Konten:**
- Bab 1: Pendahuluan
- Bab 2: Tinjauan Pustaka
- Bab 3: Metodologi

**Referensi:**
- Daftar Pustaka (APA Style)

---

## 📝 FORMATTING TIPS DI WORD

### 1. Set Margin:
```
Layout → Margins → Custom:
- Top: 2.5 cm
- Bottom: 2.5 cm
- Left: 3 cm
- Right: 2.5 cm
```

### 2. Set Font Standar:
```
Home → Font:
- Body: Times New Roman, 12pt
- Heading 1: Times New Roman, 14pt, Bold
- Heading 2: Times New Roman, 12pt, Bold
```

### 3. Set Spacing:
```
Home → Paragraph:
- Line spacing: 1.5
- Paragraph spacing: Before 0pt, After 6pt
- Alignment: Justify
```

### 4. Insert Page Numbers:
```
Insert → Page Number → Bottom of Page → Plain Number 2
```

### 5. Daftar Isi Otomatis:
```
References → Table of Contents → Automatic Table 1
```

---

## ⚡ CARA CEPAT (Copy dari sini)

Kalau malas format manual, copy dari file ini yang sudah di-format:

**File tersedia:**
1. `PROPOSAL_SEMPRO.md` - Source file
2. `TEMPLATE_TUGAS_AKHIR.md` - Template lengkap Bab 1-5

**Rekomendasi:**
- **Untuk Sempro**: Pakai `PROPOSAL_SEMPRO.md` (Bab 1-3)
- **Untuk Sidang**: Pakai `TEMPLATE_TUGAS_AKHIR.md` (Bab 1-5)

---

## 🔗 TOOLS ONLINE GRATIS

| Tool | Link | Keterangan |
|------|------|------------|
| **Pandoc Online** | https://pandoc.org/try/ | Convert MD ke banyak format |
| **Markdown to Word** | https://www.vertopal.com/ | Convert langsung online |
| **Dillinger** | https://dillinger.io/ | Edit MD lalu export DOCX |
| **StackEdit** | https://stackedit.io/ | Editor MD dengan export Word |

---

## 📧 BUTUH BANTUAN?

Kalau masih bingung, cara termudah:
1. **Buka** `PROPOSAL_SEMPRO.md`
2. **Copy semua** (Ctrl+A → Ctrl+C)
3. **Paste ke Word** (Ctrl+V)
4. **Format manual** judul-judul bab
5. **Save** sebagai `.docx`

**Estimasi waktu formatting:** 15-20 menit

---

**Selamat mengedit proposal! 🎓**

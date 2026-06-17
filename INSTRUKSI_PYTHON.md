# INSTRUKSI PENGGUNAAN SCRIPT PYTHON
## Proposal Tugas Akhir AMIK Polibisnis

---

## 📦 PERSIAPAN

### 1. Install Python
Pastikan Python sudah terinstall di komputer Anda:
```bash
python --version
```
Jika belum terinstall, download dari: https://python.org/downloads/

### 2. Install Dependencies
Buka Command Prompt (cmd) atau PowerShell, navigasi ke folder project:
```bash
cd d:\xampp\htdocs\anggun-iot
```

Install library yang dibutuhkan:
```bash
pip install -r requirements.txt
```

### 3. Install Graphviz (Untuk Generate Diagram)
Download dan install Graphviz dari:
- **Windows**: https://graphviz.org/download/
- Pilih "Windows Stable Release"
- Install dengan opsi "Add to PATH"
- Restart Command Prompt setelah install

Verifikasi instalasi:
```bash
dot --version
```

---

## 🎨 OPSI 1: GENERATE DIAGRAM UML DENGAN PYTHON

### Script: `generate_diagrams.py`

Script ini akan generate 6 diagram UML secara otomatis menggunakan Graphviz.

### Cara Penggunaan:

1. **Pastikan Graphviz sudah terinstall** (lihat persiapan di atas)

2. **Jalankan script**:
```bash
cd d:\xampp\htdocs\anggun-iot
python generate_diagrams.py
```

3. **Hasil**: 6 file PNG akan tersimpan di folder `proposal_images/`:
   - `gambar_2_1_kerangka_pemikiran.png`
   - `gambar_2_2_arsitektur_three_tier.png`
   - `gambar_2_3_use_case_diagram.png`
   - `gambar_2_4_erd_diagram.png`
   - `gambar_2_5_dfd_level0.png`
   - `gambar_2_6_dfd_level1.png`

### Catatan:
- Diagram Activity dan Sequence perlu dibuat manual menggunakan Draw.io
- Diagram yang digenerate bisa diedit ulang menggunakan Draw.io untuk penyesuaian

---

## 📝 OPSI 2: GENERATE FILE WORD DENGAN PYTHON

### Script: `convert_to_word.py`

Script ini akan membuat file Word dengan format halaman awal (Cover, Halaman Judul, Persetujuan).

### Cara Penggunaan:

1. **Edit data mahasiswa di script**:
Buka file `convert_to_word.py` dan edit bagian `data = {`:

```python
data = {
    'name': 'BUDI SANTOSO',  # Ganti dengan nama Anda
    'nim': '22020033',       # Ganti dengan NIM Anda
    'title': 'PERANCANGAN DAN IMPLEMENTASI...',  # Judul sudah benar
    'tanggal': '10',         # Tanggal sempro
    'bulan': 'Mei',          # Bulan sempro
    'pembimbing1': 'Basyit Mubarroq Rambe, M.Kom',
    'nidn1': '0117098401',
    'pembimbing2': 'Ahmad Imam Santoso, M.Kom',
    'nidn2': '0117098402',
    'ketua_prodi': 'Husin Sariangsah, M.Kom',
    'nidn_ketua': '0117098407',
}
```

2. **Jalankan script**:
```bash
cd d:\xampp\htdocs\anggun-iot
python convert_to_word.py
```

3. **Hasil**: File `PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.docx`

### Catatan:
- Script ini hanya membuat halaman awal (Cover, Judul, Persetujuan)
- Untuk konten lengkap (BAB I-III), copy-paste dari file markdown
- Atur spasi, font, dan format sesuai panduan secara manual

---

## 🔧 OPSI 3: KONVERSI LENGKAP MENGGUNAKAN PANDOC (ALTERNATIF)

Jika ingin konversi Markdown ke Word yang lebih lengkap:

### Install Pandoc:
Download dari: https://pandoc.org/installing.html

### Konversi:
```bash
cd d:\xampp\htdocs\anggun-iot
pandoc PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.md -o PROPOSAL.docx --reference-doc=template.docx
```

### Keterbatasan:
- Format AMIK Polibisnis (margin, spasi, font) perlu disesuaikan manual
- Gambar perlu diinsert ulang
- Penomoran halaman perlu diatur ulang

---

## 📋 WORKFLOW REKOMENDASI

### Workflow 1: Generate Diagram Saja
```
1. python generate_diagrams.py
2. Buka file di proposal_images/
3. Edit menggunakan Draw.io jika perlu
4. Insert ke dokumen Word secara manual
```

### Workflow 2: Generate Halaman Awal Word
```
1. Edit data di convert_to_word.py
2. python convert_to_word.py
3. Buka PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.docx
4. Copy-paste konten BAB I-III dari markdown
5. Format dan atur spasi sesuai panduan
6. Insert gambar diagram
```

### Workflow 3: Manual Copy-Paste (Paling Direkomendasikan)
```
1. python generate_diagrams.py  (generate gambar)
2. Buka PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.md
3. Copy semua isi
4. Paste ke Microsoft Word
5. Format sesuai panduan (lihat PANDUAN_KONVERSI_WORD.md)
6. Insert gambar dari proposal_images/
```

---

## ❌ TROUBLESHOOTING

### Error: "graphviz not found"
**Solusi**: Install Graphviz dan restart Command Prompt
```bash
# Windows: Download dari https://graphviz.org/download/
# Setelah install, restart cmd
```

### Error: "ModuleNotFoundError: No module named 'docx'"
**Solusi**: Install dependencies
```bash
pip install python-docx markdown graphviz
```

### Error: "Permission denied"
**Solusi**: Jalankan Command Prompt sebagai Administrator

### Diagram tidak muncul / rusak
**Solusi**: 
1. Pastikan Graphviz terinstall dengan benar
2. Cek file tersimpan di proposal_images/
3. Edit ulang menggunakan Draw.io

---

## ✅ CHECKLIST SETELAH MENGGUNAKAN PYTHON

- [ ] `pip install -r requirements.txt` berhasil
- [ ] `python generate_diagrams.py` berhasil (6 gambar tersimpan)
- [ ] `python convert_to_word.py` berhasil (file .docx tersimpan)
- [ ] Semua gambar terlihat dengan benar
- [ ] Format Word sudah disesuaikan (margin, font, spasi)
- [ ] Konten lengkap sudah di-copy dari markdown
- [ ] Nomor halaman sudah diatur (romawi dan arab)
- [ ] Daftar pustaka format IEEE sudah benar

---

## 📚 FILE YANG TERLIBAT

| File | Fungsi |
|------|--------|
| `generate_diagrams.py` | Generate 6 diagram UML otomatis |
| `convert_to_word.py` | Generate halaman awal Word |
| `requirements.txt` | Daftar library Python yang dibutuhkan |
| `PROPOSAL_TUGAS_AKHIR_AMIK_POLIBISNIS.md` | Source proposal lengkap |
| `PANDUAN_KONVERSI_WORD.md` | Panduan format Word lengkap |
| `INSTRUKSI_PYTHON.md` | File ini (instruksi penggunaan) |

---

## 💡 TIPS

1. **Selalu backup** sebelum menjalankan script
2. **Gunakan virtual environment** jika familiar:
   ```bash
   python -m venv venv
   venv\Scripts\activate
   pip install -r requirements.txt
   ```
3. **Edit variabel data** di `convert_to_word.py` sebelum dijalankan
4. **Generate diagram dulu**, baru buat file Word
5. **Cek hasil** di folder `proposal_images/` sebelum digunakan

---

**Semoga sukses dalam menyusun Proposal Tugas Akhir! 🎓**

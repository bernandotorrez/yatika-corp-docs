# Arsitektur dan Opsi Teknologi — Sistem Manajemen Dokumen

---

## I. Sistem Penomoran Dokumen

### Konsep Utama
- Nomor dokumen dibuat **otomatis** oleh sistem dan dijamin tidak tabrakan (no duplicate).
- Nomor bersifat unik per disiplin: contoh `GE-DE-YTKC-001` dan `GM-DE-YTKC-001` dianggap **dokumen yang berbeda**.

### Alasan Penting
- Mengurangi risiko nomor ganda saat beberapa orang upload bersamaan.
- Memudahkan tracking dan audit dokumen.

---

### Format Penomoran

#### Dokumen Umum (3 kode)
```
FORMAT: Disiplin - Tipe Dokumen - Asal/Perusahaan
CONTOH: GE-DE-YTKC
```

| Segmen | Keterangan |
|---|---|
| Disiplin | Kode bidang/disiplin (misal: GE = General, GM = Mechanical) |
| Tipe Dokumen | Jenis dokumen (misal: DE = Design) |
| Asal/Perusahaan | Kode perusahaan asal (misal: YTKC = Yatika Corp) |

#### Dokumen Teknis (5 kode)
```
FORMAT: Proyek - Disiplin - Tipe - Sistem - Asal
CONTOH: RKEF-PE-DR-NSTT-4400
```

| Segmen | Keterangan |
|---|---|
| Proyek | Kode proyek (misal: RKEF) |
| Disiplin | Kode disiplin (misal: PE = Process Engineering) |
| Tipe | Tipe dokumen (misal: DR = Drawing) |
| Sistem | Kode sistem/subsistem (misal: NSTT) |
| Asal | Kode numerik asal (misal: 4400 = Electric Furnace) |

---

### Contoh Penggunaan — Query Dokumen Teknis

> **Permintaan:** "Carikan drawing untuk proyek RKEF, disiplin process, sistem electric furnace, dari NSTT"

**Input ke sistem:**
```
RKEF-PE-DR-NSTT-4400
```

---

## II. Penyimpanan File

### Konsep Utama
- File asli (PDF, Word, scan, dll.) disimpan di **storage khusus**, terpisah dari database.
- Menggunakan struktur folder berdasarkan **tanggal** dan **departemen**.

### Rekomendasi Teknologi: NAS (Network Attached Storage)

| Keunggulan | Detail |
|---|---|
| Kapasitas | Bisa menyimpan jutaan file tanpa penurunan performa |
| Akses Multi-user | Dapat diakses beberapa orang secara bersamaan lewat jaringan |
| Kepemilikan Data | Data 100% milik kantor, bisa diekspor ke sistem kapan saja |

### Alasan Penting
- File aman dan tidak hilang.
- Tidak mengganggu kinerja sistem utama (database terpisah dari storage).

---

## III. Database & Pencarian

### Konsep Utama
- Database digunakan untuk menyimpan **metadata** dokumen, bukan file fisiknya.
- Metadata yang disimpan: nomor dokumen, asal dokumen, tanggal, nama uploader, dan status dokumen.

### Alur Upload Dokumen (1 kali jalan, tidak ada duplikasi kerja)

```
Langkah 1: Buka menu "Upload" di sistem → pilih file → isi data → submit
Langkah 2: File otomatis masuk ke NAS (storage)
Langkah 3: Data metadata otomatis masuk ke database
Langkah 4: Dokumen langsung bisa dicari dan dibuka
```

### Status Dokumen
| Status | Keterangan |
|---|---|
| Pending | Dokumen belum diverifikasi/disetujui |
| Approved | Dokumen sudah diverifikasi dan disetujui |

### Alasan Penting
- Memudahkan monitoring kelengkapan dokumen anak perusahaan **Yatika Corp**.
- Status Pending/Approved memberikan visibilitas real-time atas kelengkapan dokumen.

---

### Contoh Penggunaan — Query Database

> **Permintaan:** "Carikan semua kontrak NSTT bulan Oktober 2025"

**Filter yang digunakan sistem:**
- Asal/Perusahaan: `NSTT`
- Tipe Dokumen: `Kontrak`
- Periode: `Oktober 2025`

---

## Ringkasan Arsitektur Sistem

```
[User Input / Form Upload]
        │
        ▼
[Sistem Pemberian Nomor Otomatis]
        │
        ├──► [NAS / File Storage]  ← menyimpan file fisik (PDF, Word, dll.)
        │
        └──► [Database / Metadata] ← menyimpan info dokumen (nomor, tanggal, status, dll.)
                    │
                    ▼
           [Mesin Pencarian Dokumen]
```

| Komponen | Fungsi | Teknologi |
|---|---|---|
| Penomoran Otomatis | Generate nomor unik per dokumen | Sistem internal (logika kode) |
| File Storage | Menyimpan file fisik | NAS (Network Attached Storage) |
| Database | Menyimpan metadata & status | Database relasional (SQL) |
| Pencarian | Query berdasarkan metadata | Search via form sistem |

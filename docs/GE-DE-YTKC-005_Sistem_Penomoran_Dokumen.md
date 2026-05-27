# GE-DE-YTKC-005 — Sistem Penomoran Dokumen
**Organisasi:** PT Yatika Corporindo Tama (Yatika Corp)
**Tanggal:** Maret 2022

---

## I. Penggunaan

Sistem penomoran ini mengatur penanganan dokumen dalam hal penomoran dan kode dokumen. Sistem ini berfungsi sebagai pemberian identitas untuk seluruh jenis dokumen perusahaan, sekaligus memudahkan dokumentasi, klasifikasi, dan pencarian.

---

## II. Cakupan

- Berlaku untuk **seluruh dokumen** di lingkungan grup PT Yatika Corporindo Tama (Yatika Corp) beserta seluruh anak perusahaannya.
- Mencakup dokumen dari sumber **internal** maupun **eksternal** yang masuk ke lingkungan perusahaan secara formal.
- **Pengecualian:** Penomoran surat-menyurat diatur secara terpisah.

---

## III. Aturan Penomoran Dokumen

### A. Dokumen Umum

```
FORMAT: Disiplin – Tipe Dokumen – Asal Dokumen – Nomor Urut
CONTOH: GE-DE-YTKC-005
```

| Segmen | Keterangan |
|---|---|
| **Disiplin** | Kode klasifikasi bidang (lihat Tabel Kode Disiplin) |
| **Tipe Dokumen** | Kode jenis dokumen (lihat Tabel Tipe Dokumen) |
| **Asal Dokumen** | Kode perusahaan sumber dokumen dalam lingkungan Yatika Corp |
| **Nomor Urut** | Nomor urut berdasarkan disiplin (3 digit, misal: 001, 012) |

---

### B. Dokumen Proyek (Teknis)

```
FORMAT: Kode Proyek – Disiplin – Tipe Dokumen – Sistem/Area – Asal Dokumen – Nomor Urut
CONTOH: RKEF-PE-DR-NSTT-4400-345
```

| Segmen | Keterangan |
|---|---|
| **Kode Proyek** | Ditentukan oleh perusahaan pemilik proyek (misal: RKEF, RSBI, CMPL) |
| **Disiplin** | Kode klasifikasi bidang (lihat Tabel Kode Disiplin) |
| **Tipe Dokumen** | Kode jenis dokumen (lihat Tabel Tipe Dokumen) |
| **Sistem/Area** | Kode sistem atau area operasional pada proyek (lihat Tabel Sistem & Area) |
| **Asal Dokumen** | Kode perusahaan sumber dokumen |
| **Nomor Urut** | Nomor urut berdasarkan disiplin (3 digit) |

---

## IV. Referensi Kode

### Tabel Kode Disiplin

| Kode | Deskripsi |
|---|---|
| AP | Apparatus Engineering |
| AU | Authority Engineering |
| CD | Commissioning Documentation |
| CS | Civil, Structural & Architecture |
| EL | Electrical System |
| EN | Engineering & Design |
| GE | General |
| GM | Guidance, Manual Book |
| HS | Health, Safety Environment |
| IC | Instrumentation & Control |
| ME | Mechanical Engineering |
| NC | Noise Control Engineering |
| PE | Process Engineering |
| PL | Plant & Piping Engineering |
| PM | Project Management |
| QA | Quality Assurance & Control |
| TD | Construction Documentation |
| VD | Vendor Documentation |

---

### Tabel Tipe Dokumen

| Kode | Deskripsi | Kode | Deskripsi |
|---|---|---|---|
| BR | Brochure | LS | List |
| CA | Calculation | MA | Manual |
| CC | Concept | MM | Minutes of Meeting |
| CE | Certificate | OS | Order Sheet |
| CH | Chart | PC | Pictures |
| CL | Check List | PL | Plan |
| CM | Comparison | PR | Procedure |
| CT | Contract | PT | Prospect |
| DE | Description | RE | Request |
| DG | Diagram | RP | Report |
| DR | Drawing | RQ | Requisition |
| DS | Data Sheet | SL | Status Log |
| EV | Evaluation | SP | Specification |
| FO | Form Sheet | ST | Study |
| IN | Invoice | TS | Time Schedule |
| LP | Licences and Permits | | |

---

### Tabel Sistem & Area Operasional — Proyek RKEF (Smelter Plant)

> Kode area digunakan pada segmen **Sistem/Area** di nomor dokumen proyek.

#### Main Plant (Line 1/2/3/4)

| Kode Area | Deskripsi |
|---|---|
| 1000 | Raw Material Receiving and Handling Area |
| 1100 | Ore Receiving and Handling Area |
| 1200 | Coal Receiving and Handling Area |
| 1300 | Sub Material Receiving and Handling Area |
| 2000 | Rotary Dryer Area |
| 2100 | Rotary Dryer |
| 2200 | Sizing Area |
| 2300 | Dust Treatment Area |
| 2400 | Conditioned Ore Storage and Handling Area |
| 3000 | Rotary Kiln Area |
| 3100 | Mixing and Pelletizing Plant |
| 3200 | Rotary Kiln |
| 3300 | Multicyclone |
| 3400 | Flue Gas Transport |
| 4000 | Electric Furnace Area |
| 4100 | Calcine Transport |
| 4200 | Top Bin System |
| 4300 | Electrode |
| 4400 | Electric Furnace |
| 4500 | Cooling System |
| 4600 | Metal Tapping System |
| 5000 | Casting Area |
| 5100 | Tilting Machine |
| 5200 | Casting Machine |
| 5300 | Packing Produk |
| 6000 | Slag Granulation System |
| 6100 | Slag Tapping System |
| 6200 | Slag Granulation Pond |
| 6300 | Slag Transportation System |

#### Auxiliaries (Line 0)

| Kode Area | Deskripsi |
|---|---|
| 8100 | Coal Mill Plant |
| 8200 | Substation, Cubicle and SVAR Compensator |
| 8300 | Emergency Power System / Compressed Air Station |
| 8400 | Laboratory |
| 8500 | Electrical & Instrument Workshop |
| 8600 | Mechanical Workshop |
| 8700 | Warehouse |
| 8800 | Jetty |
| 8900 | Oxygen and Nitrogen Plant |
| 9100 | Water Intake System |
| 9200 | Fresh Water Main Pipe System |
| 9300 | Fresh Water Storage |
| 9400 | Demineralized Water Treatment Plant |
| 9500 | Main Office |
| 9600 | Fire Fighting System |
| 0000 | General |

---

## V. Contoh Penomoran

### A. Dokumen Umum

| Nomor Dokumen | Judul | Keterangan |
|---|---|---|
| `GM-DE-YTKC-001` | Standar Etika Perusahaan di Lingkungan Yatika Corp | GM=Guidance/Manual; DE=Description; YTKC=Yatika Corp; 001=urutan ke-1 disiplin GM |
| `GM-DE-YTKC-002` | Tatalaksana Surat Menyurat Internal dan Eksternal | GM=Guidance/Manual; DE=Description; YTKC=Yatika Corp; 002=urutan ke-2 disiplin GM |
| `GM-HS-PRSS-005` | Tatalaksana K3 di Lingkungan PT Prabu Sanjaya Sakti | GM=Guidance; HS=Health Safety; PRSS=PT Prabu Sanjaya Sakti; 005=urutan ke-5 disiplin GM |
| `GE-CA-TMRI-012` | Perhitungan Harga Komoditi Produk Logam dan Turunannya | GE=General; CA=Calculation; TMRI=PT Transmetal Refining Indonesia; 012=urutan ke-12 disiplin GE |

---

### B. Dokumen Teknis (Proyek)

| Nomor Dokumen | Judul | Keterangan |
|---|---|---|
| `RKEF-PE-DR-NSTT-4400-345` | Gambar Teknis Electric Furnace | RKEF=proyek Rotary Kiln-Electric Furnace; PE=Process Engineering; DR=Drawing; NSTT=PT Nikel Smelting Sultra; 4400=Electric Furnace; 345=urutan ke-345 disiplin PE |
| `DBHI-EL-PR-PRSS-4100-005` | Sistem Kelistrikan Kamar Bedah Syaraf RS DBHI | DBHI=Dewata Bali International Hospital; EL=Electrical; PR=Procedure; PRSS=PT Prabu Sanjaya Sakti; 4100=Ruang Operasi; 005=urutan ke-5 disiplin EL |
| `RKEF-CS-DE-NSTT-3100-143` | Rancangan Tapak dan Struktur Mixing & Pelletizing Plant | RKEF=proyek RKEF; CS=Civil Structural & Arch; DE=Description; NSTT=PT Nikel Smelting Sultra; 3100=Mixing & Pelletizing Plant; 143=urutan ke-143 disiplin CS |
| `CTMT-EN-CA-MBID-3200-479` | Perhitungan Material Balance Continuous Steering | CTMT=Cathode Material; EN=Engineering & Design; CA=Calculation; MBID=PT Material Baterai Indonesia; 3200=Rotary Kiln; 479=urutan ke-479 disiplin EN |

---

## Ringkasan Pola Nomor Dokumen

```
DOKUMEN UMUM:
[DISIPLIN]-[TIPE]-[ASAL]-[NOMOR]
  Contoh: GE-CA-TMRI-012

DOKUMEN PROYEK/TEKNIS:
[PROYEK]-[DISIPLIN]-[TIPE]-[ASAL]-[AREA]-[NOMOR]
  Contoh: RKEF-PE-DR-NSTT-4400-345
```

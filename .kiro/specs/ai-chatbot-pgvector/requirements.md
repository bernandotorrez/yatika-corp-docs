# Requirements Document

## Introduction

Fitur AI Chatbot dengan integrasi PostgreSQL + pgvector untuk sistem manajemen dokumen Yatika Corp. Fitur ini memungkinkan pengguna mencari dan menemukan dokumen melalui percakapan natural language dengan chatbot AI. Sistem melakukan chunking, embedding, dan vector search terhadap dokumen yang di-upload untuk memberikan hasil pencarian yang relevan dan akurat.

Migrasi database dari MySQL ke PostgreSQL diperlukan untuk mengaktifkan ekstensi pgvector yang mendukung penyimpanan dan pencarian vector embedding.

## Glossary

- **Chatbot_Service**: Layanan AI chatbot yang menerima pesan natural language dari pengguna dan mengembalikan dokumen yang relevan berdasarkan vector similarity search
- **Embedding_Service**: Layanan yang menghasilkan vector embedding dari teks menggunakan model text-embedding-3-large melalui API ai.sumopod.com
- **Chunking_Service**: Layanan yang memecah konten dokumen menjadi potongan-potongan teks (chunks) yang lebih kecil untuk proses embedding
- **Vector_Store**: Penyimpanan vector embedding di PostgreSQL menggunakan ekstensi pgvector
- **Document_Processor**: Proses pipeline yang menangani chunking, embedding, dan penyimpanan vector ketika dokumen di-upload
- **Similarity_Search**: Pencarian dokumen berdasarkan kedekatan (cosine similarity) antara vector query pengguna dan vector dokumen yang tersimpan
- **Chunk**: Potongan teks dari dokumen yang telah dipecah oleh Chunking_Service, disimpan bersama vector embedding-nya
- **MinIO_Storage**: Object storage yang menyimpan file dokumen asli
- **AI_API**: Endpoint API di ai.sumopod.com yang menyediakan layanan embedding dan chat completion

## Requirements

### Requirement 1: Migrasi Database ke PostgreSQL

**User Story:** Sebagai tim development, saya ingin memigrasi database dari MySQL ke PostgreSQL, sehingga sistem dapat menggunakan ekstensi pgvector untuk vector search.

#### Acceptance Criteria

1. THE Document_Processor SHALL menggunakan PostgreSQL sebagai database utama dengan seluruh tabel dan relasi yang sebelumnya ada di MySQL tersedia di PostgreSQL
2. WHEN migrasi database dijalankan, THE Document_Processor SHALL mempertahankan seluruh data existing dari MySQL ke PostgreSQL dengan jumlah row per tabel di PostgreSQL sama persis dengan jumlah row di MySQL sebelum migrasi
3. WHEN PostgreSQL telah aktif, THE Vector_Store SHALL mengaktifkan ekstensi pgvector pada database
4. IF koneksi ke PostgreSQL gagal setelah timeout 5 detik, THEN THE Document_Processor SHALL mencatat error ke log dan mengembalikan pesan error yang menyebutkan jenis kegagalan koneksi dan nama host database yang tidak dapat dijangkau
5. WHEN migrasi database selesai, THE Document_Processor SHALL memverifikasi bahwa seluruh foreign key constraint dan index dari skema MySQL telah terbentuk di PostgreSQL

### Requirement 2: Document Chunking

**User Story:** Sebagai sistem, saya ingin memecah konten dokumen menjadi chunks yang lebih kecil, sehingga setiap bagian dokumen dapat di-embed dan dicari secara independen.

#### Acceptance Criteria

1. WHEN dokumen baru di-upload ke MinIO_Storage, THE Chunking_Service SHALL membaca konten dokumen dan memecahnya menjadi chunks dengan ukuran maksimal 1000 token per chunk dan overlap 200 token antar chunk yang berurutan
2. THE Chunking_Service SHALL memproses dokumen dalam waktu maksimal 60 detik per dokumen, dan setiap chunk SHALL menyertakan metadata berupa posisi urutan chunk (sequence number) serta total jumlah chunk dari dokumen tersebut
3. WHEN dokumen berhasil dipecah, THE Chunking_Service SHALL menyimpan setiap chunk beserta referensi ke dokumen asal (document_id), posisi urutan chunk, dan teks konten chunk di database dalam satu transaksi
4. IF konten dokumen kosong (0 byte) atau tidak dapat dibaca karena format tidak didukung, THEN THE Chunking_Service SHALL mencatat error berisi document_id dan alasan kegagalan, menandai status dokumen sebagai "chunking_failed", dan tidak menyimpan chunk apapun untuk dokumen tersebut
5. IF proses chunking gagal di tengah pemrosesan karena timeout atau error sistem, THEN THE Chunking_Service SHALL melakukan rollback semua chunk yang sudah tersimpan untuk dokumen tersebut dan menandai status dokumen sebagai "chunking_failed"

### Requirement 3: Vector Embedding Generation

**User Story:** Sebagai sistem, saya ingin menghasilkan vector embedding dari setiap chunk dokumen, sehingga dokumen dapat dicari menggunakan similarity search.

#### Acceptance Criteria

1. WHEN chunk baru tersimpan di database, THE Embedding_Service SHALL mengirim teks chunk ke AI_API menggunakan model text-embedding-3-large untuk menghasilkan vector embedding dalam waktu maksimal 60 detik dari saat chunk tersimpan
2. WHEN AI_API mengembalikan vector embedding, THE Embedding_Service SHALL menyimpan vector tersebut di Vector_Store terkait dengan chunk_id yang bersangkutan sehingga vector dapat di-query berdasarkan chunk
3. THE Vector_Store SHALL menyimpan vector embedding dengan dimensi 3072 sesuai output model text-embedding-3-large
4. IF AI_API tidak merespons dalam waktu 30 detik, THEN THE Embedding_Service SHALL melakukan retry maksimal 3 kali dengan interval exponential backoff dimulai dari 2 detik (2s, 4s, 8s)
5. IF seluruh retry gagal, THEN THE Embedding_Service SHALL menandai chunk sebagai pending_embedding dengan menyimpan timestamp kegagalan terakhir dan jumlah percobaan yang telah dilakukan, serta mencatat error ke log
6. IF teks chunk kosong atau hanya berisi whitespace, THEN THE Embedding_Service SHALL menandai chunk sebagai skipped_embedding tanpa mengirim request ke AI_API
7. WHEN chunk berstatus pending_embedding terdeteksi oleh scheduled job, THE Embedding_Service SHALL mencoba ulang proses embedding untuk chunk tersebut maksimal 5 kali total sebelum menandai chunk sebagai failed_embedding permanen

### Requirement 4: Document Upload Pipeline Integration

**User Story:** Sebagai pengguna, saya ingin dokumen yang di-upload otomatis diproses untuk chunking dan embedding, sehingga dokumen langsung dapat dicari melalui chatbot.

#### Acceptance Criteria

1. WHEN dokumen baru berhasil di-upload ke MinIO_Storage, THE Document_Processor SHALL memulai pipeline pemrosesan secara asynchronous dalam waktu maksimal 5 detik setelah upload selesai, yang mencakup tahapan: text extraction, chunking, embedding generation, dan penyimpanan vector ke vector store
2. WHILE pipeline pemrosesan sedang berjalan, THE Document_Processor SHALL menandai status dokumen sebagai "processing" dan menampilkan indikator status tersebut kepada pengguna saat dokumen dilihat di daftar dokumen
3. WHEN seluruh chunks dari dokumen berhasil di-embed dan disimpan ke vector store, THE Document_Processor SHALL menandai status dokumen sebagai "indexed" dalam waktu maksimal 1 detik setelah chunk terakhir tersimpan
4. IF pipeline pemrosesan gagal pada salah satu tahapan (text extraction, chunking, embedding, atau penyimpanan vector), THEN THE Document_Processor SHALL menandai status dokumen sebagai "indexing_failed", mencatat tahapan yang gagal beserta pesan error, dan mempertahankan file asli di MinIO_Storage tanpa perubahan
5. IF dokumen dengan status "indexing_failed" di-retry oleh pengguna, THEN THE Document_Processor SHALL memulai ulang pipeline dari tahapan yang gagal dan mengubah status kembali ke "processing"
6. WHEN pipeline pemrosesan selesai dengan status "indexed", THE Document_Processor SHALL memastikan seluruh chunks dokumen dapat ditemukan melalui pencarian similarity di vector store dalam waktu maksimal 3 detik setelah status berubah

### Requirement 5: AI Chatbot Natural Language Search

**User Story:** Sebagai pengguna, saya ingin mencari dokumen menggunakan bahasa natural melalui chatbot, sehingga saya dapat menemukan dokumen tanpa harus mengingat nomor atau kode dokumen.

#### Acceptance Criteria

1. WHEN pengguna mengirim pesan chat dengan panjang antara 1 hingga 500 karakter, THE Chatbot_Service SHALL menghasilkan vector embedding dari pesan tersebut menggunakan model text-embedding-3-large
2. IF pesan chat kosong atau melebihi 500 karakter, THEN THE Chatbot_Service SHALL menolak permintaan dan menampilkan pesan error yang menginformasikan batas panjang pesan yang diperbolehkan
3. WHEN embedding query tersedia, THE Chatbot_Service SHALL melakukan Similarity_Search terhadap Vector_Store dan mengembalikan maksimal 10 chunks dengan cosine similarity score tertinggi
4. THE Chatbot_Service SHALL menyertakan informasi dokumen berupa: nomor dokumen, judul, link download, discipline code, document type, dan similarity score (ditampilkan dengan presisi 2 desimal, rentang 0.00 hingga 1.00) dalam setiap item respons
5. WHEN tidak ada dokumen dengan similarity score di atas threshold 0.7, THE Chatbot_Service SHALL menginformasikan bahwa tidak ditemukan dokumen yang relevan dan menyarankan pengguna untuk menggunakan kata kunci yang berbeda
6. IF layanan embedding atau Vector_Store tidak tersedia, THEN THE Chatbot_Service SHALL menampilkan pesan error yang menginformasikan bahwa layanan pencarian sedang tidak tersedia dan meminta pengguna mencoba kembali
7. THE Chatbot_Service SHALL merespons pesan pengguna dalam waktu maksimal 5 detik, diukur dari saat pesan dikirim hingga respons diterima oleh pengguna

### Requirement 6: Chat Conversation Interface

**User Story:** Sebagai pengguna, saya ingin berinteraksi dengan chatbot melalui interface percakapan yang natural, sehingga pengalaman pencarian dokumen terasa seperti berbicara dengan asisten manusia.

#### Acceptance Criteria

1. THE Chatbot_Service SHALL menyediakan endpoint API untuk menerima pesan chat dari pengguna dengan panjang pesan maksimal 1000 karakter per pesan
2. WHEN pengguna mengirim pesan, THE Chatbot_Service SHALL menyimpan riwayat percakapan untuk konteks dengan maksimal 50 pesan terakhir per sesi percakapan
3. THE Chatbot_Service SHALL mendukung bahasa Indonesia dan bahasa Inggris dalam memproses pesan pengguna, dengan mendeteksi bahasa input secara otomatis dan merespons dalam bahasa yang sama
4. WHEN pengguna mengirim pesan yang merupakan permintaan pencarian dokumen (contoh: "carikan saya dokumen kontrak PT ABC"), THE Chatbot_Service SHALL melakukan pencarian berdasarkan konteks pesan dan mengembalikan maksimal 10 dokumen yang sesuai beserta judul, nomor dokumen, dan tanggal dokumen
5. IF pengguna mengirim pesan yang bukan merupakan permintaan pencarian dokumen, THEN THE Chatbot_Service SHALL merespons dengan panduan penggunaan chatbot yang menjelaskan kemampuan pencarian dokumen dan contoh format permintaan yang valid
6. IF Chatbot_Service gagal memproses pesan dalam waktu 30 detik, THEN THE Chatbot_Service SHALL mengembalikan pesan error yang mengindikasikan kegagalan pemrosesan dan meminta pengguna untuk mencoba kembali
7. IF pengguna mengirim pesan kosong atau hanya berisi spasi, THEN THE Chatbot_Service SHALL mengembalikan pesan yang meminta pengguna memasukkan pertanyaan atau permintaan pencarian dokumen

### Requirement 7: Vector Index Optimization

**User Story:** Sebagai tim development, saya ingin vector search dioptimasi dengan indexing yang tepat, sehingga pencarian tetap cepat meskipun jumlah dokumen bertambah.

#### Acceptance Criteria

1. THE Vector_Store SHALL menggunakan IVFFlat index pada kolom vector embedding ketika jumlah chunks kurang dari atau sama dengan 50.000
2. THE Similarity_Search SHALL menyelesaikan pencarian dan mengembalikan hasil dalam waktu kurang dari 500 milidetik (diukur dari awal query hingga hasil diterima oleh aplikasi) untuk database dengan hingga 100.000 chunks
3. WHEN jumlah chunks melebihi 50.000, THE Vector_Store SHALL membuat ulang index menggunakan HNSW index dengan parameter ef_construction minimal 64 dan m minimal 16 pada kolom vector embedding
4. IF proses pembuatan atau rebuilding index gagal, THEN THE Vector_Store SHALL mempertahankan index yang sudah ada sebelumnya dan mencatat error ke dalam log sistem
5. WHEN index baru selesai dibuat, THE Vector_Store SHALL memverifikasi bahwa pencarian similarity tetap mengembalikan hasil dalam waktu kurang dari 500 milidetik sebelum menghapus index lama

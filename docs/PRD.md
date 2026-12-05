# Product Requirements Document (PRD)
## TUNTAS — Tindak Lanjut Urusan Naskah Terpadu Administrasi Surat

**Tagline:** *"Dari Pengajuan hingga Tindak Lanjut, Terpantau dan Terpadu."*  
**Lokus:** Fakultas Ilmu Sosial dan Ilmu Politik (FISIP)  
**Tech Stack:** Laravel, Livewire, Tailwind CSS, Supabase (PostgreSQL & Storage), Docker & Docker Compose

---

## 1. Ringkasan Eksekutif
TUNTAS adalah sistem informasi berbasis web untuk mendigitalisasi dan mengintegrasikan proses administrasi surat mahasiswa di lingkungan FISIP—mulai dari pengajuan surat secara online, verifikasi dan penerbitan oleh admin fakultas, pencatatan pengiriman ke instansi eksternal (dinas, desa, kecamatan, lembaga lain), hingga pemantauan konfirmasi penerimaan dan respons tindak lanjut dari instansi tujuan secara *real-time*.

---

## 2. Arsitektur & Tech Stack
* **Backend Framework:** Laravel (versi terbaru / Laravel 11+)
* **Frontend & Interaktivitas:** Livewire 3 + Alpine.js + Tailwind CSS
* **Database:** Supabase (PostgreSQL) dihubungkan melalui koneksi `pgsql` (Transaction/Session Pooler) di Laravel Eloquent.
* **File Storage:** Supabase Storage (menggunakan S3-compatible driver `league/flysystem-aws-s3-v3` di Laravel) untuk menyimpan dokumen pendukung mahasiswa dan file PDF surat yang telah diterbitkan/disahkan.
* **Containerization & Runtime:** Docker & Docker Compose (PHP-FPM + Nginx atau Laravel Sail, serta Node.js untuk Vite) dengan ekstensi `pdo_pgsql` dan `pgsql` terpasang di dalam image.
* **PDF Generation (Opsional/Pengembangan):** DomPDF atau Browsershot jika surat ingin di-generate otomatis dari template, atau fitur upload PDF surat yang sudah ditandatangani.

---

## 3. Pengguna & Hak Akses (RBAC)
Sistem menerapkan pembatasan akses ketat berdasarkan peran (*Role-Based Access Control*):

| Peran (`role`) | Hak Akses & Kewenangan | Batasan Akses Data |
| :--- | :--- | :--- |
| **Admin Fakultas** (`admin`) | Pengelola utama sistem. Memverifikasi pengajuan, mengembalikan untuk revisi, memproses & menerbitkan surat (nomor & pengesahan), mencatat pengiriman, mengelola daftar instansi, memantau respons, dan mengelola arsip digital. | Akses penuh ke seluruh data pengajuan, instansi, dan arsip. |
| **Mahasiswa** (`mahasiswa`) | Mengajukan surat, melengkapi/memperbaiki data jika diminta, melihat status & riwayat pengajuan, serta memantau status penerimaan dan respons instansi. | Hanya dapat melihat dan mengedit pengajuan miliknya sendiri. |
| **Instansi Eksternal** (`instansi`) | Melihat surat yang ditujukan kepada instansinya, mengonfirmasi penerimaan surat, dan memberikan respons tindak lanjut. | Akses terbatas; hanya dapat melihat surat yang ditujukan kepada instansinya sendiri. |

---

## 4. Alur Kerja Sistem (End-to-End Workflow)
1. **Tahap 1 — Pengajuan (Mahasiswa):** Mahasiswa login, mengisi formulir pengajuan surat beserta dokumen pendukung, lalu mengirim pengajuan.
2. **Tahap 2 — Verifikasi & Penerbitan (Admin Fakultas):** Admin memeriksa kelengkapan data.
   * *Jika tidak lengkap:* Admin mengembalikan pengajuan ke mahasiswa dengan catatan revisi (`Perlu perbaikan data`). Mahasiswa mendapat notifikasi dan memperbaiki data.
   * *Jika lengkap:* Admin memproses surat, menambahkan nomor surat dan dokumen yang telah ditandatangani/disahkan.
3. **Tahap 3 — Pengiriman Surat Keluar (Admin Fakultas):** Admin mencatat pengiriman surat ke instansi tujuan (nomor surat, tanggal kirim, dokumen surat). Instansi tujuan menerima pemberitahuan.
4. **Tahap 4 — Konfirmasi Penerimaan (Instansi Eksternal):** Instansi membuka surat masuk di portalnya dan mengonfirmasi status penerimaan (`Sudah diterima` / `Belum diterima`).
5. **Tahap 5 — Respons & Tindak Lanjut (Instansi Eksternal):** Instansi memberikan respons atas permohonan (`Disetujui`, `Ditolak`, `Masih dalam proses`, atau `Perlu informasi/dokumen tambahan`) beserta catatan.
6. **Tahap 6 — Dokumentasi & Arsip (Admin Fakultas & Sistem):** Jika proses selesai, admin menandai surat sebagai selesai dan menyimpannya ke dalam arsip digital. Seluruh perubahan status tercatat di riwayat (*audit trail*).

---

## 5. Spesifikasi Fitur Fungsional

### 5.1. Halaman Utama & Autentikasi
* **Landing Page:** Menampilkan identitas TUNTAS, penjelasan singkat alur sistem, dan tombol Login.
* **Autentikasi:** Login berbasis email/NIM dan password untuk Mahasiswa, Admin Fakultas, dan Instansi Eksternal.

### 5.2. Formulir Pengajuan Surat (Mahasiswa)
Formulir reaktif (Livewire) dengan validasi real-time yang memuat:
* Identitas Mahasiswa: Nama Lengkap, NIM, Program Studi, Nomor Kontak (WA/HP).
* Detail Kegiatan: Mata Kuliah / Nama Kegiatan, Anggota Kelompok (input dinamis/repeater jika berkelompok).
* Detail Surat: Jenis Surat (Observasi, Penelitian, Pengantar Kegiatan, dll.), Tujuan Pengajuan, Rencana Tanggal Kegiatan.
* Instansi Tujuan: Pilih dari daftar instansi terdaftar atau input manual (Nama & Alamat Instansi).
* Lampiran: Upload dokumen pendukung (PDF/JPG/PNG) ke Supabase Storage.

### 5.3. Dashboard Mahasiswa
* Ringkasan statistik pengajuan (Total, Diproses, Perlu Revisi, Selesai).
* Tabel riwayat pengajuan dengan indikator status yang jelas (Status Internal, Status Penerimaan Instansi, dan Status Respons Instansi).
* Fitur edit/revisi pengajuan khusus saat status `Perlu perbaikan data` (menampilkan catatan kekurangan dari Admin).
* Timeline riwayat perjalanan surat.

### 5.4. Dashboard Admin Fakultas
* **Manajemen Pengajuan:** Filter berdasarkan status, prodi, jenis surat, dan pencarian NIM/Nama.
* **Verifikasi:** Tombol *Setujui untuk Diproses* atau *Kembalikan untuk Perbaikan* (wajib isi catatan revisi).
* **Penerbitan & Pengesahan:** Input Nomor Surat, Tanggal Surat, dan upload file PDF surat yang sudah disahkan/ditandatangani.
* **Pencatatan Pengiriman:** Menentukan akun/data Instansi Tujuan, tanggal pengiriman, dan metode pengiriman.
* **Manajemen Instansi:** CRUD data instansi eksternal beserta akun aksesnya.
* **Monitoring & Arsip:** Memantau status penerimaan & respons instansi, serta tombol *Selesaikan & Arsipkan*.

### 5.5. Portal Instansi Eksternal
* Daftar surat masuk yang ditujukan khusus untuk instansi terkait (beserta tombol preview/download PDF surat).
* **Aksi Konfirmasi Penerimaan:** Mengubah status penerimaan (`Sudah Diterima` / `Belum Diterima`) dengan timestamp otomatis.
* **Aksi Pemberian Respons:** Memilih hasil respons (`Disetujui`, `Ditolak`, `Masih dalam Proses`, `Perlu Informasi Tambahan`) + kolom catatan/pesan tindak lanjut + opsional upload surat balasan.

### 5.6. Sistem Pemisahan Status Surat
Sesuai desain produk, sistem **wajib memisahkan** status utama/internal, status penerimaan, dan status respons:

1. **Status Alur Utama (`status`):**
   * `submitted` (Pengajuan masuk)
   * `verifying` (Menunggu verifikasi)
   * `revision_needed` (Perlu perbaikan data)
   * `processing` (Sedang diproses)
   * `awaiting_signature` (Menunggu tanda tangan/pengesahan)
   * `ready_to_send` / `sent` (Siap dikirim / Sudah dikirim)
   * `archived` (Selesai dan diarsipkan)
2. **Status Penerimaan Instansi (`receipt_status`):**
   * `pending` (Menunggu konfirmasi)
   * `received` (Sudah diterima)
   * `not_received` (Belum diterima)
3. **Status Respons Instansi (`response_status`):**
   * `pending` (Menunggu respons)
   * `in_progress` (Sedang diproses instansi)
   * `approved` (Disetujui)
   * `rejected` (Ditolak)
   * `needs_info` (Perlu tindak lanjut / informasi tambahan)

### 5.7. Notifikasi & Arsip Digital
* **Notifikasi In-App (Database Notifications):** Muncul di navbar (Livewire polling/event) saat ada pengajuan baru (Admin), permintaan revisi atau update status (Mahasiswa), dan surat masuk baru (Instansi).
* **Halaman Arsip Digital:** Menampilkan seluruh surat berstatus `archived` lengkap dengan dokumen surat, riwayat pengiriman, konfirmasi penerimaan, respons instansi, dan fitur filter/pencarian.

---

## 6. Rancangan Skema Database (Supabase PostgreSQL)

1. **`users`**: `id`, `name`, `email`, `password`, `role` (`admin`, `mahasiswa`, `instansi`), `nim` (nullable), `prodi` (nullable), `phone`, `agency_id` (nullable FK ke `agencies`), `timestamps`.
2. **`agencies` (Instansi Tujuan)**: `id`, `name`, `type` (Dinas/Desa/Kecamatan/Lainnya), `address`, `email`, `phone`, `timestamps`.
3. **`letter_types` (Jenis Surat)**: `id`, `name`, `code`, `description`, `is_active`, `timestamps`.
4. **`letter_requests` (Pengajuan & Surat)**:
   * `id`, `user_id` (FK mahasiswa), `letter_type_id` (FK), `agency_id` (nullable FK), `custom_agency_name`, `custom_agency_address`
   * `course_or_activity`, `group_members` (JSONB), `purpose`, `planned_date`
   * `letter_number` (nullable), `issued_file_path` (nullable), `sent_at` (nullable)
   * `status` (enum/string), `revision_note` (text, nullable)
   * `receipt_status`, `received_at` (nullable)
   * `response_status`, `response_note` (text, nullable), `response_file_path` (nullable), `responded_at` (nullable)
   * `archived_at` (nullable), `timestamps`.
5. **`letter_attachments` (Dokumen Pendukung)**: `id`, `letter_request_id` (FK), `file_name`, `file_path`, `file_type`, `timestamps`.
6. **`letter_status_logs` (Audit Trail)**: `id`, `letter_request_id` (FK), `user_id` (pelaku perubahan), `status_type` (`main`/`receipt`/`response`), `old_status`, `new_status`, `note`, `created_at`.
7. **`notifications`**: Tabel standar Laravel Notifications.

---

## 7. Kebutuhan Non-Fungsional & Keamanan
* **Keamanan Akses:** Implementasi Laravel Policies (`LetterRequestPolicy`) untuk memastikan mahasiswa tidak bisa mengakses ID surat milik orang lain dan instansi tidak bisa mengakses surat instansi lain.
* **Audit Trail:** Setiap perubahan status wajib mencatat `user_id` dan `timestamp` ke tabel `letter_status_logs`.
* **Portabilitas & Konsistensi Environment:** Seluruh aplikasi dijalankan dalam container Docker (`dev-to-prod parity`) agar konfigurasi PHP, ekstensi PostgreSQL, dan Node.js konsisten di setiap lingkungan pengembangan maupun server produksi.
* **Responsif:** Tampilan antarmuka harus ramah perangkat mobile (terutama bagi mahasiswa yang memantau status lewat HP).
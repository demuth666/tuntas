# Task List Pengembangan — TUNTAS

Daftar tugas terstruktur untuk membangun **TUNTAS** menggunakan **Laravel 11+, Livewire 3, Tailwind CSS, Supabase (PostgreSQL & Storage), dan Docker**.

---

## Fase 1: Setup Proyek, Docker & Supabase
- [x] Inisialisasi proyek Laravel 11+ baru.
- [x] Buat `Dockerfile` dengan PHP 8.2+ FPM, Composer, Node.js/NPM, serta ekstensi wajib (`pdo_pgsql`, `pgsql`, `zip`, `gd`, `mbstring`, `bcmath`).
- [x] Buat `docker-compose.yml` dengan service `app` (PHP-FPM), `webserver` (Nginx), dan `node` (Vite dev server) + konfigurasi `nginx/default.conf`.
- [x] Jalankan `docker compose up -d --build` dan verifikasi aplikasi dapat diakses di localhost.
- [x] Install Livewire 3 (`docker compose exec app composer require livewire/livewire`) dan Tailwind CSS.
- [x] Konfigurasi koneksi database Supabase PostgreSQL di `.env` (`DB_CONNECTION=pgsql`, Session/Transaction Pooler) dan uji koneksi via `docker compose exec app php artisan migrate:status`.
- [x] Install `league/flysystem-aws-s3-v3` di dalam container dan konfigurasi disk `supabase` di `config/filesystems.php` untuk Supabase Storage.

## Fase 2: Database, Model, Enum & Autentikasi (RBAC)
- [x] Buat PHP Backed Enums: `UserRole`, `LetterStatus`, `ReceiptStatus`, dan `ResponseStatus` lengkap dengan method `label()` dan `color()`.
- [x] Buat migrations untuk tabel: `agencies`, `letter_types`, `users` (tambah kolom `role`, `nim`, `prodi`, `phone`, `agency_id`), `letter_requests`, `letter_attachments`, `letter_status_logs`, dan `notifications`.
- [x] Jalankan migrasi ke Supabase: `docker compose exec app php artisan migrate`.
- [x] Buat Eloquent Models beserta relasinya (`User`, `Agency`, `LetterType`, `LetterRequest`, `LetterAttachment`, `LetterStatusLog`).
- [x] Buat `DatabaseSeeder` (akun demo Admin Fakultas, Mahasiswa, Instansi Eksternal, serta master data Jenis Surat & Instansi) dan jalankan via Docker.
- [x] Implementasi halaman Landing Page dan sistem Login/Logout (Livewire) dengan redirect otomatis sesuai `role`.
- [x] Lihat referensi untuk design web nya di docs/design, gunakan lah warna biru navy untuk warna nya
- [x] gunakan lah skill unslop untuk unslop design 
- [x] ganti untuk gambar gambar nya dengan gambar yang sesuai dengan web
- [x] Buat Middleware role (`EnsureUserHasRole`) dan `LetterRequestPolicy` untuk isolasi data antar peran.

## Fase 3: Service Layer & Fitur Mahasiswa
- [x] Buat `App\Services\LetterWorkflowService` untuk menangani transisi status dan pencatatan otomatis ke `letter_status_logs`.
- [x] Buat komponen Livewire `Mahasiswa\CreateLetterRequest`:
  - [x] Form identitas, kegiatan, dan input dinamis anggota kelompok (`group_members` JSONB).
  - [x] Pilihan instansi terdaftar atau input manual instansi baru.
  - [x] Upload multi-file dokumen pendukung ke Supabase Storage (`attachments/{id}/`).
- [x] Buat komponen Livewire `Mahasiswa\Dashboard`:
  - [x] Kartu ringkasan statistik pengajuan.
  - [x] Tabel riwayat pengajuan dengan 3 badge status terpisah (Utama, Penerimaan, Respons).
- [x] Buat komponen Livewire `Mahasiswa\EditLetterRequest` (hanya bisa diakses jika status `revision_needed`, menampilkan `revision_note` dari Admin).
- [x] Buat komponen `Shared\LetterDetail` yang menampilkan detail surat, dokumen lampiran/hasil, dan timeline `letter_status_logs`.

## Fase 4: Fitur Admin Fakultas
- [x] Buat komponen Livewire `Admin\Dashboard` dengan filter (status, prodi, jenis surat) dan pencarian NIM/Nama.
- [x] Implementasi aksi **Verifikasi**:
  - [x] Setujui untuk diproses (`processing`).
  - [x] Kembalikan untuk perbaikan (`revision_needed`) dengan validasi wajib isi `revision_note`.
- [x] Implementasi aksi **Penerbitan & Pengesahan**:
  - [x] Input `letter_number`, ubah status ke `awaiting_signature` / `ready_to_send`.
  - [x] Upload file PDF surat resmi ke Supabase Storage (`issued-letters/{id}/`).
- [x] Implementasi aksi **Pencatatan Pengiriman**:
  - [x] Pilih instansi tujuan, catat `sent_at`, ubah status ke `sent`.
- [x] Buat komponen Livewire `Admin\AgencyManager` (CRUD Instansi Eksternal + pembuatan akun login `instansi`).
- [x] Buat komponen Livewire `Admin\LetterTypeManager` (CRUD Jenis Surat).

## Fase 5: Portal Instansi Eksternal
- [x] Buat komponen Livewire `Instansi\Dashboard` yang hanya menampilkan surat keluar dengan `agency_id === auth()->user()->agency_id`.
- [x] Tambahkan tombol preview/download PDF surat resmi dari Supabase Storage (menggunakan temporary signed URL jika bucket private).
- [x] Implementasi aksi **Konfirmasi Penerimaan**:
  - [x] Ubah `receipt_status` (`received` / `not_received`) dan simpan `received_at`.
- [x] Implementasi aksi **Pemberian Respons**:
  - [x] Pilih `response_status` (`in_progress`, `approved`, `rejected`, `needs_info`), isi `response_note`, dan opsional upload surat balasan ke `agency-responses/{id}/`.

## Fase 6: Notifikasi & Arsip Digital
- [x] Buat Laravel Database Notifications untuk setiap event penting (pengajuan baru, permintaan revisi, surat dikirim ke instansi, konfirmasi & respons instansi).
- [x] Buat komponen `Shared\NotificationBell` di navbar dengan Livewire polling/event.
- [x] Tambahkan aksi **Selesaikan & Arsipkan** (`archived` + `archived_at`) pada Dashboard Admin.
- [x] Buat halaman `Admin\ArchiveIndex` (Arsip Digital) dengan fitur filter tanggal, instansi, jenis surat, dan pencarian nomor surat.

## Fase 7: Testing, Polish & Deployment (Docker)
- [x] Tulis Feature Test (Pest/PHPUnit) untuk otorisasi RBAC (mahasiswa tidak bisa akses surat lain, instansi tidak bisa akses surat instansi lain).
- [x] Tulis Feature Test untuk alur transisi status & verifikasi pencatatan `letter_status_logs`.
- [x] Jalankan test dan formatter via Docker:
  - [x] `docker compose exec app php artisan test`
  - [x] `docker compose exec app ./vendor/bin/pint`
- [x] Buat `Dockerfile.prod` (multi-stage build: build Vite assets + optimasi Composer `--no-dev` + cache config/route/view Laravel).
- [x] Uji build image produksi secara lokal sebelum deployment ke server.

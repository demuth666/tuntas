# AGENTS.md — TUNTAS

Dokumen ini adalah panduan utama bagi AI coding agent dalam mengembangkan, memelihara, dan menguji proyek **TUNTAS** (*Tindak Lanjut Urusan Naskah Terpadu Administrasi Surat*).

## 1. Gambaran Proyek & Tech Stack

* **Domain:** Sistem informasi administrasi surat mahasiswa Fakultas Ilmu Sosial dan Ilmu Politik (FISIP) dari pengajuan, verifikasi, penerbitan, pengiriman ke instansi eksternal, hingga pemantauan konfirmasi penerimaan dan respons instansi.
* **Backend:** Laravel 11+ (PHP 8.2+)
* **Frontend:** Livewire 3, Alpine.js, Tailwind CSS
* **Database:** Supabase (PostgreSQL via koneksi `pgsql` Laravel Eloquent)
* **File Storage:** Supabase Storage (menggunakan S3-compatible driver `league/flysystem-aws-s3-v3`)
* **Containerization & Environment:** Docker & Docker Compose (PHP-FPM/Nginx atau Laravel Sail, serta Node.js untuk Vite)
* **Referensi Utama:** Selalu rujuk `PRD.md` untuk spesifikasi fitur dan `task.md` untuk progres tugas.

## 2. Aturan Domain & Bisnis (CRITICAL)

Setiap perubahan kode **wajib** mematuhi aturan bisnis berikut:

1. **Tiga Peran Pengguna (RBAC):**
   * `admin` (Admin Fakultas): Pengelola utama, akses penuh ke seluruh pengajuan, penerbitan, pengiriman, data instansi, dan arsip.
   * `mahasiswa`: Hanya boleh melihat, membuat, dan merevisi pengajuan miliknya sendiri (`user_id === auth()->id()`).
   * `instansi`: Hanya boleh melihat surat yang ditujukan ke instansinya (`agency_id === auth()->user()->agency_id`), mengonfirmasi penerimaan, dan memberikan respons.
   * **Wajib:** Gunakan Laravel Policies (`LetterRequestPolicy`) dan middleware role pada setiap route dan action Livewire. Jangan pernah mengandalkan penyembunyian tombol di UI saja.

2. **Pemisahan Status Surat (Jangan Digabung):**
   Status penerimaan dan status respons **harus terpisah** dari status alur utama:
   * `status` (Alur Internal): `submitted`, `verifying`, `revision_needed`, `processing`, `awaiting_signature`, `ready_to_send`, `sent`, `archived`.
   * `receipt_status` (Penerimaan Instansi): `pending`, `received`, `not_received`.
   * `response_status` (Respons Instansi): `pending`, `in_progress`, `approved`, `rejected`, `needs_info`.

3. **Audit Trail Wajib:**
   * Setiap perubahan pada `status`, `receipt_status`, atau `response_status` **wajib** mencatat log ke tabel `letter_status_logs` (`letter_request_id`, `user_id`, `status_type`, `old_status`, `new_status`, `note`, `created_at`).
   * Gunakan Service class atau Model Observer agar pencatatan log tidak pernah terlewat.

4. **Alur Revisi Mahasiswa:**
   * Mahasiswa hanya diizinkan mengedit data pengajuan ketika `status === 'revision_needed'`.
   * Saat Admin mengembalikan pengajuan untuk revisi, kolom `revision_note` wajib diisi.

## 3. Konvensi Arsitektur & Kode

### Laravel & Livewire
* **Struktur Komponen Livewire:** Pisahkan berdasarkan peran agar rapi:
  * `App\Livewire\Mahasiswa\*`
  * `App\Livewire\Admin\*`
  * `App\Livewire\Instansi\*`
  * `App\Livewire\Shared\*` (misal: notifikasi navbar, detail timeline surat)
* **Business Logic:** Hindari menumpuk logika bisnis kompleks di dalam komponen Livewire. Ekstrak ke Service/Action classes (misal: `App\Services\LetterWorkflowService`).
* **Validasi:** Gunakan Livewire `#[Validate]` attributes atau Form Objects (`Livewire\Form`) untuk formulir yang kompleks seperti Formulir Pengajuan Surat.
* **Enum PHP:** Gunakan Backed Enums PHP (`App\Enums\LetterStatus`, `ReceiptStatus`, `ResponseStatus`, `UserRole`) beserta method `label()` dan `color()` untuk badge Tailwind CSS.

### Docker & Environment
* Semua proses PHP (`artisan`, `composer`, `pint`, `test`) dan Node.js (`npm`) **wajib** dijalankan di dalam container Docker, bukan langsung di mesin host, agar versi PHP/ekstensi konsisten.
* Pastikan ekstensi PHP `pdo_pgsql` dan `pgsql` terpasang di dalam `Dockerfile` untuk koneksi ke Supabase PostgreSQL.
* Gunakan `docker-compose.yml` dengan service minimal: `app` (PHP-FPM/Laravel), `webserver` (Nginx) atau Laravel Sail, dan `node` (Vite dev server) jika dipisah. Database tetap terhubung langsung ke cloud Supabase (atau PostgreSQL lokal khusus untuk testing).

### Database (Supabase PostgreSQL)
* Gunakan tipe data yang kompatibel dengan PostgreSQL (misal: `jsonb` untuk `group_members`).
* Perhatikan *N+1 query problem*; selalu gunakan eager loading (`with(['user', 'letterType', 'agency', 'logs'])`) pada tabel dashboard.
* Jangan men-hardcode kredensial Supabase; selalu ambil dari `.env` (`DB_*` dan `AWS_*` / `SUPABASE_*`).

### File Storage (Supabase Storage)
* Simpan dokumen pendukung mahasiswa di folder `attachments/{letter_request_id}/`.
* Simpan PDF surat resmi yang diterbitkan admin di folder `issued-letters/{letter_request_id}/`.
* Simpan surat balasan instansi (opsional) di folder `agency-responses/{letter_request_id}/`.
* Validasi tipe file (`pdf,jpg,jpeg,png`) dan batas ukuran file (misal maks `5MB`) di sisi server.

## 4. Perintah Pengembangan & Pengujian (Docker)

Jalankan perintah berikut melalui Docker Compose (asumsi nama service PHP adalah `app`; sesuaikan jika menggunakan `./vendor/bin/sail`):

```bash
# Menyalakan container di background
docker compose up -d

# Menjalankan migrasi database ke Supabase
docker compose exec app php artisan migrate

# Menjalankan seeder (data dummy role, jenis surat, instansi)
docker compose exec app php artisan db:seed

# Build / jalankan Vite untuk Tailwind CSS & Livewire assets
docker compose exec app npm run dev

# Format kode PHP sesuai standar Laravel Pint
docker compose exec app ./vendor/bin/pint

# Menjalankan automated test (Pest / PHPUnit)
docker compose exec app php artisan test
```

## 5. Panduan Kerja AI Agent

* **Sebelum menulis kode:** Periksa `docker-compose.yml`, `Dockerfile`, serta cek apakah migration, model, enum, atau policy terkait sudah ada.
* **Eksekusi Perintah:** Selalu awali perintah `php`, `composer`, dan `npm` dengan `docker compose exec app ...` (atau `./vendor/bin/sail ...` jika proyek memakai Sail).
* **Saat membuat fitur baru:** Selalu sertakan proteksi otorisasi (Policy/Middleware), validasi input, dan pencatatan `letter_status_logs` jika menyentuh perubahan status.
* **UI/UX:** Gunakan Tailwind CSS yang bersih, responsif (mobile-friendly untuk mahasiswa), dan konsisten dengan identitas akademik FISIP.
* **Testing:** Setiap fitur inti (terutama alur otorisasi antar peran dan transisi status) harus memiliki Feature Test untuk memastikan mahasiswa tidak bisa mengakses surat orang lain dan instansi tidak bisa mengakses surat instansi lain.

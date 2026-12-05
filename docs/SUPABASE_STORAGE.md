# Setup Supabase Object Storage (S3-Compatible) — TUNTAS

Konfigurasi Laravel untuk **Supabase Object Storage** sudah terpasang di `src/config/filesystems.php` (disk `supabase`), `LetterWorkflowService`, dan `LetterFileController` (termasuk signed temporary URL untuk preview dokumen).

Project Supabase yang terhubung pada `src/.env` saat ini adalah:
- **Project Ref:** `hhloovhznfvbhszjdaag`
- **Region:** `ap-southeast-1`
- **Bucket Target:** `tuntas-files`

## 1. Buat Bucket di Supabase Dashboard

1. Buka **Storage -> Files** di project Supabase `hhloovhznfvbhszjdaag`:
   `https://supabase.com/dashboard/project/hhloovhznfvbhszjdaag/storage/files`
2. Klik **New bucket**:
   - **Name:** `tuntas-files`
   - **Public bucket:** **Nonaktif / Private** (disarankan, karena seluruh file lampiran mahasiswa, surat resmi admin, dan balasan instansi dilindungi policy RBAC dan diakses lewat controller / presigned URL).
   - **File size limit (opsional):** `5 MB` (atau `10 MB`).
   - **Allowed MIME types (opsional):** `application/pdf`, `image/jpeg`, `image/png`.

## 2. Generate S3 Access Keys

1. Buka **Storage Settings** di Supabase Dashboard:
   `https://supabase.com/dashboard/project/hhloovhznfvbhszjdaag/storage/settings`
2. Pada bagian **S3 Access Keys** (pastikan protokol S3 aktif), klik **New access key**.
3. Simpan **Access Key ID** dan **Secret Access Key** yang muncul.

> Catatan keamanan: S3 Access Keys memiliki akses penuh ke seluruh bucket S3 (melewati RLS) dan **hanya boleh disimpan di server** (`src/.env` lokal atau **Railway Variables**), jangan pernah di-commit ke Git.

## 3. Isi Environment Variables

### Lokal (`src/.env`)

Endpoint dan region untuk project `hhloovhznfvbhszjdaag` sudah diisi di `src/.env`. Anda tinggal mengisi `SUPABASE_STORAGE_KEY` dan `SUPABASE_STORAGE_SECRET`:

```env
FILESYSTEM_DISK=supabase

SUPABASE_STORAGE_KEY=ISI_ACCESS_KEY_ID_DARI_SUPABASE
SUPABASE_STORAGE_SECRET=ISI_SECRET_ACCESS_KEY_DARI_SUPABASE
SUPABASE_STORAGE_REGION=ap-southeast-1
SUPABASE_STORAGE_BUCKET=tuntas-files
SUPABASE_STORAGE_ENDPOINT=https://hhloovhznfvbhszjdaag.storage.supabase.co/storage/v1/s3
SUPABASE_STORAGE_URL=https://hhloovhznfvbhszjdaag.supabase.co/storage/v1/object/public/tuntas-files
SUPABASE_STORAGE_PATH_STYLE=true
```

### Production (Railway Variables)

Tambahkan variabel yang sama pada tab **Variables** service Railway Anda.

## 4. Verifikasi Koneksi

Setelah mengisi key, jalankan command verifikasi untuk menguji upload, pengecekan file, pembuatan presigned URL, dan penghapusan file probe:

- **Lokal (Docker):**
  ```bash
  docker compose exec app php artisan supabase:check-storage
  ```
- **Railway (CLI):**
  ```bash
  railway run php artisan supabase:check-storage
  ```

Jika berhasil, output akan menampilkan `Koneksi Supabase Object Storage OK (bucket: tuntas-files).`

# Panduan Deploy TUNTAS ke Railway

Konfigurasi Railway sudah tersedia di `railway.toml` dan otomatis membangun image produksi menggunakan `Dockerfile.prod` (PHP 8.4 FPM + Nginx + Vite build + Laravel optimization).

## 1. Buat Project di Railway

1. Buka [Railway](https://railway.app) -> **New Project** -> **Deploy from GitHub repo**.
2. Pilih repository `demuth666/tuntas`.
3. Railway akan membaca `railway.toml`:
   - Builder: `DOCKERFILE` (`Dockerfile.prod`)
   - Healthcheck: `/up`
   - Port Nginx otomatis mengikuti variabel `PORT` yang diberikan Railway.

## 2. Tambahkan Environment Variables

Masuk ke tab **Variables** pada service web TUNTAS dan isi variabel berikut:

### Wajib (Aplikasi)

```env
APP_NAME=TUNTAS
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:ISI_DENGAN_HASIL_KEY_GENERATE
APP_URL=https://NAMA-DOMAIN-RAILWAY-ANDA.up.railway.app

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stderr
LOG_LEVEL=info

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database

RUN_MIGRATIONS_ON_BOOT=true
RUN_SEED_ON_BOOT=false
```

> Generate `APP_KEY` secara lokal dengan perintah:
> `php src/artisan key:generate --show` (atau `openssl rand -base64 32` diawali `base64:`).

### Pilihan A: Database Supabase PostgreSQL + Supabase Storage (Sesuai Arsitektur Utama)

```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.YOUR_PROJECT_REF
DB_PASSWORD=YOUR_SUPABASE_DB_PASSWORD
DB_SSLMODE=require
DB_PGSQL_EMULATE_PREPARES=true

FILESYSTEM_DISK=supabase
SUPABASE_STORAGE_KEY=YOUR_S3_ACCESS_KEY
SUPABASE_STORAGE_SECRET=YOUR_S3_SECRET_KEY
SUPABASE_STORAGE_REGION=ap-southeast-1
SUPABASE_STORAGE_BUCKET=tuntas-files
SUPABASE_STORAGE_ENDPOINT=https://YOUR_PROJECT_REF.storage.supabase.co/storage/v1/s3
SUPABASE_STORAGE_URL=https://YOUR_PROJECT_REF.supabase.co/storage/v1/object/public/tuntas-files
SUPABASE_STORAGE_PATH_STYLE=true
```

### Pilihan B: Railway PostgreSQL Plugin

Jika menggunakan service **PostgreSQL** bawaan Railway:

```env
DB_CONNECTION=pgsql
DATABASE_URL=${{Postgres.DATABASE_URL}}
DB_SSLMODE=prefer
```

> Catatan penyimpanan file: Container Railway bersifat ephemeral. Gunakan **Supabase Storage** (`FILESYSTEM_DISK=supabase`) atau pasang **Railway Volume** pada path `/var/www/html/storage/app` jika memakai `FILESYSTEM_DISK=local`.

## 3. Seeding Data Awal (Sekali Saja)

Untuk mengisi data awal role, akun demo, jenis surat, dan instansi:

- **Cara 1 (Dashboard Variables):** Set `RUN_SEED_ON_BOOT=true` untuk deploy pertama, lalu kembalikan ke `false` setelah deploy selesai agar password akun yang sudah diubah tidak tertimpa ulang saat restart.
- **Cara 2 (Railway CLI):**
  ```bash
  railway run php artisan db:seed --force
  ```

## 4. Custom Domain / `APP_URL`

Setelah Railway men-generate domain publik (mis. `https://tuntas-production.up.railway.app`), pastikan nilai `APP_URL` di Variables sama persis dengan domain publik tersebut lalu redeploy.

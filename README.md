# Website Konveksi Comos

Aplikasi website konveksi berbasis Laravel dengan halaman publik dan panel admin
Filament untuk mengelola katalog, kategori produk, bahan, portofolio, pelanggan,
dan pengaturan WhatsApp.

## Teknologi

- PHP 8.4
- Laravel 13
- Filament 5
- MySQL 8.4
- Node.js 22
- Vite 8
- Tailwind CSS 4
- Nginx untuk development, Caddy untuk produksi

## Struktur Aplikasi

- Halaman publik: `/home`
- Panel admin Filament: `/admin`
- Resource admin: kategori, katalog, bahan katalog, portofolio, dan pelanggan
- Pengaturan WhatsApp: `/admin/whatsapp-settings`
- Penyimpanan gambar: disk `public` pada `storage/app/public`
- Queue, session, dan cache: database

Seeder bawaan membuat kategori produk dan data katalog contoh. Akses panel
memakai satu akun aktif yang sudah ada di database. `DemoDataSeeder` dapat
membuat akun demo `admin@admin.com` di database kosong dengan kata sandi acak
yang tidak ditampilkan. Kata sandi akun yang ada dapat diganti melalui
`app:reset-admin-password`.

## Menjalankan dengan Docker Compose

`compose.yaml` ditujukan untuk development. Untuk mesin produksi, gunakan
`compose-production.yaml` seperti dijelaskan di bawah.

### Prasyarat

- Git
- Docker Engine atau Docker Desktop
- Docker Compose v2 (`docker compose`)
- Port `8080` dan `5173` tersedia

### Setup Pertama Kali

Semua perintah dijalankan dari direktori utama proyek.

1. Salin konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

2. Sesuaikan bagian utama `.env`:

   ```dotenv
   APP_NAME="Konveksi Web"
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost:8080
   APP_PORT=8080
   VITE_PORT=5173

   DB_CONNECTION=mysql
   DB_HOST=db-konveksi-web
   DB_PORT=3306
   DB_DATABASE=db_konveksi
   DB_USERNAME=user-app
   DB_PASSWORD=secret_konveksi
   ```

   `DB_HOST` harus menggunakan nama service `db-konveksi-web`, bukan
   `localhost`, karena Laravel berjalan di dalam container.

3. Build dan jalankan seluruh service:

   ```bash
   docker compose up -d --build
   ```

   Service yang dijalankan:

   | Service | Fungsi | Port host |
   | --- | --- | --- |
   | `nginx-konveksi-web` | Web server | `8080` |
   | `app-konveksi-web` | PHP-FPM dan Laravel | internal `9000` |
   | `db-konveksi-web` | MySQL 8.4 | `3306` |
   | `node-konveksi-web` | Vite development server | `5173` |

   Container Node otomatis menjalankan `npm ci` jika dependency belum tersedia,
   kemudian menjalankan Vite dengan hot module replacement.

4. Instal dependency Composer dan jalankan package discovery:

   ```bash
   docker compose exec -u root app-konveksi-web composer install
   ```

5. Buat application key:

   ```bash
   docker compose exec app-konveksi-web php artisan key:generate
   ```

6. Buat tabel database dan isi data contoh:

   ```bash
   docker compose exec app-konveksi-web php artisan migrate --seed --no-interaction
   ```

7. Buat symbolic link untuk gambar publik dan bersihkan cache:

   ```bash
   docker compose exec app-konveksi-web php artisan storage:link
   docker compose exec app-konveksi-web php artisan optimize:clear
   ```

8. Jika menyiapkan database demo yang kosong, buat data demo dan atur kata
   sandi akun demo melalui prompt tersembunyi:

   ```bash
   docker compose exec app-konveksi-web php artisan db:seed --class=DemoDataSeeder --no-interaction
   docker compose exec app-konveksi-web php artisan app:reset-admin-password admin@admin.com
   ```

   Untuk database yang sudah memiliki akun admin, gunakan akun tersebut;
   seeder demo tidak diperlukan untuk login.

9. Pastikan semua container aktif:

   ```bash
   docker compose ps
   ```

### URL Development

- Website: <http://localhost:8080/home>
- Login admin: <http://localhost:8080/admin>
- Vite development server: <http://localhost:5173>

Rute `/` belum didefinisikan. Gunakan `/home` untuk membuka halaman publik.

## Penggunaan Sehari-hari

Jalankan kembali aplikasi:

```bash
docker compose up -d
```

Pantau status dan log:

```bash
docker compose ps
docker compose logs -f
```

Pantau satu service:

```bash
docker compose logs -f nginx-konveksi-web
docker compose logs -f app-konveksi-web
docker compose logs -f node-konveksi-web
docker compose logs -f db-konveksi-web
```

Hentikan container tanpa menghapus database:

```bash
docker compose down
```

Build ulang setelah mengubah `Dockerfile`, `compose.yaml`, atau dependency PHP:

```bash
docker compose up -d --build
docker compose exec -u root app-konveksi-web composer install
```

## Perintah Development

### Laravel

```bash
docker compose exec app-konveksi-web php artisan route:list
docker compose exec app-konveksi-web php artisan migrate:status
docker compose exec app-konveksi-web php artisan optimize:clear
docker compose exec app-konveksi-web php artisan queue:work
```

Ganti kata sandi akun admin melalui prompt tersembunyi:

```bash
docker compose exec app-konveksi-web php artisan app:reset-admin-password admin@admin.com
```

Queue worker hanya diperlukan ketika sedang mengembangkan fitur yang
mengirimkan job ke queue.

### Database

Jalankan migration terbaru:

```bash
docker compose exec app-konveksi-web php artisan migrate
```

Isi ulang data dari seeder:

```bash
docker compose exec app-konveksi-web php artisan db:seed
```

Reset seluruh tabel dan jalankan seeder:

```bash
docker compose exec app-konveksi-web php artisan migrate:fresh --seed
```

> **Peringatan:** `migrate:fresh` menghapus seluruh tabel dan data pada database
> aktif. Gunakan hanya pada database development.

### Testing dan Code Style

```bash
docker compose exec app-konveksi-web composer test
docker compose exec app-konveksi-web php artisan test --compact
docker compose exec app-konveksi-web vendor/bin/pint --format agent
```

### Frontend

Vite otomatis dijalankan oleh `node-konveksi-web`. Jika dependency frontend
berubah atau volume `node_modules` bermasalah:

```bash
docker compose stop node-konveksi-web
docker compose run --rm --no-deps node-konveksi-web npm ci
docker compose up -d node-konveksi-web
```

Untuk membuat asset production:

```bash
docker compose run --rm --no-deps node-konveksi-web npm run build
```

## Menjalankan Tanpa Docker

Gunakan metode ini hanya jika PHP, extension PHP, Composer, Node.js, dan MySQL
sudah terpasang pada komputer.

### Prasyarat Native

- PHP `>= 8.4`
- Extension PHP: `bcmath`, `exif`, `gd`, `intl`, `mbstring`, `opcache`,
  `pcntl`, `pdo_mysql`, dan `zip`
- Composer 2
- Node.js `>= 22.13`
- MySQL 8

### Setup Native

1. Instal dependency dan buat `.env`:

   ```bash
   composer install
   npm ci
   cp .env.example .env
   php artisan key:generate
   ```

2. Atur koneksi MySQL lokal di `.env`:

   ```dotenv
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_konveksi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Buat database `db_konveksi` terlebih dahulu dan sesuaikan kredensial dengan
   konfigurasi MySQL lokal.

3. Siapkan database dan storage. Untuk database demo kosong, buat akun demo
   serta atur kata sandinya:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan db:seed --class=DemoDataSeeder --no-interaction
   php artisan app:reset-admin-password admin@admin.com
   ```

4. Jalankan seluruh proses development:

   ```bash
   composer dev
   ```

   Perintah tersebut menjalankan server Laravel, queue listener, log viewer, dan
   Vite. Gunakan URL yang ditampilkan pada terminal; secara default aplikasi
   tersedia di <http://127.0.0.1:8000/home>.

## Penyimpanan Gambar

Gambar yang diunggah melalui Filament disimpan pada:

```text
storage/app/public/katalog
storage/app/public/katalog_bahan
storage/app/public/kategori
storage/app/public/portofolio
```

File upload tidak disimpan di Git. Untuk memindahkan data ke komputer lain,
salin direktori gambar beserta databasenya, lalu jalankan:

```bash
docker compose exec app-konveksi-web php artisan storage:link
docker compose exec app-konveksi-web php artisan optimize:clear
```

Path file pada database harus sama dengan path file di `storage/app/public`.

## Troubleshooting

### Laravel tidak dapat terhubung ke MySQL

Pastikan database sehat dan `DB_HOST` menggunakan nama service Docker:

```bash
docker compose ps
docker compose logs --tail=100 db-konveksi-web
```

```dotenv
DB_HOST=db-konveksi-web
DB_PORT=3306
```

### Perubahan frontend tidak muncul

```bash
docker compose logs --tail=100 node-konveksi-web
docker compose restart node-konveksi-web
```

Pastikan browser dapat mengakses port `5173`.

### Gambar tidak tampil

```bash
docker compose exec app-konveksi-web php artisan storage:link
docker compose exec app-konveksi-web php artisan optimize:clear
```

### Masalah permission atau dependency Composer

```bash
docker compose exec -u root app-konveksi-web composer install
docker compose exec -u root app-konveksi-web chown -R appuser:appgroup storage bootstrap/cache
```

### Reset environment Docker

```bash
docker compose down
docker compose up -d --build
```

Jangan gunakan `docker compose down -v` kecuali seluruh database, dependency
Composer, dan dependency Node memang boleh dihapus.

## Menjalankan di mesin produksi

Siapkan Docker Compose v2, domain yang mengarah ke IP mesin, serta port TCP 80
dan 443 yang terbuka. Caddy memperoleh sertifikat HTTPS otomatis. File
`compose-production.yaml` membangun aset Vite dan Filament ke dalam image,
menjalankan migrasi, lalu memulai PHP-FPM, queue worker, MySQL, dan Caddy.
Tidak ada Vite dev server atau bind mount kode sumber pada stack ini.

1. Salin `.env.production.example` menjadi `.env.production`, isi domain dan
   dua kata sandi database yang berbeda. Buat `APP_KEY` dengan
   `printf 'base64:%s\n' "$(openssl rand -base64 32)"` dan simpan hasilnya di
   `.env.production`. Jangan commit file tersebut.
2. Validasi dan mulai stack:

   ```bash
   docker compose --env-file .env.production -f compose-production.yaml config --quiet
   docker compose --env-file .env.production -f compose-production.yaml up -d --build
   docker compose --env-file .env.production -f compose-production.yaml ps
   ```

3. Periksa rute kesehatan di `https://DOMAIN_ANDA/up` dan halaman publik.
   Data katalog, riwayat, dan gambar dari mesin lama perlu dipindahkan melalui
   backup database serta volume `app_storage` sebelum situs baru dipakai.
   Stack baru dengan database kosong belum memiliki akun panel atau konten
   operasional.

Pada deploy berikutnya, jalankan perintah `up -d --build` yang sama. Volume
`db_data`, `app_storage`, dan `caddy_data` menyimpan data lintas pergantian
container; sertakan ketiganya dalam prosedur backup.

# Panduan Deploy ke cPanel — Kecamatan Giritontro (Sistem Layanan Terpadu)

Panduan ini disiapkan untuk memasang aplikasi Laravel `giritontro-laporan` berdampingan dengan WordPress utama di cPanel Kecamatan Giritontro tanpa mengganggu situs WordPress yang sudah berjalan di `public_html`.

---

## 1. Persiapan Domain, PHP, dan Database di cPanel

1. **Siapkan Subdomain (atau Addon Domain):**
   - Buka **Domains** di cPanel, buat subdomain misalnya `layanan.kec.giritontro.wonogirikab.go.id` (pastikan A record / wildcard DNS sudah diarahkan oleh Diskominfo Wonogiri).
   - Atur **Document Root** subdomain tersebut ke:
     `/home/<username_cpanel>/giritontro-laporan/public`
   - *Catatan:* Jangan menaruh folder inti Laravel di dalam `public_html` agar file `.env` dan `storage/` tidak bisa diakses publik.
2. **Atur Versi PHP (MultiPHP Manager):**
   - Buka **MultiPHP Manager** di cPanel.
   - Pilih subdomain `layanan.kec.giritontro.wonogirikab.go.id` → set ke **PHP 8.2** atau **PHP 8.3** (domain utama WordPress tetap bisa dibiarkan di versi PHP-nya sendiri).
   - Pastikan ekstensi PHP berikut aktif di **Select PHP Version / PHP Extensions**: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`, `zip`.
3. **Buat Database MySQL:**
   - Buka **MySQL Databases** (atau **Manage My Databases**).
   - Buat database baru (mis. `kecgir_layanan`), buat user baru dengan password kuat, lalu tambahkan user ke database dengan **ALL PRIVILEGES**.

---

## 2. Mengunggah Aplikasi ke Server

### Jalur A — Jika cPanel Memiliki Terminal / SSH & Composer
1. Buka **Terminal** di cPanel, masuk ke home directory (`cd ~`).
2. Clone repositori atau ekstrak arsip kode ke `~/giritontro-laporan`.
3. Masuk ke folder proyek dan install dependensi produksi:
   ```bash
   cd ~/giritontro-laporan
   composer install --no-dev --optimize-autoloader
   ```

### Jalur B — Jika cPanel Tidak Memiliki Terminal / Composer
1. Di komputer lokal Anda (yang sudah memiliki `vendor/`):
   ```bash
   composer install --no-dev --optimize-autoloader
   npm run build
   ```
2. Kompres seluruh isi proyek menjadi ZIP (kecuali `.env`, `.git`, dan `node_modules`, pastikan `vendor/` dan `public/build/` ikut masuk).
3. Buka **File Manager** di cPanel → masuk ke `/home/<username_cpanel>/`, buat folder `giritontro-laporan`, unggah ZIP, lalu **Extract**.

---

## 3. Konfigurasi `.env` Produksi

Salin `.env.example` menjadi `.env` di `/home/<username_cpanel>/giritontro-laporan/.env`, lalu sesuaikan baris berikut:

```dotenv
APP_NAME="Kecamatan Giritontro - Sistem Layanan Terpadu"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://layanan.kec.giritontro.wonogirikab.go.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=username_database_anda
DB_PASSWORD=password_database_anda

SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
CACHE_DRIVER=file
FILESYSTEM_DISK=local

# Akun Admin Kecamatan pertama (isi dengan kredensial rahasia sebelum seeding)
GIRITONTRO_ADMIN_NAME="Administrator Kecamatan Giritontro"
GIRITONTRO_ADMIN_EMAIL=admin@kec.giritontro.wonogirikab.go.id
GIRITONTRO_ADMIN_PASSWORD=ganti-password-acak-minimal-12-karakter

# Integrasi Berita, Pengumuman, Agenda & PPID dari WordPress
GIRITONTRO_WP_API_URL=https://kec.giritontro.wonogirikab.go.id/wp-json/wp/v2
GIRITONTRO_PPID_URL=https://kec.giritontro.wonogirikab.go.id/ppid
```

> **Penting:** Setelah `php artisan key:generate`, simpan salinan `APP_KEY` di tempat aman terpisah dari backup database karena data NIK & Nomor KK pada permohonan surat dienkripsi menggunakan `APP_KEY`.

---

## 4. Migrasi, Seeding, Symlink Storage, & Optimasi

Jika ada Terminal cPanel, jalankan:
```bash
cd ~/giritontro-laporan
php artisan key:generate
php artisan migrate --force --seed
php artisan storage:link
php artisan optimize
```

Pastikan permission folder berikut writable (`755` atau `775`):
- `storage/` (beserta seluruh subfoldernya)
- `bootstrap/cache/`

---

## 5. SSL, Cron Job, dan Integrasi ke WordPress

1. **Aktifkan SSL (HTTPS):**
   - Buka **SSL/TLS Status** di cPanel → jalankan **Run AutoSSL** untuk subdomain `layanan.kec.giritontro.wonogirikab.go.id`.
2. **Atur Cron Job (untuk pengecekan SLA & pembersihan file sementara):**
   - Buka **Cron Jobs** di cPanel → pilih jadwal *Once Per Minute* (`* * * * *`), isi perintah:
     ```bash
     /usr/local/bin/php /home/<username_cpanel>/giritontro-laporan/artisan schedule:run >> /dev/null 2>&1
     ```
3. **Tautkan dari WordPress (`giritontro-child`):**
   - Di WordPress Admin → **Tampilan > Sesuaikan > Giritontro: Tampilan Web**, arahkan kartu tautan cepat:
     - **Pelayanan / Pengajuan Surat** → `https://layanan.kec.giritontro.wonogirikab.go.id/ajukan-surat`
     - **Pengaduan / Laporan** → `https://layanan.kec.giritontro.wonogirikab.go.id/kirim-laporan`
     - **Lacak Tiket** → `https://layanan.kec.giritontro.wonogirikab.go.id/lacak`

---

## 6. Checklist Verifikasi Pasca-Deploy

- [ ] Buka `https://layanan.kec.giritontro.wonogirikab.go.id` — pastikan landing page biru–emas tampil, berita & PPID dari WordPress termuat, dan tidak ada error HTTPS/mixed content.
- [ ] Uji login Admin Kecamatan (`/login`), buka menu **Kelola Pengguna** untuk membuat akun Kepala Desa & Perangkat Desa untuk 7 wilayah.
- [ ] Uji pengajuan surat (`/ajukan-surat`), verifikasi di `/administration/letters`, unduh draf PDF di `/admin/letters/{id}/draft-pdf`, lalu uji unggah PDF draf ke **Srikandi Wonogiri**.

# Panduan Deploy Kreato Coffee

Aplikasi: Laravel 10 + Filament 3 (panel admin), kasir (POS), halaman order pelanggan, Midtrans, dan Gemini.

## 1. Kebutuhan server

- PHP 8.1 atau lebih baru (disarankan 8.2)
- Ekstensi PHP: `intl`, `zip`, `curl`, `mbstring`, `dom`, `xml`, `xmlreader`, `fileinfo`, `openssl`, `pdo_mysql`, `gd`, `bcmath`
  (`intl` wajib untuk Filament, `zip` wajib untuk export Excel)
- MySQL 5.7+/MariaDB 10.3+
- Composer 2
- HTTPS aktif (wajib untuk notifikasi Midtrans production)

## 2. Upload & instalasi

```bash
# di server, dalam folder proyek
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-kamu.com
LOG_LEVEL=error
SESSION_SECURE_COOKIE=true

DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

ADMIN_EMAIL=email-admin@domain-kamu.com
ADMIN_PASSWORD=password-yang-kuat

MIDTRANS_MERCHANT_ID=...
MIDTRANS_CLIENT_KEY=...
MIDTRANS_SERVER_KEY=...
MIDTRANS_IS_PRODUCTION=false   # ubah ke true saat sudah pakai key production

GEMINI_API_KEY=...
```

Lalu jalankan:

```bash
php artisan migrate --force
php artisan db:seed --force      # akun COA (jurnal), akun admin pertama, dan 39 menu awal + foto
php artisan storage:link         # agar foto menu & bukti biaya bisa tampil
php artisan optimize             # cache config, route, view
php artisan filament:optimize    # cache komponen & ikon Filament
```

Setiap kali `.env` diubah, jalankan ulang `php artisan optimize`
(setelah di-cache, perubahan `.env` tidak terbaca sampai cache diperbarui).

### Database di cPanel

Buat database & user lewat **cPanel → MySQL Databases**, isi ke `DB_*` di `.env`, lalu
jalankan `migrate` + `db:seed` seperti di atas. **Jangan impor database lokal**: isinya
masih data uji (pesanan "Uji ...", akun kasir uji, password lokal) yang akan masuk ke laporan.
Foto menu tidak tersimpan di database; `db:seed` menyalinnya dari `public/images/menu/item`.

Tanpa akses terminal (SSH)? Gunakan **cPanel → Terminal**, atau impor struktur saja
(phpMyAdmin → Export → *Structure only*) lalu buat akun admin dari terminal kemudian.

## 3. Document root

Arahkan document root domain ke folder **`public/`**.

Jika hosting (shared/cPanel) tidak mengizinkan mengubah document root,
file `.htaccess` di root proyek akan meneruskan semua request ke `public/`
dan memblokir akses ke `.env`, `vendor/`, `storage/`, dan file sensitif lain.

Pastikan folder `storage/` dan `bootstrap/cache/` bisa ditulis oleh web server:

```bash
chmod -R 775 storage bootstrap/cache
```

## 4. Midtrans

Di dashboard Midtrans > Settings > Configuration, isi:

| Kolom | Nilai |
| --- | --- |
| Payment Notification URL | `https://domain-kamu.com/midtrans/callback` |
| Finish Redirect URL | `https://domain-kamu.com/order/success` |

Callback ini yang menandai pesanan lunas dan membuat jurnal penjualan otomatis.
Status juga dicek ulang ke API Midtrans, jadi pesanan tidak bisa ditandai lunas dari browser.

## 5. Halaman aplikasi & peran

Semua staf masuk lewat satu pintu: **`/login`**. Isi **email** atau **ID staf**
(misalnya `ADM001` atau `KSR001`, huruf besar/kecil sama saja) beserta password.
Peran akun menentukan tujuan setelah login.

| URL | Untuk | Siapa |
| --- | --- | --- |
| `/login` | Pintu masuk semua staf | Admin & kasir |
| `/admin` | Panel pengelolaan: data, laporan, pengaturan toko, akun staf | Admin (pemilik / staf IT) |
| `/kasir` | Input pesanan, papan **Pesanan aktif**, pembayaran | Kasir & admin |
| `/order` | Pelanggan memesan dari meja, tanpa login | Pelanggan (lewat QR) |

- Kasir yang membuka `/admin` mendapat 403.
- Akun staf dibuat admin di **Pengaturan > Akun Staf**. ID login dibuat otomatis
  (`ADM###` untuk admin, `KSR###` untuk kasir) kalau dikosongkan.
- **Pengaturan > Pengaturan Toko** mengatur jumlah meja, metode bayar di kasir
  (tunai/QRIS/kartu), dan order dari meja (buka/tutup, bayar online dan/atau bayar di kasir).
- Menu yang habis cukup dimatikan lewat sakelar **Tersedia** di daftar Menu.
  Menu itu hilang dari kasir dan halaman pelanggan, dan server ikut menolaknya.

### QR order meja

Satu QR dipakai untuk semua meja. Pelanggan scan, memilih nomor mejanya sendiri,
lalu memesan. Pesanan langsung muncul di tab **Pesanan aktif** pada layar kasir.

Cetak QR **setelah** aplikasi online di domain asli, karena alamat di dalam QR mengikuti
`APP_URL`. Caranya: **Pengaturan > QR Order Meja > Cetak kartu meja** (atau Unduh SVG).

## 6. Setelah deploy

- Login di `/login` dengan akun admin dari `.env` (atau ID `ADM001`), lalu ganti password
  lewat menu profil.
- Buat akun kasir di **Akun Staf**, atur **Pengaturan Toko**, lalu cetak **QR Order Meja**.
- Cek menu **COA**: kode `1-001` Kas, `1-004` Persediaan, `4-001` Pendapatan,
  `5-001` Beban Gaji, `5-002` Beban Operasional harus ada agar jurnal otomatis berjalan.
- Coba satu transaksi QRIS/kartu di mode sandbox sebelum mengaktifkan production.
  Kalau Midtrans menolak (401), periksa server key: kunci sandbox diawali `SB-`.

## 7. Update aplikasi berikutnya

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=MenuSeeder --force   # menambah menu awal yang belum ada (menu lama tidak diubah)
php artisan optimize:clear && php artisan optimize && php artisan filament:optimize
```

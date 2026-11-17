# Digital Printing — E-Commerce dengan Rekomendasi TOPSIS

Aplikasi web pemesanan jasa **digital printing** (banner, brosur, stiker, dll.) berbasis **Laravel 10**, dilengkapi **Sistem Pendukung Keputusan (SPK) metode TOPSIS** untuk merekomendasikan produk cetak yang paling sesuai dengan kebutuhan pelanggan, serta pembayaran online melalui **Midtrans Snap**.

---

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Peran Pengguna](#peran-pengguna)
- [Metode TOPSIS](#metode-topsis)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi Midtrans](#konfigurasi-midtrans)
- [Akun Default](#akun-default)
- [Struktur Proyek](#struktur-proyek)
- [Daftar Route Utama](#daftar-route-utama)
- [Skema Database](#skema-database)
- [Troubleshooting](#troubleshooting)
- [Lisensi](#lisensi)

---

## Fitur

### Publik (tanpa login)
- Landing page, profil perusahaan, dan halaman kontak.
- Katalog produk, filter berdasarkan kategori & sub-kategori, serta detail produk dengan galeri foto.
- **Rekomendasi produk (TOPSIS)** — pengguna memilih kategori lalu memberi bobot pada tiap kriteria; sistem menghitung dan menampilkan peringkat produk.

### Pelanggan (role `user`)
- Registrasi & login (Laravel Breeze).
- Keranjang belanja: tambah, ubah jumlah, hapus item.
- Unggah **file desain** dan pilihan **jasa pemasangan** pada item pesanan.
- Checkout & pembayaran online melalui **Midtrans Snap** (sandbox/production).
- Riwayat dan detail pesanan beserta status pembayaran.

### Admin (role `admin`)
- Dashboard ringkasan penjualan dan notifikasi pesanan *pending*.
- CRUD **kategori** (mendukung kategori induk/sub-kategori & gambar).
- CRUD **produk** (foto utama + galeri, stok, spesifikasi kriteria TOPSIS, opsi pemasangan).
- CRUD **pengguna**.
- Manajemen pesanan, riwayat pesanan, dan **ekspor laporan pesanan**.
- Log perhitungan TOPSIS yang dilakukan pengguna.

### Owner (role `owner`)
- Dashboard owner untuk memantau kinerja penjualan.

---

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Autentikasi | Laravel Breeze, Sanctum |
| Frontend | Blade, Tailwind CSS 3, Alpine.js, Vite 5 |
| Database | MySQL / MariaDB |
| Pembayaran | Midtrans (`midtrans/midtrans-php`) |
| SPK | TOPSIS (`app/Services/TopsisService.php`) |

---

## Peran Pengguna

| Role | Akses |
|---|---|
| `user` | Belanja, keranjang, checkout, pembayaran, riwayat pesanan |
| `admin` | Semua menu `/admin/*`: produk, kategori, pengguna, pesanan, log TOPSIS |
| `owner` | Dashboard owner (`/owner/dashboard`) |

Hak akses dikendalikan oleh middleware `role:<nama_role>`.

---

## Metode TOPSIS

TOPSIS (*Technique for Order of Preference by Similarity to Ideal Solution*) memeringkat alternatif (produk) berdasarkan kedekatannya dengan solusi ideal positif dan jaraknya dari solusi ideal negatif.

### Kriteria

| Kriteria | Kolom spesifikasi | Jenis |
|---|---|---|
| Harga | `harga` | **Cost** (semakin kecil semakin baik) |
| Kualitas Warna | `kualitas_warna` | Benefit |
| Daya Tahan | `daya_tahan` | Benefit |
| Tekstur Bahan | `tekstur_bahan` | Benefit |
| Ukuran Cetak | `ukuran_cetak` | Benefit |

Nilai tiap produk disimpan di tabel `product_specifications`, sedangkan bobot kriteria diisi oleh pengguna di halaman `/rekomendasi`.

### Langkah perhitungan

1. **Matriks keputusan** `X = [x_ij]` dari spesifikasi produk pada kategori yang dipilih.
2. **Normalisasi**: `r_ij = x_ij / √(Σ x_ij²)`
3. **Normalisasi terbobot**: `y_ij = w_j · r_ij`
4. **Solusi ideal**
   - Benefit: `A⁺ = max(y_ij)`, `A⁻ = min(y_ij)`
   - Cost: `A⁺ = min(y_ij)`, `A⁻ = max(y_ij)`
5. **Jarak**: `D⁺_i = √Σ(y_ij − A⁺_j)²` dan `D⁻_i = √Σ(y_ij − A⁻_j)²`
6. **Nilai preferensi**: `V_i = D⁻_i / (D⁺_i + D⁻_i)` — semakin besar `V_i`, semakin direkomendasikan.

Implementasi: [`app/Services/TopsisService.php`](app/Services/TopsisService.php), controller publik [`TopsisController`](app/Http/Controllers/TopsisController.php), dan setiap perhitungan dicatat di tabel `topsis_logs`.

---

## Persyaratan Sistem

- PHP **8.1** atau lebih baru (ekstensi: `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `gd`)
- Composer 2
- Node.js 18+ dan npm
- MySQL 5.7+ / MariaDB 10.3+ (mis. via XAMPP / Laragon)

---

## Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/anugrahhhhh/Digital-Printing.git
cd Digital-Printing

# 2. Install dependensi
composer install
npm install

# 3. Siapkan file environment
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Edit `.env` dan sesuaikan koneksi database:

```env
APP_NAME="Digital Printing"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_printing
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `digital_printing`, lalu pilih **salah satu** cara mengisi data:

```bash
# Opsi A — migrasi + data contoh dari seeder
php artisan migrate --seed

# Opsi B — impor dump SQL yang sudah berisi data
#   impor file "digital-printing (1).sql" melalui phpMyAdmin,
#   lalu jalankan migrasi yang belum ada:
php artisan migrate
```

Selesaikan setup:

```bash
# 4. Tautkan folder storage (untuk gambar produk, kategori & file desain)
php artisan storage:link

# 5. Build aset frontend
npm run build               # atau `npm run dev` saat pengembangan

# 6. Jalankan server
php artisan serve
```

Buka **http://localhost:8000**.

---

## Konfigurasi Midtrans

1. Daftar di [dashboard.midtrans.com](https://dashboard.midtrans.com) dan gunakan mode **Sandbox** untuk pengujian.
2. Salin *Server Key* dan *Client Key* ke `.env`:

   ```env
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxx
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_IS_SANITIZED=true
   MIDTRANS_IS_3DS=true
   ```

3. Atur **Payment Notification URL** di dashboard Midtrans ke:

   ```
   https://<domain-anda>/midtrans/callback
   ```

   Untuk pengujian lokal, gunakan tunnel seperti [ngrok](https://ngrok.com) agar Midtrans dapat menjangkau server Anda.

> Jangan pernah meng-commit file `.env` — kunci Midtrans bersifat rahasia.

---

## Akun Default

Dibuat oleh `php artisan migrate --seed` (`database/seeders/UserSeeder.php`):

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `password` |
| Owner | `owner@gmail.com` | `password` |
| User | `user@gmail.com` | `password` |

> Ganti password akun-akun ini sebelum aplikasi dipakai di lingkungan produksi.

---

## Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── Admin/TopsisAdminController.php   # Log TOPSIS (admin)
│   ├── CartController.php                # Keranjang
│   ├── CheckoutController.php            # Checkout + Midtrans Snap token
│   ├── PaymentCallbackController.php     # Notifikasi pembayaran Midtrans
│   ├── OrderController.php               # Pesanan & ekspor
│   ├── ProductController.php             # Produk (publik & admin)
│   ├── CategoryController.php            # Kategori
│   ├── TopsisController.php              # Rekomendasi TOPSIS (publik)
│   ├── DashboardController.php           # Dashboard user/admin/owner
│   └── ...
├── Models/                               # Product, Category, Transaction, TopsisLog, ...
└── Services/TopsisService.php            # Algoritma TOPSIS
database/
├── migrations/                           # Skema tabel
└── seeders/                              # User, kategori, produk, kriteria, spesifikasi
resources/views/
├── admin/                                # Halaman admin
├── owner/                                # Halaman owner
├── pages/                                # Halaman publik & pelanggan
└── layouts/                              # app, admin, owner, guest
routes/web.php                            # Definisi route
digital-printing (1).sql                  # Dump database (opsional)
```

---

## Daftar Route Utama

| Method | URI | Keterangan | Akses |
|---|---|---|---|
| GET | `/` | Beranda | Publik |
| GET | `/produk` | Katalog produk | Publik |
| GET | `/products/{id}` | Detail produk | Publik |
| GET | `/produk/kategori/{id}` | Produk per kategori | Publik |
| GET | `/rekomendasi` | Form rekomendasi TOPSIS | Publik |
| POST | `/topsis/calculate` | Hitung TOPSIS | Publik |
| POST | `/midtrans/callback` | Notifikasi Midtrans | Midtrans |
| GET/POST | `/cart` | Keranjang | Login |
| GET/POST | `/checkout` | Checkout & pembayaran | Login |
| GET | `/orders` | Daftar pesanan | Login |
| GET | `/dashboard` | Dashboard pelanggan | `user` |
| GET | `/admin/dashboard` | Dashboard admin | `admin` |
| CRUD | `/admin/products`, `/admin/categories`, `/admin/users` | Manajemen data | `admin` |
| GET | `/admin/orders`, `/admin/orders/history`, `/admin/orders/export` | Pesanan | `admin` |
| GET | `/admin/topsis` | Log TOPSIS | `admin` |
| GET | `/owner/dashboard` | Dashboard owner | `owner` |

Lihat semua route dengan `php artisan route:list`.

---

## Skema Database

Tabel utama:

| Tabel | Isi |
|---|---|
| `users` | Akun dengan kolom `role` (`user` / `admin` / `owner`) |
| `categories` | Kategori produk (mendukung `parent_id` & gambar) |
| `products`, `product_photos` | Produk, stok, opsi pemasangan, dan galeri foto |
| `product_specifications` | Nilai kriteria TOPSIS per produk |
| `criterias`, `criteria_weights` | Kriteria (cost/benefit) dan bobotnya |
| `carts`, `cart_details` | Keranjang, termasuk file desain & pemasangan |
| `transactions`, `transaction_details` | Pesanan, `snap_token`, status pembayaran |
| `payments` | Data pembayaran |
| `topsis_result`, `topsis_logs` | Hasil & riwayat perhitungan TOPSIS |

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| Gambar produk tidak muncul | Jalankan `php artisan storage:link` |
| `Vite manifest not found` | Jalankan `npm run build` atau `npm run dev` |
| `No application encryption key` | Jalankan `php artisan key:generate` |
| Popup pembayaran tidak muncul | Periksa `MIDTRANS_CLIENT_KEY` & `MIDTRANS_SERVER_KEY` di `.env`, lalu `php artisan config:clear` |
| Status pesanan tidak berubah setelah bayar | Pastikan Notification URL Midtrans mengarah ke `/midtrans/callback` dan dapat diakses publik |
| Tabel sudah ada saat migrasi | Untuk database baru gunakan `php artisan migrate:fresh --seed` (**menghapus semua data**) |

---

## Lisensi

Proyek ini dibangun di atas framework Laravel yang berlisensi [MIT](https://opensource.org/licenses/MIT).

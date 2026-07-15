# MONOCHROME — Fashion Catalog Store

Website katalog fashion (baju, sepatu, tas, aksesoris) dengan desain premium
minimalis hitam-putih. PHP native (struktur MVC ringan) + MySQL, tanpa payment
gateway — order masuk lewat WhatsApp & email. Dibuat agar bisa langsung
di-upload ke shared hosting / cPanel (PHP 8+, MySQL/MariaDB).

---

## 1. Struktur Folder

```
/app
  /core        -> Cart.php (keranjang berbasis session)
  /models      -> Product, Category, Order, User, Banner, Setting
  /helpers     -> functions.php (CSRF, upload, slug, dll), mailer.php
/config
  database.php -> koneksi PDO
  config.php   -> konstanta situs, session hardening
/public        -> DOCUMENT ROOT idealnya diarahkan ke sini
  index.php    -> front controller (routing clean URL)
  /views       -> semua halaman customer-facing
  /actions     -> endpoint AJAX (tambah keranjang, checkout, dll)
  /assets      -> css/js/images
  .htaccess    -> rewrite clean URL
/admin         -> dashboard admin (terproteksi login)
/uploads       -> gambar produk/kategori/banner/logo (writable)
/database
  schema.sql   -> struktur database + data awal
.htaccess      -> (root) fallback jika document root tidak bisa diarahkan ke /public
```

---

## 2. Instalasi di cPanel

### Langkah 1 — Buat Database
1. Masuk cPanel → **MySQL Databases**, buat database baru (mis. `namauser_fashionstore`).
2. Buat user MySQL baru, beri password kuat, lalu **tambahkan user ke database** dengan privilege **All Privileges**.
3. Masuk **phpMyAdmin**, pilih database tersebut, buka tab **Import**, upload file `database/schema.sql`.

### Langkah 2 — Upload File
1. Compress seluruh folder project menjadi `.zip`.
2. Di cPanel **File Manager**, upload ke `public_html` (atau subfolder domain/addon domain Anda).
3. Extract file zip tersebut.

### Langkah 3 — Set Document Root (disarankan)
Jika hosting Anda mendukung pengaturan Document Root per domain (cPanel →
**Domains** → **Manage**), arahkan Document Root ke folder `/public` di dalam
project. Ini cara paling bersih dan sedikit lebih cepat.

**Jika tidak bisa mengubah Document Root** (banyak shared hosting murah tidak
mengizinkan ini untuk domain utama), biarkan saja file `.htaccess` di root
project — file ini otomatis meneruskan semua request ke folder `/public`
secara transparan. Anda tidak perlu melakukan apa-apa tambahan, tapi
**pastikan file `.htaccess` di root project ini benar-benar ter-upload**
(file yang diawali titik kadang tersembunyi — aktifkan "Show Hidden Files"
di File Manager).

### Langkah 4 — Konfigurasi Koneksi Database
Edit `config/database.php`, isi dengan kredensial dari Langkah 1:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'namauser_fashionstore');
define('DB_USER', 'namauser_dbuser');
define('DB_PASS', 'password_anda');
```

Edit `config/config.php`, ganti:
```php
define('BASE_URL', 'https://namadomainanda.com'); // tanpa trailing slash
define('APP_DEBUG', false); // WAJIB false saat production
```

### Langkah 5 — Set Permission Folder Upload
Pastikan folder berikut writable (biasanya `755` sudah cukup di shared hosting,
beberapa hosting butuh `775`):
```
/uploads
/uploads/products
/uploads/categories
/uploads/banners
/uploads/site
```

### Langkah 6 — Login Admin
Buka `https://namadomainanda.com/admin/login.php`

```
Username : admin
Password : admin123
```

**⚠️ WAJIB langsung ganti password default** setelah login pertama kali
(saat ini ganti password dilakukan langsung lewat phpMyAdmin: update kolom
`password` di tabel `users` dengan hash baru dari `password_hash()`, atau
minta tambahan fitur "ganti password" di halaman admin bila diperlukan).

### Langkah 7 — Isi Data Awal via Admin Panel
- **Pengaturan & SEO** → isi nama toko, WhatsApp, email, logo, favicon, meta SEO default.
- **Kategori** → sudah terisi 4 kategori dasar (Baju, Sepatu, Tas, Aksesoris), bisa ditambah/edit.
- **Banner** → upload minimal 1 banner tipe "hero" agar homepage tidak menampilkan gambar default.
- **Produk** → mulai tambah produk lengkap dengan gambar, ukuran, warna, harga, diskon.

### Langkah 8 (Opsional tapi disarankan) — Email via PHPMailer
Secara default, email konfirmasi order memakai fungsi `mail()` bawaan PHP
(biasanya jalan langsung di cPanel, tapi deliverability-nya standar). Untuk
pengiriman lewat SMTP yang lebih andal:
1. Buka **cPanel → Terminal** (jika tersedia), jalankan:
   ```
   composer require phpmailer/phpmailer
   ```
   Atau install PHPMailer di komputer lokal lalu upload folder `/vendor` hasilnya ke root project.
2. Edit `app/helpers/mailer.php`, isi `SMTP_HOST`, `SMTP_USER`, `SMTP_PASS`, `SMTP_PORT`
   sesuai email hosting Anda (cPanel → Email Accounts).

Jika langkah ini dilewati, sistem tetap berjalan normal menggunakan `mail()` fallback.

---

## 3. Alur Order (Tanpa Payment Gateway)

1. Customer menambah produk ke keranjang (`/keranjang`).
2. Checkout (`/checkout`) → isi nama, WhatsApp, email, alamat, catatan.
3. Sistem membuat record `orders` + `order_details`, mengirim email konfirmasi
   ke customer, lalu menampilkan halaman **konfirmasi** dengan tombol
   **"Pesan melalui WhatsApp"** — tombol ini membuka `wa.me` dengan pesan
   otomatis berisi detail produk, ukuran, warna, total, dan data customer.
4. Admin memantau & mengubah status order (Baru → Diproses → Dikirim → Selesai/Cancel)
   lewat **Admin → Pesanan**.

---

## 4. SEO

- Clean URL tanpa `.php` (mis. `/produk/hoodie-black`, `/kategori/sepatu`) via `.htaccess`.
- Meta title/description dinamis per halaman & per produk (bisa di-override lewat field SEO produk).
- Open Graph + Twitter Card otomatis.
- Schema.org `Product` JSON-LD di setiap halaman detail produk.
- Sitemap otomatis: `https://namadomainanda.com/sitemap.xml`
- `robots.txt` statis di `/public/robots.txt` — sesuaikan URL sitemap di dalamnya.

---

## 5. Keamanan yang Sudah Diterapkan

| Area | Implementasi |
|---|---|
| Database | PDO prepared statements di seluruh query (anti SQL Injection) |
| Password | `password_hash()` / `password_verify()` (bcrypt) |
| Session | `httponly`, `samesite=Lax`, regenerate ID saat login, timeout idle 30 menit |
| Form | CSRF token di semua form POST (`csrf_field()` / `csrf_verify()`) |
| Output | Semua output di-escape lewat `e()` (htmlspecialchars) |
| Upload | Validasi ekstensi + MIME type asli (`finfo`) + `getimagesize()`, file di-rename acak, folder `/uploads` memblokir eksekusi PHP |
| Login admin | Rate limit 5x percobaan gagal → lockout 15 menit |
| Server | `.htaccess` memblokir akses langsung ke `/app`, `/config`, `/database`; disable directory listing |

**Catatan:** ganti nilai default di `config/database.php` dan hapus/ubah akun
admin default sebelum go-live. Set `APP_DEBUG` ke `false` di production.

---

## 6. Kustomisasi Desain

Warna, tipografi, dan spacing diatur lewat CSS variables di
`public/assets/css/style.css` (bagian `:root`). Font yang dipakai: **Fraunces**
(judul/serif) + **Inter** (body) + **JetBrains Mono** (label kecil ala
hang-tag produk) — dimuat dari Google Fonts CDN.

---

## 7. Keterbatasan / Hal yang Bisa Dikembangkan Lebih Lanjut

Agar realistis: ini adalah fondasi yang solid dan berfungsi penuh, bukan
produk jadi tak terbatas. Beberapa hal yang sengaja disederhanakan dan bisa
dikembangkan sesuai kebutuhan:
- Belum ada halaman "ganti password admin" di UI (saat ini via phpMyAdmin).
- Belum ada multi-admin/role granular (kolom `role` sudah tersedia di DB untuk dikembangkan).
- Kompresi gambar otomatis saat upload belum diimplementasikan (disarankan resize sebelum upload, atau tambahkan library seperti `Intervention/Image`).
Dokumentasi diperbarui pada 14 Juli 2026.
- Filter warna/brand di catalog sudah didukung di model & database, tampilan filter di sidebar baru mencakup kategori, harga, dan ukuran secara default — tambahkan blok filter warna/brand dengan pola yang sama bila diperlukan.
Test kontribusi 

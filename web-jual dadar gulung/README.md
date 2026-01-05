# Website Jual Beli Dadar Gulung Nan-Nay

Website e-commerce untuk penjualan dadar gulung dengan sistem admin dan user yang lengkap.

## Fitur

### User (Customer)
- ✅ Registrasi dan Login
- ✅ Melihat produk
- ✅ Menambahkan produk ke keranjang
- ✅ Checkout dan membuat pesanan
- ✅ Melihat riwayat pesanan
- ✅ Dashboard dengan statistik pesanan

### Admin
- ✅ Login admin
- ✅ Dashboard dengan statistik lengkap
- ✅ Kelola produk (Tambah, Edit, Hapus)
- ✅ Kelola pesanan (Update status)
- ✅ Kelola user

## Teknologi

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP (Native)
- **Database**: MySQL
- **Server**: Apache (XAMPP/WAMP/LAMP)

## Instalasi

### 1. Persyaratan
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache Web Server
- XAMPP/WAMP/LAMP (disarankan)

### 2. Langkah Instalasi

1. **Clone atau download project ini**
   ```bash
   git clone [repository-url]
   cd "web-jual dadar gulung"
   ```

2. **Import Database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru atau gunakan yang sudah ada
   - Import file `database/nan_nay_db.sql`
   - Atau jalankan query SQL yang ada di file tersebut

3. **Konfigurasi Database**
   - Buka file `config/config.php`
   - Sesuaikan konfigurasi database:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'nan_nay_db');
     ```

4. **Upload File**
   - Copy semua file ke folder `htdocs` (XAMPP) atau `www` (WAMP)
   - Atau letakkan di folder web server Anda

5. **Set Permission (Linux/Mac)**
   ```bash
   chmod 755 user/img/
   ```

6. **Akses Website**
   - Buka browser
   - Akses: `http://localhost/[nama-folder]/index.php`

## Default Login

### Admin
- **Username**: `admin`
- **Password**: `password`

### User
- Buat akun baru melalui halaman registrasi di login user

## Struktur Folder

```
web-jual dadar gulung/
├── admin/              # Halaman admin
│   ├── dashboard_admin.php
│   ├── kelola_produk.php
│   ├── kelola_pesanan.php
│   └── login_admin.php
├── auth/               # Autentikasi
│   ├── login.php
│   ├── logout.php
│   └── register.php
├── config/             # Konfigurasi
│   └── config.php
├── database/           # Database SQL
│   └── nan_nay_db.sql
├── user/              # Halaman user
│   ├── dashboard_user.php
│   ├── produk.php
│   ├── cart.php
│   ├── pesanan_saya.php
│   ├── login_user.php
│   └── img/           # Gambar produk
├── index.php          # Halaman landing
└── README.md
```

## Fitur Keamanan

- ✅ Password hashing menggunakan `password_hash()`
- ✅ SQL injection protection dengan `mysqli_real_escape_string()`
- ✅ XSS protection dengan `htmlspecialchars()`
- ✅ Session management
- ✅ Role-based access control

## Penggunaan

### Untuk User:
1. Buka halaman utama (`index.php`)
2. Klik "Login" atau "Lihat Produk"
3. Registrasi akun baru jika belum punya
4. Login dan mulai belanja
5. Tambahkan produk ke keranjang
6. Checkout dan isi data pengiriman
7. Lihat pesanan di "Pesanan Saya"

### Untuk Admin:
1. Login di `/admin/login_admin.php`
2. Akses dashboard untuk melihat statistik
3. Kelola produk di "Kelola Produk"
4. Update status pesanan di "Kelola Pesanan"

## Troubleshooting

### Database Connection Error
- Pastikan MySQL service berjalan
- Cek konfigurasi di `config/config.php`
- Pastikan database sudah diimport

### Image Upload Error
- Pastikan folder `user/img/` memiliki permission write
- Cek ukuran file upload di `php.ini`

### Session Error
- Pastikan `session_start()` dipanggil sebelum output
- Cek `php.ini` untuk session configuration

## Pengembangan

### Menambah Fitur Baru
1. Buat file PHP baru di folder yang sesuai
2. Include `config/config.php` untuk koneksi database
3. Gunakan fungsi helper yang sudah ada
4. Ikuti struktur yang sudah ada

### Customisasi Tampilan
- Edit file CSS inline di setiap halaman
- Atau buat file CSS terpisah dan link di `<head>`
- Gunakan Bootstrap 5 untuk komponen UI

## Lisensi

Project ini dibuat untuk keperluan pembelajaran dan komersial.

## Kontak

Untuk pertanyaan atau dukungan, silakan hubungi developer.

---

**Selamat menggunakan! 🍰**


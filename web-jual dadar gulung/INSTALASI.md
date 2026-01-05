# Panduan Instalasi Cepat - Website Nan-Nay

## Langkah Instalasi

### 1. Setup Database
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Klik "New" untuk membuat database baru
3. Nama database: `nan_nay_db`
4. Klik "Import"
5. Pilih file `database/nan_nay_db.sql`
6. Klik "Go" untuk import

### 2. Konfigurasi Database
Buka file `config/config.php` dan sesuaikan jika perlu:
```php
define('DB_HOST', 'localhost');  // Biasanya localhost
define('DB_USER', 'root');       // Username MySQL Anda
define('DB_PASS', '');           // Password MySQL Anda (kosong jika default)
define('DB_NAME', 'nan_nay_db'); // Nama database
```

### 3. Upload File
- Copy semua file ke folder `htdocs` (XAMPP) atau `www` (WAMP)
- Contoh: `C:\xampp\htdocs\nan-nay\`

### 4. Set Permission (Linux/Mac)
```bash
chmod 755 user/img/
chmod 644 config/config.php
```

### 5. Akses Website
Buka browser dan akses:
- **Homepage**: http://localhost/nan-nay/index.php
- **Login User**: http://localhost/nan-nay/user/login_user.php
- **Login Admin**: http://localhost/nan-nay/admin/login_admin.php

## Default Login

### Admin
- Username: `admin`
- Password: `password`

### User
Buat akun baru melalui halaman registrasi

## Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL service berjalan
- Cek username dan password di `config/config.php`
- Pastikan database sudah dibuat dan diimport

### Error: "Cannot upload image"
- Pastikan folder `user/img/` ada dan bisa ditulis
- Cek permission folder (chmod 755)

### Error: "Session not working"
- Pastikan `session_start()` dipanggil sebelum output
- Cek `php.ini` untuk session configuration

## Struktur File Penting

```
config/config.php          - Konfigurasi database
database/nan_nay_db.sql    - File SQL database
index.php                  - Halaman utama
user/                      - Halaman user
admin/                     - Halaman admin
auth/                      - Autentikasi
```

## Catatan Penting

1. **Password Default Admin**: `password` (disarankan diubah setelah instalasi)
2. **Upload Gambar**: Pastikan folder `user/img/` memiliki permission write
3. **Database**: Backup database secara berkala
4. **Security**: Ubah password admin setelah instalasi pertama

## Support

Jika ada masalah, periksa:
1. Error log PHP
2. Error log MySQL
3. Console browser (F12)

---

**Selamat menggunakan! 🍰**


<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $no_telp = sanitize($_POST['no_telp'] ?? '');
    $alamat = sanitize($_POST['alamat'] ?? '');
    
    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Format email tidak valid!';
        redirect('../user/login_user.php');
    }
    
    // Generate username dari email
    $username = explode('@', $email)[0] . '_' . rand(100, 999);
    
    // Password default (tidak digunakan untuk login, tapi tetap diisi)
    $password = password_hash('default123', PASSWORD_DEFAULT);
    
    // Cek email sudah ada
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = 'Email sudah terdaftar! Silakan login dengan email tersebut.';
        redirect('../user/login_user.php');
    }
    
    // Insert user baru
    $query = "INSERT INTO users (username, password, nama_lengkap, email, no_telp, alamat, role) 
              VALUES ('$username', '$password', '$nama_lengkap', '$email', '$no_telp', '$alamat', 'user')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
        redirect('../user/login_user.html');
    } else {
        $_SESSION['error'] = 'Registrasi gagal!';
        redirect('../user/login_user.html');
    }
}
?>


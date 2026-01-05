<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = sanitize($_POST['role'] ?? 'user');
    
    if ($role === 'admin') {
        // Admin tetap pakai username dan password
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Username dan password harus diisi!';
            redirect('../admin/login_admin.php');
        }
        
        $query = "SELECT * FROM users WHERE username = '$username' AND role = 'admin'";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                redirect('../admin/dashboard_admin.php');
        } else {
            $_SESSION['error'] = 'Password salah! Silakan coba lagi.';
        }
    } else {
        $_SESSION['error'] = 'Username tidak ditemukan! Pastikan Anda menggunakan akun admin.';
    }
    redirect('../admin/login_admin.php');
        
    } else {
        // User login dengan email saja (tanpa password)
        $email = sanitize($_POST['email'] ?? '');
        
        if (empty($email)) {
            $_SESSION['error'] = 'Email harus diisi!';
            redirect('../user/login_user.php');
        }
        
        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Format email tidak valid!';
            redirect('../user/login_user.php');
        }
        
        $query = "SELECT * FROM users WHERE email = '$email' AND role = 'user'";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Auto login tanpa password
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            $_SESSION['success'] = 'Login berhasil! Selamat datang, ' . $user['nama_lengkap'];
            redirect('../user/dashboard_user.php');
        } else {
            $_SESSION['error'] = 'Email tidak terdaftar! Silakan daftar terlebih dahulu.';
            redirect('../user/login_user.php');
        }
    }
}
?>


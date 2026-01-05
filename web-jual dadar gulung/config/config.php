<?php
// Disable error display untuk production (penting untuk hosting)
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Konfigurasi Database - Sesuaikan dengan hosting Anda
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nan_nay_db');

// Koneksi Database
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // Jangan tampilkan error langsung untuk keamanan
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    // Log error untuk debugging (jika diperlukan)
    error_log("Database connection failed: " . mysqli_connect_error());
    // Tampilkan pesan user-friendly
    if (strpos($_SERVER['PHP_SELF'], 'admin') !== false) {
        die("Error: Koneksi database gagal. Silakan cek config/config.php");
    } else {
        die("Error: Koneksi database gagal. Silakan hubungi administrator.");
    }
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk cek role admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}
?>


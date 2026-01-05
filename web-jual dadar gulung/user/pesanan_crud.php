<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    redirect('login_user.html');
}

// Buat Pesanan Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buat_pesanan') {
    $user_id = $_SESSION['user_id'];
    $kode_pesanan = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
    $alamat_pengiriman = sanitize($_POST['alamat_pengiriman']);
    $no_telp_pengiriman = sanitize($_POST['no_telp_pengiriman']);
    $catatan = sanitize($_POST['catatan'] ?? '');
    
    // Hitung total dari cart
    $total_harga = 0;
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_harga += $item['harga'] * $item['jumlah'];
        }
    }
    
    // Insert pesanan
    $query = "INSERT INTO pesanan (user_id, kode_pesanan, total_harga, alamat_pengiriman, no_telp_pengiriman, catatan, status) 
              VALUES ($user_id, '$kode_pesanan', $total_harga, '$alamat_pengiriman', '$no_telp_pengiriman', '$catatan', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        $pesanan_id = mysqli_insert_id($conn);
        
        // Insert detail pesanan
        foreach ($_SESSION['cart'] as $item) {
            $produk_id = $item['produk_id'];
            $jumlah = $item['jumlah'];
            $harga_satuan = $item['harga'];
            $subtotal = $harga_satuan * $jumlah;
            
            $detail_query = "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_satuan, subtotal) 
                           VALUES ($pesanan_id, $produk_id, $jumlah, $harga_satuan, $subtotal)";
            mysqli_query($conn, $detail_query);
            
            // Update stok produk
            $update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id = $produk_id";
            mysqli_query($conn, $update_stok);
        }
        
        // Clear cart
        unset($_SESSION['cart']);
        $_SESSION['success'] = 'Pesanan berhasil dibuat! Kode: ' . $kode_pesanan;
        redirect('pesanan_saya.php');
    } else {
        $_SESSION['error'] = 'Gagal membuat pesanan!';
        redirect('produk.php');
    }
}

// Update Status Pesanan (Admin)
if (isset($_GET['update_status']) && isAdmin()) {
    $pesanan_id = sanitize($_GET['update_status']);
    $status = sanitize($_GET['status']);
    
    $query = "UPDATE pesanan SET status = '$status' WHERE id = $pesanan_id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Status pesanan berhasil diupdate!';
    }
    redirect('../admin/kelola_pesanan.php');
}
?>


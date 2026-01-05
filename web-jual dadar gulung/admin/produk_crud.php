<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../user/login_user.php');
}

// Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'tambah') {
    $nama_produk = sanitize($_POST['nama_produk']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = sanitize($_POST['harga']);
    $stok = sanitize($_POST['stok']);
    $kategori_id = sanitize($_POST['kategori_id']);
    
    // Handle upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $upload_dir = '../user/img/';
        
        // Validasi ukuran file (max 2MB)
        if ($_FILES['gambar']['size'] > 2097152) {
            $_SESSION['error'] = 'Ukuran gambar terlalu besar! Maksimal 2MB.';
            redirect('kelola_produk.php');
        }
        
        // Validasi tipe file
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['gambar']['type'], $allowed_types)) {
            $_SESSION['error'] = 'Format gambar tidak didukung! Gunakan JPG, PNG, atau GIF.';
            redirect('kelola_produk.php');
        }
        
        // Pastikan folder ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Sanitize filename
        $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES['gambar']['name']));
        $target = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            // Simpan path relatif dari root: user/img/filename.jpg
            $gambar = 'user/img/' . $file_name;
        } else {
            $error_msg = '';
            $last_error = error_get_last();
            if ($last_error !== null && isset($last_error['message'])) {
                $error_msg = ' Error: ' . $last_error['message'];
            }
            $_SESSION['error'] = 'Gagal mengupload gambar! Pastikan folder user/img/ dapat ditulis.' . $error_msg;
            redirect('kelola_produk.php');
        }
    } else {
        $_SESSION['error'] = 'Gambar produk wajib diupload!';
        redirect('kelola_produk.php');
    }
    
    // Validasi input
    if (empty($nama_produk) || empty($harga) || empty($stok)) {
        $_SESSION['error'] = 'Nama produk, harga, dan stok harus diisi!';
        redirect('kelola_produk.php');
    }
    
    if ($harga < 0 || $stok < 0) {
        $_SESSION['error'] = 'Harga dan stok tidak boleh negatif!';
        redirect('kelola_produk.php');
    }
    
    $query = "INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar, kategori_id) 
              VALUES ('$nama_produk', '$deskripsi', '$harga', '$stok', '$gambar', '$kategori_id')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Produk berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan produk! Error: ' . mysqli_error($conn);
    }
    redirect('kelola_produk.php');
}

// Edit Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = sanitize($_POST['id']);
    $nama_produk = sanitize($_POST['nama_produk']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = sanitize($_POST['harga']);
    $stok = sanitize($_POST['stok']);
    $kategori_id = sanitize($_POST['kategori_id']);
    
    // Handle upload gambar baru (opsional)
    $gambar_update = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $upload_dir = '../user/img/';
        
        // Validasi ukuran file (max 2MB)
        if ($_FILES['gambar']['size'] > 2097152) {
            $_SESSION['error'] = 'Ukuran gambar terlalu besar! Maksimal 2MB.';
            redirect('kelola_produk.php');
        }
        
        // Validasi tipe file
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['gambar']['type'], $allowed_types)) {
            $_SESSION['error'] = 'Format gambar tidak didukung! Gunakan JPG, PNG, atau GIF.';
            redirect('kelola_produk.php');
        }
        
        // Pastikan folder ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Sanitize filename
        $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES['gambar']['name']));
        $target = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            // Simpan path relatif dari root: user/img/filename.jpg
            $gambar_update = ", gambar = 'user/img/$file_name'";
        } else {
            $error_msg = '';
            $last_error = error_get_last();
            if ($last_error !== null && isset($last_error['message'])) {
                $error_msg = ' Error: ' . $last_error['message'];
            }
            $_SESSION['error'] = 'Gagal mengupload gambar! Pastikan folder user/img/ dapat ditulis.' . $error_msg;
            redirect('kelola_produk.php');
        }
    }
    
    // Validasi input
    if (empty($nama_produk) || empty($harga) || empty($stok)) {
        $_SESSION['error'] = 'Nama produk, harga, dan stok harus diisi!';
        redirect('kelola_produk.php');
    }
    
    if ($harga < 0 || $stok < 0) {
        $_SESSION['error'] = 'Harga dan stok tidak boleh negatif!';
        redirect('kelola_produk.php');
    }
    
    $query = "UPDATE produk SET 
              nama_produk = '$nama_produk', 
              deskripsi = '$deskripsi', 
              harga = '$harga', 
              stok = '$stok', 
              kategori_id = '$kategori_id'
              $gambar_update
              WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Produk berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate produk! Error: ' . mysqli_error($conn);
    }
    redirect('kelola_produk.php');
}

// Hapus Produk
if (isset($_GET['hapus'])) {
    $id = sanitize($_GET['hapus']);
    $query = "DELETE FROM produk WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Produk berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus produk!';
    }
    redirect('kelola_produk.php');
}
?>


<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    redirect('login_user.php');
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $user_id";
$user = mysqli_fetch_assoc(mysqli_query($conn, $query));

// Update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $no_telp = sanitize($_POST['no_telp']);
    $alamat = sanitize($_POST['alamat']);
    
    $update_query = "UPDATE users SET 
                     nama_lengkap = '$nama_lengkap',
                     email = '$email',
                     no_telp = '$no_telp',
                     alamat = '$alamat'
                     WHERE id = $user_id";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['success'] = 'Profil berhasil diupdate!';
        redirect('profil.php');
    } else {
        $_SESSION['error'] = 'Gagal mengupdate profil!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil | Nan-Nay</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { 
      background: #f4f6f9; 
      font-family: 'Poppins', sans-serif;
    }

    .sidebar {
      width: 250px;
      background: linear-gradient(180deg, #00b894 0%, #009f87 100%);
      height: 100vh;
      position: fixed;
      padding: 20px 0;
      color: white;
      box-shadow: 3px 0 15px rgba(0,0,0,0.15);
    }

    .sidebar h3 {
      text-align: center;
      font-weight: bold;
      margin-bottom: 30px;
      padding: 0 20px;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 14px 25px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 16px;
      transition: 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.15);
      padding-left: 30px;
    }

    .sidebar a i {
      font-size: 20px;
      width: 25px;
    }

    .content {
      margin-left: 260px;
      padding: 30px;
    }

    .profile-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay</h3>
  <a href="dashboard_user.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="produk.php"><i class="bi bi-bag-heart"></i> Produk</a>
  <a href="pesanan_saya.php"><i class="bi bi-cart-check"></i> Pesanan Saya</a>
  <a href="cart.php"><i class="bi bi-cart"></i> Keranjang</a>
  <a href="profil.php" class="active"><i class="bi bi-person-circle"></i> Profil</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <h2 class="fw-bold mb-4">Profil Saya</h2>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="profile-card">
    <form method="POST">
      <input type="hidden" name="update_profil" value="1">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
          <small class="text-muted">Username tidak dapat diubah</small>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" class="form-control" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">No. Telepon</label>
          <input type="text" class="form-control" name="no_telp" value="<?php echo htmlspecialchars($user['no_telp']); ?>">
        </div>
        <div class="col-12 mb-3">
          <label class="form-label">Alamat</label>
          <textarea class="form-control" name="alamat" rows="3"><?php echo htmlspecialchars($user['alamat']); ?></textarea>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Simpan Perubahan
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


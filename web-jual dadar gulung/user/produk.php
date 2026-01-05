<?php
require_once '../config/config.php';

// Get products
$query = "SELECT p.*, k.nama_kategori FROM produk p 
          LEFT JOIN kategori k ON p.kategori_id = k.id 
          WHERE p.status = 'aktif' 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk Nan-Nay | Dadar Gulung Premium</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
      top: 0;
      left: 0;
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
      padding: 20px;
    }

    .header-banner {
      background: linear-gradient(135deg, #00cba9, #009f87);
      padding: 70px 20px;
      color: white;
      text-align: center;
      margin-bottom: 40px;
      border-radius: 20px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.12);
    }

    .product-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      background: white;
      transition: 0.35s;
      box-shadow: 0px 5px 18px rgba(0,0,0,0.08);
      height: 100%;
    }

    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0px 12px 32px rgba(0,0,0,0.15);
    }

    .product-card img {
      height: 230px;
      object-fit: cover;
      width: 100%;
    }

    .price-tag {
      font-size: 22px;
      font-weight: 700;
      color: #00b894;
    }

    .btn-custom {
      background: #00cba9;
      border: none;
      transition: 0.3s;
      color: white;
      border-radius: 10px;
      padding: 8px 20px;
    }
    .btn-custom:hover {
      background: #009f87;
      color: white;
      transform: translateY(-2px);
    }

    @media(max-width: 900px){
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }
      .content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

<?php if (isLoggedIn()): ?>
<!-- SIDEBAR DASHBOARD USER -->
<div class="sidebar">
  <h3>🍰 Nan-Nay</h3>
  <a href="dashboard_user.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="produk.php" class="active"><i class="bi bi-bag-heart"></i> Produk</a>
  <a href="pesanan_saya.php"><i class="bi bi-cart-check"></i> Pesanan Saya</a>
  <a href="cart.php"><i class="bi bi-cart"></i> Keranjang 
    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
      <span class="badge bg-danger"><?php echo count($_SESSION['cart']); ?></span>
    <?php endif; ?>
  </a>
  <a href="profil.php"><i class="bi bi-person-circle"></i> Profil</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<?php else: ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="../index.php">🍰 Nan-Nay</a>
    <div class="ms-auto">
      <a href="login_user.php" class="btn btn-outline-success me-2">Login</a>
      <a href="../index.php" class="btn btn-success">Beranda</a>
    </div>
  </div>
</nav>
<?php endif; ?>

<!-- PAGE CONTENT -->
<div class="content">

<!-- HEADER -->
<section class="header-banner">
  <h1 class="fw-bold display-5">Produk Dadar Gulung Nan-Nay</h1>
  <p class="mt-2">Dadar gulung premium dengan resep asli, rasa mewah, dan kualitas terbaik.</p>
</section>

<?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- PRODUCT LIST -->
<div class="container pb-5">
  <div class="row">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($produk = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-4 mb-4">
          <div class="product-card">
            <?php 
            $gambar_path = $produk['gambar'];
            // Handle path lama (img/) dan path baru (user/img/)
            if (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') !== false) {
              $gambar_path = 'user/' . $gambar_path;
            } elseif (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') === false) {
              $gambar_path = 'user/img/' . $gambar_path;
            }
            $full_path = '../' . $gambar_path;
            ?>
            <?php if (!empty($produk['gambar']) && file_exists('../' . $gambar_path)): ?>
              <img src="<?php echo htmlspecialchars($full_path); ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" onerror="this.src='img/dadar_gulung_original.jpg'; this.onerror=null;">
            <?php else: ?>
              <img src="img/dadar_gulung_original.jpg" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
            <?php endif; ?>
            <div class="p-3">
              <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($produk['nama_kategori']); ?></span>
              <h5 class="fw-bold"><?php echo htmlspecialchars($produk['nama_produk']); ?></h5>
              <p class="text-muted small"><?php echo htmlspecialchars(substr($produk['deskripsi'], 0, 80)); ?>...</p>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="price-tag">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></span>
                <?php if (isLoggedIn()): ?>
                  <a href="cart.php?tambah=<?php echo $produk['id']; ?>" class="btn btn-custom btn-sm">
                    <i class="bi bi-cart-plus"></i> Tambah
                  </a>
                <?php else: ?>
                  <a href="login_user.php" class="btn btn-custom btn-sm">Login untuk Beli</a>
                <?php endif; ?>
              </div>
              <div class="mt-2">
                <?php if ($produk['stok'] == 0): ?>
                  <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Stok Habis</span>
                <?php elseif ($produk['stok'] < 10): ?>
                  <span class="badge bg-warning"><i class="bi bi-exclamation-triangle"></i> Stok Terbatas</span>
                <?php else: ?>
                  <span class="badge bg-success"><i class="bi bi-check-circle"></i> Tersedia</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12 text-center py-5">
        <h4 class="text-muted">Belum ada produk tersedia</h4>
      </div>
    <?php endif; ?>
  </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


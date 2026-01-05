<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    redirect('login_user.php');
}

$pesanan_id = sanitize($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Get pesanan detail
$query = "SELECT p.*, u.nama_lengkap, u.email 
          FROM pesanan p 
          LEFT JOIN users u ON p.user_id = u.id 
          WHERE p.id = $pesanan_id AND p.user_id = $user_id";
$pesanan = mysqli_fetch_assoc(mysqli_query($conn, $query));

if (!$pesanan) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan!';
    redirect('pesanan_saya.php');
}

// Get detail items
$query_items = "SELECT d.*, pr.nama_produk, pr.gambar 
                FROM detail_pesanan d 
                LEFT JOIN produk pr ON d.produk_id = pr.id 
                WHERE d.pesanan_id = $pesanan_id";
$result_items = mysqli_query($conn, $query_items);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesanan | Nan-Nay</title>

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

    .detail-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .item-row {
      border-bottom: 1px solid #eee;
      padding: 15px 0;
    }

    .item-row:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay</h3>
  <a href="dashboard_user.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="produk.php"><i class="bi bi-bag-heart"></i> Produk</a>
  <a href="pesanan_saya.php" class="active"><i class="bi bi-cart-check"></i> Pesanan Saya</a>
  <a href="cart.php"><i class="bi bi-cart"></i> Keranjang</a>
  <a href="profil.php"><i class="bi bi-person-circle"></i> Profil</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Detail Pesanan</h2>
    <a href="pesanan_saya.php" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Info Pesanan -->
  <div class="detail-card">
    <div class="row mb-3">
      <div class="col-md-6">
        <h5 class="fw-bold mb-3">Informasi Pesanan</h5>
        <p class="mb-2"><strong>Kode Pesanan:</strong> <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></p>
        <p class="mb-2"><strong>Tanggal:</strong> <?php echo date('d F Y H:i', strtotime($pesanan['created_at'])); ?></p>
        <p class="mb-2">
          <strong>Status:</strong> 
          <?php
          $status_class = [
            'pending' => 'bg-warning',
            'diproses' => 'bg-info',
            'dikirim' => 'bg-primary',
            'selesai' => 'bg-success',
            'dibatalkan' => 'bg-danger'
          ];
          $status_text = [
            'pending' => 'Menunggu',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan'
          ];
          ?>
          <span class="badge <?php echo $status_class[$pesanan['status']]; ?> fs-6">
            <?php echo $status_text[$pesanan['status']]; ?>
          </span>
        </p>
      </div>
      <div class="col-md-6">
        <h5 class="fw-bold mb-3">Alamat Pengiriman</h5>
        <p class="mb-2"><?php echo nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])); ?></p>
        <p class="mb-2"><strong>Telepon:</strong> <?php echo htmlspecialchars($pesanan['no_telp_pengiriman']); ?></p>
        <?php if ($pesanan['catatan']): ?>
          <p class="mb-0"><strong>Catatan:</strong> <?php echo htmlspecialchars($pesanan['catatan']); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Detail Items -->
  <div class="detail-card">
    <h5 class="fw-bold mb-3">Detail Produk</h5>
    <?php if (mysqli_num_rows($result_items) > 0): ?>
      <?php while ($item = mysqli_fetch_assoc($result_items)): ?>
        <div class="item-row">
          <div class="row align-items-center">
            <div class="col-md-2">
              <?php 
              $gambar_path = $item['gambar'];
              // Handle path lama (img/) dan path baru (user/img/)
              if (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') !== false) {
                $gambar_path = 'user/' . $gambar_path;
              } elseif (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') === false) {
                $gambar_path = 'user/img/' . $gambar_path;
              }
              ?>
              <img src="../<?php echo htmlspecialchars($gambar_path); ?>" alt="" class="img-fluid rounded" style="max-height: 80px;" onerror="this.src='../user/img/dadar_gulung_original.jpg'; this.onerror=null;">
            </div>
            <div class="col-md-5">
              <h6 class="mb-1"><?php echo htmlspecialchars($item['nama_produk']); ?></h6>
              <small class="text-muted">Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?> x <?php echo $item['jumlah']; ?></small>
            </div>
            <div class="col-md-5 text-end">
              <h6 class="mb-0">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></h6>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
      <hr>
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Total Pembayaran</h5>
        <h4 class="text-success mb-0">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></h4>
      </div>
    <?php else: ?>
      <p class="text-muted text-center">Tidak ada item</p>
    <?php endif; ?>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


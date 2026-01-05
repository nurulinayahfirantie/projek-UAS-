<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    redirect('login_user.php');
}

$user_id = $_SESSION['user_id'];
$query = "SELECT p.*, COUNT(d.id) as jumlah_item 
          FROM pesanan p 
          LEFT JOIN detail_pesanan d ON p.id = d.pesanan_id 
          WHERE p.user_id = $user_id 
          GROUP BY p.id 
          ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya | Nan-Nay</title>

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

    .order-card {
      background: white;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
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
  <h2 class="fw-bold mb-4">Pesanan Saya</h2>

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

  <?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($pesanan = mysqli_fetch_assoc($result)): ?>
      <div class="order-card">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="mb-1"><?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></h5>
            <small class="text-muted"><?php echo date('d F Y H:i', strtotime($pesanan['created_at'])); ?></small>
          </div>
          <div>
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
          </div>
        </div>
        <div class="row">
          <div class="col-md-8">
            <p class="mb-1"><strong>Alamat:</strong> <?php echo htmlspecialchars($pesanan['alamat_pengiriman']); ?></p>
            <p class="mb-1"><strong>Telepon:</strong> <?php echo htmlspecialchars($pesanan['no_telp_pengiriman']); ?></p>
            <?php if ($pesanan['catatan']): ?>
              <p class="mb-0"><strong>Catatan:</strong> <?php echo htmlspecialchars($pesanan['catatan']); ?></p>
            <?php endif; ?>
          </div>
          <div class="col-md-4 text-end">
            <h4 class="text-success mb-0">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></h4>
            <small class="text-muted"><?php echo $pesanan['jumlah_item']; ?> item</small>
          </div>
        </div>
        <hr>
        <div class="text-end">
          <a href="detail_pesanan.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-outline-primary">
            <i class="bi bi-eye"></i> Lihat Detail
          </a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="text-center py-5">
      <i class="bi bi-inbox" style="font-size: 5rem; color: #ccc;"></i>
      <h4 class="mt-3 text-muted">Belum Ada Pesanan</h4>
      <p class="text-muted">Mulai belanja sekarang!</p>
      <a href="produk.php" class="btn btn-success mt-3">Lihat Produk</a>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


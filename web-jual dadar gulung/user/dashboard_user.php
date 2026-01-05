<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    redirect('login_user.php');
}

// Get user orders
$user_id = $_SESSION['user_id'];
$query_pesanan = "SELECT p.*, COUNT(d.id) as jumlah_item 
                  FROM pesanan p 
                  LEFT JOIN detail_pesanan d ON p.id = d.pesanan_id 
                  WHERE p.user_id = $user_id 
                  GROUP BY p.id 
                  ORDER BY p.created_at DESC 
                  LIMIT 10";
$result_pesanan = mysqli_query($conn, $query_pesanan);

// Get statistics
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id"))['total'];
$pesanan_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id AND status IN ('pending', 'diproses', 'dikirim')"))['total'];
$pesanan_selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id AND status = 'selesai'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard | Nan-Nay</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { 
      background: #f4f6f9; 
      font-family: 'Poppins', sans-serif;
    }

    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: linear-gradient(180deg, #16a085 0%, #138d75 100%);
      color: white;
      padding: 25px 20px;
      position: fixed;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar h3 {
      font-weight: 700;
      font-size: 26px;
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar a {
      color: white;
      display: block;
      padding: 12px 15px;
      font-size: 16px;
      border-radius: 8px;
      text-decoration: none;
      margin-bottom: 8px;
      transition: 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.2);
      padding-left: 20px;
    }

    .sidebar a i {
      margin-right: 10px;
      width: 20px;
    }

    .content {
      margin-left: 260px;
      padding: 30px;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        min-height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
        padding: 15px;
      }
    }

    .stat-card {
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      transition: 0.3s;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    .table-wrapper {
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .badge-status {
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay</h3>
  <a href="dashboard_user.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="produk.php"><i class="bi bi-bag-heart"></i> Produk</a>
  <a href="pesanan_saya.php"><i class="bi bi-cart-check"></i> Pesanan Saya</a>
  <a href="cart.php"><i class="bi bi-cart"></i> Keranjang 
    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
      <span class="badge bg-danger"><?php echo count($_SESSION['cart']); ?></span>
    <?php endif; ?>
  </a>
  <a href="profil.php"><i class="bi bi-person-circle"></i> Profil</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard User</h2>
    <span class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</span>
  </div>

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

  <!-- Statistik -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Total Pesanan</h6>
        <h2 class="text-success fw-bold"><?php echo $total_pesanan; ?></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Pesanan Aktif</h6>
        <h2 class="text-warning fw-bold"><?php echo $pesanan_aktif; ?></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Pesanan Selesai</h6>
        <h2 class="text-primary fw-bold"><?php echo $pesanan_selesai; ?></h2>
      </div>
    </div>
  </div>

  <!-- Tabel Pesanan -->
  <h4 class="fw-bold mb-3">Pesanan Terbaru</h4>
  <div class="table-wrapper">
    <table class="table table-hover">
      <thead class="table-success">
        <tr>
          <th>Kode Pesanan</th>
          <th>Total</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result_pesanan) > 0): ?>
          <?php while ($pesanan = mysqli_fetch_assoc($result_pesanan)): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></strong></td>
              <td>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></td>
              <td>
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
                <span class="badge badge-status <?php echo $status_class[$pesanan['status']]; ?>">
                  <?php echo $status_text[$pesanan['status']]; ?>
                </span>
              </td>
              <td><?php echo date('d/m/Y', strtotime($pesanan['created_at'])); ?></td>
              <td>
                <a href="detail_pesanan.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-eye"></i> Detail
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center text-muted">Belum ada pesanan</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


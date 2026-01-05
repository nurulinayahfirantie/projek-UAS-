<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../user/login_user.php');
}

// Get statistics
$total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$pesanan_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE DATE(created_at) = CURDATE()"))['total'];
$total_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'user'"))['total'];

// Get recent orders
$query_pesanan = "SELECT p.*, u.nama_lengkap 
                  FROM pesanan p 
                  LEFT JOIN users u ON p.user_id = u.id 
                  ORDER BY p.created_at DESC 
                  LIMIT 10";
$result_pesanan = mysqli_query($conn, $query_pesanan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Nan-Nay</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { 
      background: #f4f6f9; 
      font-family: 'Poppins', sans-serif;
    }

    .sidebar {
      width: 260px;
      height: 100vh;
      background: linear-gradient(180deg, #138d75 0%, #0e6f5d 100%);
      padding: 25px;
      color: white;
      position: fixed;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar h3 {
      font-weight: 700;
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar a {
      display: block;
      text-decoration: none;
      padding: 12px 15px;
      color: white;
      font-size: 15px;
      border-radius: 8px;
      margin-bottom: 8px;
      transition: 0.3s;
    }

    .sidebar a i {
      margin-right: 10px;
      width: 20px;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.2);
      padding-left: 20px;
    }

    .content {
      margin-left: 260px;
      padding: 35px;
    }

    .stat-card {
      padding: 25px;
      border-radius: 15px;
      background: white;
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

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
        padding: 15px;
      }
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay Admin</h3>

  <a href="dashboard_admin.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="kelola_produk.php"><i class="bi bi-bag"></i> Kelola Produk</a>
  <a href="kelola_pesanan.php"><i class="bi bi-receipt"></i> Kelola Pesanan</a>
  <a href="kelola_user.php"><i class="bi bi-people"></i> Kelola User</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Admin</h2>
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

  <div class="row g-4">
    <div class="col-md-3">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Total Produk</h6>
        <h3 class="fw-bold text-primary"><?php echo $total_produk; ?></h3>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Total Pesanan</h6>
        <h3 class="fw-bold text-success"><?php echo $total_pesanan; ?></h3>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Pesanan Hari Ini</h6>
        <h3 class="fw-bold text-warning"><?php echo $pesanan_hari_ini; ?></h3>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card">
        <h6 class="text-muted mb-2">Total User</h6>
        <h3 class="fw-bold text-danger"><?php echo $total_user; ?></h3>
      </div>
    </div>
  </div>

  <h4 class="fw-bold mt-5 mb-3">Pesanan Terbaru</h4>

  <div class="table-wrapper">
    <table class="table table-hover">
      <thead class="table-success">
        <tr>
          <th>Kode Pesanan</th>
          <th>User</th>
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
              <td><?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></td>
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
                <span class="badge <?php echo $status_class[$pesanan['status']]; ?>">
                  <?php echo $status_text[$pesanan['status']]; ?>
                </span>
              </td>
              <td><?php echo date('d/m/Y', strtotime($pesanan['created_at'])); ?></td>
              <td>
                <a href="detail_pesanan.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-eye"></i>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada pesanan</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


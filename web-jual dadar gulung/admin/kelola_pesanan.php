<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../user/login_user.php');
}

// Get all orders
$query = "SELECT p.*, u.nama_lengkap, u.email 
          FROM pesanan p 
          LEFT JOIN users u ON p.user_id = u.id 
          ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Pesanan | Nan-Nay Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f4f6f9;
      font-family: 'Poppins', sans-serif;
    }

    .sidebar {
      width: 250px;
      height: 100vh;
      background: linear-gradient(180deg, #00b894 0%, #009f87 100%);
      color: white;
      padding: 25px 20px;
      position: fixed;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar h3 {
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 12px 15px;
      font-size: 15px;
      border-radius: 8px;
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
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay Admin</h3>

  <a href="dashboard_admin.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="kelola_produk.php"><i class="bi bi-bag"></i> Kelola Produk</a>
  <a href="kelola_pesanan.php" class="active"><i class="bi bi-receipt-cutoff"></i> Kelola Pesanan</a>
  <a href="kelola_user.php"><i class="bi bi-people"></i> Kelola User</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <h2 class="fw-bold mb-4">Kelola Pesanan</h2>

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

  <div class="card shadow-sm">
    <div class="card-body">
      <table class="table table-hover">
        <thead class="table-success">
          <tr>
            <th>Kode Pesanan</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($pesanan = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><strong><?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></strong></td>
                <td>
                  <div><?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></div>
                  <small class="text-muted"><?php echo htmlspecialchars($pesanan['email']); ?></small>
                </td>
                <td>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></td>
                <td>
                  <form method="GET" action="../user/pesanan_crud.php" class="d-inline">
                    <input type="hidden" name="update_status" value="<?php echo $pesanan['id']; ?>">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                      <option value="pending" <?php echo $pesanan['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                      <option value="diproses" <?php echo $pesanan['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                      <option value="dikirim" <?php echo $pesanan['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                      <option value="selesai" <?php echo $pesanan['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                      <option value="dibatalkan" <?php echo $pesanan['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                  </form>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($pesanan['created_at'])); ?></td>
                <td>
                  <a href="detail_pesanan.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i> Detail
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

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


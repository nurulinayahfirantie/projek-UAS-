<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../user/login_user.php');
}

// Get all users
$query = "SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola User | Nan-Nay Admin</title>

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
  <a href="kelola_pesanan.php"><i class="bi bi-receipt-cutoff"></i> Kelola Pesanan</a>
  <a href="kelola_user.php" class="active"><i class="bi bi-people"></i> Kelola User</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <h2 class="fw-bold mb-4">Kelola User</h2>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="table-success">
            <tr>
              <th>ID</th>
              <th>Nama Lengkap</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Tanggal Daftar</th>
              <th>Total Pesanan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while ($user = mysqli_fetch_assoc($result)): 
                $total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE user_id = " . $user['id']))['total'];
              ?>
                <tr>
                  <td><?php echo $user['id']; ?></td>
                  <td><strong><?php echo htmlspecialchars($user['nama_lengkap']); ?></strong></td>
                  <td><?php echo htmlspecialchars($user['email']); ?></td>
                  <td><?php echo htmlspecialchars($user['no_telp'] ?: '-'); ?></td>
                  <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                  <td><span class="badge bg-info"><?php echo $total_pesanan; ?> pesanan</span></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted">Belum ada user terdaftar</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../user/login_user.php');
}

$pesanan_id = sanitize($_GET['id'] ?? 0);

// Get pesanan detail
$query = "SELECT p.*, u.nama_lengkap, u.email, u.no_telp 
          FROM pesanan p 
          LEFT JOIN users u ON p.user_id = u.id 
          WHERE p.id = $pesanan_id";
$pesanan = mysqli_fetch_assoc(mysqli_query($conn, $query));

if (!$pesanan) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan!';
    redirect('kelola_pesanan.php');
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
  <title>Detail Pesanan | Nan-Nay Admin</title>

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

    .detail-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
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
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Detail Pesanan</h2>
    <a href="kelola_pesanan.php" class="btn btn-outline-secondary">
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
    <div class="row">
      <div class="col-md-6">
        <h5 class="fw-bold mb-3">Informasi Pesanan</h5>
        <p class="mb-2"><strong>Kode:</strong> <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></p>
        <p class="mb-2"><strong>Tanggal:</strong> <?php echo date('d F Y H:i', strtotime($pesanan['created_at'])); ?></p>
        <p class="mb-2">
          <strong>Status:</strong> 
          <form method="GET" action="../user/pesanan_crud.php" class="d-inline">
            <input type="hidden" name="update_status" value="<?php echo $pesanan['id']; ?>">
            <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
              <option value="pending" <?php echo $pesanan['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
              <option value="diproses" <?php echo $pesanan['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
              <option value="dikirim" <?php echo $pesanan['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
              <option value="selesai" <?php echo $pesanan['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
              <option value="dibatalkan" <?php echo $pesanan['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>
          </form>
        </p>
      </div>
      <div class="col-md-6">
        <h5 class="fw-bold mb-3">Data Customer</h5>
        <p class="mb-2"><strong>Nama:</strong> <?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></p>
        <p class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($pesanan['email']); ?></p>
        <p class="mb-2"><strong>Telepon:</strong> <?php echo htmlspecialchars($pesanan['no_telp'] ?? '-'); ?></p>
        <p class="mb-0"><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])); ?></p>
      </div>
    </div>
  </div>

  <!-- Detail Items -->
  <div class="detail-card">
    <h5 class="fw-bold mb-3">Detail Produk</h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Gambar</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result_items) > 0): ?>
            <?php while ($item = mysqli_fetch_assoc($result_items)): ?>
              <tr>
                <td>
                  <?php 
                  $gambar_path = $item['gambar'];
                  // Handle path lama (img/) dan path baru (user/img/)
                  if (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') !== false) {
                    $gambar_path = 'user/' . $gambar_path;
                  } elseif (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') === false) {
                    $gambar_path = 'user/img/' . $gambar_path;
                  }
                  ?>
                  <img src="../<?php echo htmlspecialchars($gambar_path); ?>" alt="" class="img-fluid rounded" style="max-height: 60px;" onerror="this.src='../user/img/dadar_gulung_original.jpg'; this.onerror=null;">
                </td>
                <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                <td>Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                <td><?php echo $item['jumlah']; ?></td>
                <td><strong>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></strong></td>
              </tr>
            <?php endwhile; ?>
            <tr class="table-success">
              <td colspan="4" class="text-end"><strong>Total:</strong></td>
              <td><strong>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></strong></td>
            </tr>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted">Tidak ada item</td>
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


<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    redirect('login_user.php');
}

// Handle cart actions
if (isset($_GET['tambah'])) {
    $produk_id = sanitize($_GET['tambah']);
    $query = "SELECT * FROM produk WHERE id = $produk_id AND status = 'aktif'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $produk = mysqli_fetch_assoc($result);
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['produk_id'] == $produk_id) {
                $item['jumlah']++;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['cart'][] = [
                'produk_id' => $produk['id'],
                'nama_produk' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'gambar' => $produk['gambar'],
                'jumlah' => 1
            ];
        }
        
        $_SESSION['success'] = 'Produk ditambahkan ke keranjang!';
    }
    redirect('produk.php');
}

// Update jumlah
if (isset($_POST['update_cart'])) {
    $index = sanitize($_POST['index']);
    $jumlah = sanitize($_POST['jumlah']);
    
    if (isset($_SESSION['cart'][$index])) {
        if ($jumlah > 0) {
            $_SESSION['cart'][$index]['jumlah'] = $jumlah;
        } else {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
    redirect('cart.php');
}

// Hapus dari cart
if (isset($_GET['hapus'])) {
    $index = sanitize($_GET['hapus']);
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        $_SESSION['success'] = 'Produk dihapus dari keranjang!';
    }
    redirect('cart.php');
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['harga'] * $item['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang | Nan-Nay</title>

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

    .cart-item {
      background: white;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .cart-item img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay</h3>
  <a href="dashboard_user.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="produk.php"><i class="bi bi-bag-heart"></i> Produk</a>
  <a href="pesanan_saya.php"><i class="bi bi-cart-check"></i> Pesanan Saya</a>
  <a href="cart.php" class="active"><i class="bi bi-cart"></i> Keranjang 
    <?php if (count($cart) > 0): ?>
      <span class="badge bg-danger"><?php echo count($cart); ?></span>
    <?php endif; ?>
  </a>
  <a href="profil.php"><i class="bi bi-person-circle"></i> Profil</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  <h2 class="fw-bold mb-4">Keranjang Belanja</h2>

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

  <?php if (count($cart) > 0): ?>
    <div class="row">
      <div class="col-md-8">
        <?php foreach ($cart as $index => $item): ?>
          <div class="cart-item">
            <div class="row align-items-center">
              <div class="col-md-2">
                <img src="../<?php echo htmlspecialchars($item['gambar']); ?>" alt="">
              </div>
              <div class="col-md-4">
                <h5 class="mb-1"><?php echo htmlspecialchars($item['nama_produk']); ?></h5>
                <p class="text-muted mb-0">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?> / item</p>
              </div>
              <div class="col-md-3">
                <form method="POST" action="cart.php" class="d-inline" id="form_<?php echo $index; ?>">
                  <input type="hidden" name="index" value="<?php echo $index; ?>">
                  <div class="input-group">
                    <button class="btn btn-outline-secondary" type="button" onclick="updateQty(<?php echo $index; ?>, -1)">-</button>
                    <input type="number" class="form-control text-center" name="jumlah" id="qty_<?php echo $index; ?>" value="<?php echo $item['jumlah']; ?>" min="1" style="max-width: 60px;" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="updateQty(<?php echo $index; ?>, 1)">+</button>
                  </div>
                </form>
              </div>
              <div class="col-md-2 text-end">
                <strong>Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></strong>
              </div>
              <div class="col-md-1 text-end">
                <a href="cart.php?hapus=<?php echo $index; ?>" class="btn btn-danger btn-sm">
                  <i class="bi bi-trash"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-4">Ringkasan Pesanan</h5>
            <div class="d-flex justify-content-between mb-3">
              <span>Subtotal</span>
              <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
              <h5>Total</h5>
              <h4 class="text-success">Rp <?php echo number_format($total, 0, ',', '.'); ?></h4>
            </div>
            <button class="btn btn-success w-100 btn-lg" data-bs-toggle="modal" data-bs-target="#modalCheckout">
              <i class="bi bi-cart-check"></i> Checkout
            </button>
          </div>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="text-center py-5">
      <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
      <h4 class="mt-3 text-muted">Keranjang Anda Kosong</h4>
      <p class="text-muted">Silakan pilih produk terlebih dahulu</p>
      <a href="produk.php" class="btn btn-success mt-3">Lihat Produk</a>
    </div>
  <?php endif; ?>
</div>

<!-- Modal Checkout -->
<div class="modal fade" id="modalCheckout">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Checkout Pesanan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="pesanan_crud.php">
        <input type="hidden" name="action" value="buat_pesanan">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Alamat Pengiriman</label>
            <textarea class="form-control" name="alamat_pengiriman" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">No. Telepon</label>
            <input type="text" class="form-control" name="no_telp_pengiriman" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Catatan (Opsional)</label>
            <textarea class="form-control" name="catatan" rows="2"></textarea>
          </div>
          <div class="alert alert-info">
            <strong>Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Buat Pesanan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateQty(index, change) {
  const input = document.getElementById('qty_' + index);
  let newQty = parseInt(input.value) + change;
  if (newQty < 1) newQty = 1;
  input.value = newQty;
  document.getElementById('form_' + index).submit();
}
</script>
</body>
</html>

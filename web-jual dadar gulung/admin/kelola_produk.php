<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../user/login_user.php');
}

// Get products
$query = "SELECT p.*, k.nama_kategori FROM produk p 
          LEFT JOIN kategori k ON p.kategori_id = k.id 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Get categories
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk | Nan-Nay Admin</title>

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
      left: 0;
      top: 0;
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

    .table img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
    }

    .btn-custom {
      background: #00cba9;
      border: none;
      color: white;
      border-radius: 8px;
      padding: 10px 20px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background: #009f87;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .form-control:focus, .form-select:focus {
      border-color: #00b894;
      box-shadow: 0 0 0 0.2rem rgba(0, 184, 148, 0.25);
    }
    .input-group-text {
      background: #00b894;
      color: white;
      border-color: #00b894;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3>🍰 Nan-Nay Admin</h3>

  <a href="dashboard_admin.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="kelola_produk.php" class="active"><i class="bi bi-bag"></i> Kelola Produk</a>
  <a href="kelola_pesanan.php"><i class="bi bi-receipt-cutoff"></i> Kelola Pesanan</a>
  <a href="kelola_user.php"><i class="bi bi-people"></i> Kelola User</a>
  <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
  
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-1">Kelola Produk</h2>
      <p class="text-muted mb-0">Kelola produk, harga, dan foto produk Anda</p>
    </div>
    <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Tambah Produk Baru
    </button>
  </div>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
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
      <table class="table table-hover align-middle">
        <thead class="table-success">
          <tr>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($produk = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td>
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
                    <img src="<?php echo htmlspecialchars($full_path); ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" class="img-fluid rounded" style="max-width: 80px; height: 80px; object-fit: cover;">
                  <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 80px; height: 80px;">
                      <i class="bi bi-image text-muted"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td><strong><?php echo htmlspecialchars($produk['nama_produk']); ?></strong></td>
                <td>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                <td><?php echo $produk['stok']; ?></td>
                <td><?php echo htmlspecialchars($produk['nama_kategori']); ?></td>
                <td>
                  <span class="badge bg-<?php echo $produk['status'] == 'aktif' ? 'success' : 'secondary'; ?>">
                    <?php echo ucfirst($produk['status']); ?>
                  </span>
                </td>
                <td>
                  <button class="btn btn-warning btn-sm" onclick="editProduk(<?php echo htmlspecialchars(json_encode($produk)); ?>)" data-bs-toggle="modal" data-bs-target="#modalEdit">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <a href="produk_crud.php?hapus=<?php echo $produk['id']; ?>" 
                     class="btn btn-danger btn-sm" 
                     onclick="return confirm('Yakin hapus produk ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted">Belum ada produk</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal fade" id="modalTambah">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Produk Baru</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="produk_crud.php" enctype="multipart/form-data" id="formTambah">
        <input type="hidden" name="action" value="tambah">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-8">
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-tag"></i> Nama Produk <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_produk" placeholder="Contoh: Dadar Gulung Original" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-card-text"></i> Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control" name="deskripsi" rows="4" placeholder="Deskripsikan produk Anda..." required></textarea>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-currency-dollar"></i> Harga (Rp) <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" name="harga" placeholder="7000" min="0" step="100" required>
                  </div>
                  <small class="text-muted">Masukkan harga tanpa titik atau koma</small>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-box"></i> Stok <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="stok" placeholder="100" min="0" required>
                  <small class="text-muted">Jumlah stok tersedia</small>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-folder"></i> Kategori <span class="text-danger">*</span></label>
                <select class="form-select" name="kategori_id" required>
                  <option value="">-- Pilih Kategori --</option>
                  <?php 
                  mysqli_data_seek($kategori_query, 0);
                  while ($kat = mysqli_fetch_assoc($kategori_query)): 
                  ?>
                    <option value="<?php echo $kat['id']; ?>"><?php echo htmlspecialchars($kat['nama_kategori']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-image"></i> Foto Produk <span class="text-danger">*</span></label>
                <div class="border rounded p-3 text-center" style="background: #f8f9fa; min-height: 200px;">
                  <img id="previewTambah" src="#" alt="Preview" class="img-fluid rounded mb-2" style="display: none; max-height: 150px;">
                  <div id="placeholderTambah">
                    <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted small mt-2">Preview gambar akan muncul di sini</p>
                  </div>
                  <input type="file" class="form-control mt-2" name="gambar" accept="image/*" id="gambarTambah" required onchange="previewImage(this, 'previewTambah', 'placeholderTambah')">
                  <small class="text-muted d-block mt-2">Format: JPG, PNG, GIF<br>Max: 2MB</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Batal</button>
          <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Simpan Produk</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL EDIT PRODUK -->
<div class="modal fade" id="modalEdit">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Produk</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="produk_crud.php" enctype="multipart/form-data" id="formEdit">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="edit_id">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-8">
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-tag"></i> Nama Produk <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_produk" id="edit_nama" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-card-text"></i> Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="4" required></textarea>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-currency-dollar"></i> Harga (Rp) <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" name="harga" id="edit_harga" min="0" step="100" required>
                  </div>
                  <small class="text-muted">Masukkan harga tanpa titik atau koma</small>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-box"></i> Stok <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="stok" id="edit_stok" min="0" required>
                  <small class="text-muted">Jumlah stok tersedia</small>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-folder"></i> Kategori <span class="text-danger">*</span></label>
                <select class="form-select" name="kategori_id" id="edit_kategori" required>
                  <?php 
                  mysqli_data_seek($kategori_query, 0);
                  while ($kat = mysqli_fetch_assoc($kategori_query)): 
                  ?>
                    <option value="<?php echo $kat['id']; ?>"><?php echo htmlspecialchars($kat['nama_kategori']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-image"></i> Foto Produk</label>
                <div class="border rounded p-3 text-center" style="background: #f8f9fa; min-height: 200px;">
                  <img id="previewEdit" src="#" alt="Preview" class="img-fluid rounded mb-2" style="max-height: 150px;">
                  <div id="currentImage" class="mb-2">
                    <small class="text-muted">Gambar saat ini</small>
                  </div>
                  <input type="file" class="form-control mt-2" name="gambar" accept="image/*" id="gambarEdit" onchange="previewImage(this, 'previewEdit', 'currentImage')">
                  <small class="text-muted d-block mt-2">Pilih file baru untuk mengganti<br>Format: JPG, PNG, GIF | Max: 2MB</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Batal</button>
          <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editProduk(produk) {
  document.getElementById('edit_id').value = produk.id;
  document.getElementById('edit_nama').value = produk.nama_produk;
  document.getElementById('edit_deskripsi').value = produk.deskripsi;
  document.getElementById('edit_harga').value = produk.harga;
  document.getElementById('edit_stok').value = produk.stok;
  document.getElementById('edit_kategori').value = produk.kategori_id;
  
  // Tampilkan gambar saat ini
  const previewImg = document.getElementById('previewEdit');
  const currentImgDiv = document.getElementById('currentImage');
  if (produk.gambar) {
    // Handle path lama dan baru
    let gambarPath = produk.gambar;
    if (gambarPath.indexOf('user/img/') === -1 && gambarPath.indexOf('img/') !== -1) {
      gambarPath = 'user/' + gambarPath;
    } else if (gambarPath.indexOf('user/img/') === -1 && gambarPath.indexOf('img/') === -1) {
      gambarPath = 'user/img/' + gambarPath;
    }
    previewImg.src = '../' + gambarPath;
    previewImg.style.display = 'block';
    previewImg.onerror = function() {
      this.style.display = 'none';
      currentImgDiv.innerHTML = '<small class="text-danger">Gambar tidak ditemukan</small>';
    };
    currentImgDiv.innerHTML = '<small class="text-muted">Gambar saat ini</small>';
  } else {
    previewImg.style.display = 'none';
    currentImgDiv.innerHTML = '<small class="text-muted">Tidak ada gambar</small>';
  }
}

function previewImage(input, previewId, placeholderId) {
  const preview = document.getElementById(previewId);
  const placeholder = document.getElementById(placeholderId);
  
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
      if (placeholder) {
        placeholder.style.display = 'none';
      }
    }
    
    reader.readAsDataURL(input.files[0]);
  } else {
    preview.style.display = 'none';
    if (placeholder) {
      placeholder.style.display = 'block';
    }
  }
}

// Format harga saat input
document.addEventListener('DOMContentLoaded', function() {
  const hargaInputs = document.querySelectorAll('input[name="harga"]');
  hargaInputs.forEach(input => {
    input.addEventListener('input', function() {
      // Hapus format sebelumnya
      let value = this.value.replace(/[^\d]/g, '');
      this.value = value;
    });
  });
});
</script>
</body>
</html>


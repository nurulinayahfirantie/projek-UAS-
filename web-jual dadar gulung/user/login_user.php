<?php
session_start();

if (isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'user') {
    header("Location: dashboard_user.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login User - Nan-Nay</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    body {
      background: linear-gradient(135deg, #2ecc71 0%, #1abc9c 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }
    .login-container {
      width: 100%;
      max-width: 450px;
    }
    .login-card {
      background: white;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .login-header {
      text-align: center;
      margin-bottom: 30px;
    }
    .login-header h3 {
      color: #00b894;
      font-weight: 700;
      margin-bottom: 10px;
    }
    .form-control {
      border-radius: 10px;
      padding: 12px 15px;
      border: 2px solid #e0e0e0;
      transition: 0.3s;
    }
    .form-control:focus {
      border-color: #00b894;
      box-shadow: 0 0 0 0.2rem rgba(0, 184, 148, 0.25);
    }
    .btn-login {
      background: linear-gradient(135deg, #2ecc71, #1abc9c);
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
      color: white;
      transition: 0.3s;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      color: white;
    }
    .register-link {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }
    .register-link a {
      color: #00b894;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-card">
    <div class="login-header">
      <h3><i class="bi bi-person-circle"></i> Login User</h3>
      <p class="text-muted">Masuk dengan email Anda (tanpa password)</p>
    </div>
    
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="../auth/login.php">
      <input type="hidden" name="role" value="user">
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
        <input type="email" class="form-control" name="email" placeholder="Masukkan email Anda" required autofocus>
        <small class="text-muted">Login otomatis dengan email (tanpa password)</small>
      </div>
      <button type="submit" class="btn btn-login w-100">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
      </button>
    </form>
    
    <div class="register-link">
      Belum punya akun? <a href="#" data-bs-toggle="modal" data-bs-target="#modalRegister">Daftar Sekarang</a>
    </div>
    
    <div class="text-center mt-3">
      <a href="../index.php" class="text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
    </div>
  </div>
</div>

<!-- Modal Register -->
<div class="modal fade" id="modalRegister" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Daftar Akun Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="../auth/register.php">
        <div class="modal-body">
          <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> <strong>Pendaftaran Mudah!</strong><br>
            Cukup isi email dan data Anda. Login otomatis tanpa password.
          </div>
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-envelope"></i> Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
            <small class="text-muted">Email akan digunakan untuk login</small>
          </div>
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-person"></i> Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nama_lengkap" placeholder="Nama lengkap Anda" required>
          </div>
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-telephone"></i> No. Telepon</label>
            <input type="text" class="form-control" name="no_telp" placeholder="08xxxxxxxxxx">
          </div>
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-geo-alt"></i> Alamat</label>
            <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat lengkap"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Daftar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


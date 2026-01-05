<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nan-Nay | Dadar Gulung Premium</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }
    
    /* Navbar */
    .navbar {
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 15px 0;
    }
    
    .navbar-brand {
      font-weight: 700;
      font-size: 24px;
      color: #00b894 !important;
    }
    
    .nav-link {
      font-weight: 500;
      color: #333 !important;
      margin: 0 10px;
      transition: 0.3s;
    }
    
    .nav-link:hover {
      color: #00b894 !important;
    }
    
    /* Hero Section */
    .hero {
      background: linear-gradient(135deg, #00b894 0%, #00cba9 100%);
      color: white;
      padding: 120px 0;
      position: relative;
      overflow: hidden;
    }
    
    .hero::before {
      content: '';
      position: absolute;
      width: 200%;
      height: 200%;
      background: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.05"><circle cx="30" cy="30" r="4"/></g></svg>');
      animation: move 20s linear infinite;
    }
    
    @keyframes move {
      0% { transform: translate(0, 0); }
      100% { transform: translate(50px, 50px); }
    }
    
    .hero-content {
      position: relative;
      z-index: 1;
    }
    
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      animation: fadeInUp 1s;
    }
    
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 30px;
      animation: fadeInUp 1.2s;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .btn-hero {
      background: white;
      color: #00b894;
      padding: 15px 40px;
      font-weight: 600;
      border-radius: 50px;
      border: none;
      transition: 0.3s;
      animation: fadeInUp 1.4s;
    }
    
    .btn-hero:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      color: #00b894;
    }
    
    /* Features */
    .features {
      padding: 80px 0;
      background: #f8f9fa;
    }
    
    .feature-card {
      text-align: center;
      padding: 40px 20px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: 0.3s;
      height: 100%;
    }
    
    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .feature-icon {
      font-size: 3rem;
      color: #00b894;
      margin-bottom: 20px;
    }
    
    /* Products Preview */
    .products-preview {
      padding: 80px 0;
    }
    
    .product-card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      background: white;
      transition: 0.3s;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      height: 100%;
    }
    
    .product-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .product-card img {
      height: 250px;
      object-fit: cover;
      width: 100%;
    }
    
    .price-tag {
      font-size: 1.5rem;
      font-weight: 700;
      color: #00b894;
    }
    
    /* Footer */
    footer {
      background: #2d3436;
      color: white;
      padding: 50px 0 20px;
    }
    
    footer h5 {
      font-weight: 600;
      margin-bottom: 20px;
      color: #00b894;
    }
    
    footer a {
      color: #b2bec3;
      text-decoration: none;
      transition: 0.3s;
    }
    
    footer a:hover {
      color: #00b894;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">🍰 Nan-Nay</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="user/produk.php">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        <li class="nav-item">
          <a class="nav-link btn btn-outline-success ms-2" href="user/login_user.html">Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 hero-content">
        <h1>Dadar Gulung Premium Nan-Nay</h1>
        <p>Rasa autentik, kualitas terbaik. Dibuat dengan cinta dan bahan pilihan untuk pengalaman kuliner yang tak terlupakan.</p>
        <a href="user/produk.php" class="btn btn-hero">Lihat Produk <i class="bi bi-arrow-right ms-2"></i></a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="user/img/dadar_gulung_original.jpg" alt="Dadar Gulung" class="img-fluid rounded-4 shadow-lg" style="max-height: 500px;">
      </div>
    </div>
  </div>
</section>

<!-- Features -->
<section class="features">
  <div class="container">
    <div class="row text-center mb-5">
      <div class="col-12">
        <h2 class="fw-bold mb-3">Mengapa Pilih Nan-Nay?</h2>
        <p class="text-muted">Kualitas premium dengan harga terjangkau</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-award"></i></div>
          <h4>Kualitas Premium</h4>
          <p class="text-muted">Dibuat dengan bahan-bahan pilihan terbaik dan resep tradisional yang autentik</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-truck"></i></div>
          <h4>Pengiriman Cepat</h4>
          <p class="text-muted">Pesanan Anda akan dikirim dengan cepat dan aman sampai ke tangan Anda</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon"><i class="bi bi-heart"></i></div>
          <h4>Dibuat dengan Cinta</h4>
          <p class="text-muted">Setiap dadar gulung dibuat dengan penuh cinta dan perhatian untuk kepuasan Anda</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Products Preview -->
<section class="products-preview">
  <div class="container">
    <div class="row text-center mb-5">
      <div class="col-12">
        <h2 class="fw-bold mb-3">Produk Terlaris</h2>
        <p class="text-muted">Pilihan terbaik dari koleksi kami</p>
      </div>
    </div>
    <div class="row g-4">
      <?php
      require_once 'config/config.php';
      $query = "SELECT * FROM produk WHERE status = 'aktif' ORDER BY id LIMIT 3";
      $result = mysqli_query($conn, $query);
      
      while ($produk = mysqli_fetch_assoc($result)) {
        // Handle path gambar
        $gambar_path = $produk['gambar'];
        if (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') !== false) {
          $gambar_path = 'user/' . $gambar_path;
        } elseif (strpos($gambar_path, 'user/img/') === false && strpos($gambar_path, 'img/') === false) {
          $gambar_path = 'user/img/' . $gambar_path;
        }
        
        echo '
        <div class="col-md-4">
          <div class="product-card">
            <img src="' . htmlspecialchars($gambar_path) . '" alt="' . htmlspecialchars($produk['nama_produk']) . '" onerror="this.src=\'user/img/dadar_gulung_original.jpg\'; this.onerror=null;">
            <div class="p-4">
              <h5 class="fw-bold">' . htmlspecialchars($produk['nama_produk']) . '</h5>
              <p class="text-muted">' . htmlspecialchars(substr($produk['deskripsi'], 0, 80)) . '...</p>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="price-tag">Rp ' . number_format($produk['harga'], 0, ',', '.') . '</span>
                <a href="user/produk.php" class="btn btn-success">Lihat Detail</a>
              </div>
            </div>
          </div>
        </div>';
      }
      ?>
    </div>
    <div class="text-center mt-5">
      <a href="user/produk.php" class="btn btn-outline-success btn-lg">Lihat Semua Produk</a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer id="kontak">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5>🍰 Nan-Nay</h5>
        <p class="text-muted">Dadar gulung premium dengan rasa autentik dan kualitas terbaik. Dibuat dengan cinta untuk kepuasan Anda.</p>
      </div>
      <div class="col-md-4 mb-4">
        <h5>Link Cepat</h5>
        <ul class="list-unstyled">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="user/produk.php">Produk</a></li>
          <li><a href="user/login_user.html">Login</a></li>
          <li><a href="admin/login_admin.html">Admin</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-4">
        <h5>Kontak</h5>
        <ul class="list-unstyled">
          <li><i class="bi bi-telephone"></i> +62 812-3456-7890</li>
          <li><i class="bi bi-envelope"></i> info@nan-nay.com</li>
          <li><i class="bi bi-geo-alt"></i> Indonesia</li>
        </ul>
      </div>
    </div>
    <hr class="bg-secondary">
    <div class="text-center text-muted">
      <p>&copy; 2025 Nan-Nay. All Rights Reserved.</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


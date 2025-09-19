<?php
session_start();
include 'koneksi.php'; // Pastikan koneksi.php sudah ada dan benar

$header_foto_profil_path = 'https://cdn-icons-png.flaticon.com/512/149/149071.png'; // Default anonymous icon

if (isset($_SESSION['id_user'])) {
    $user_id = $_SESSION['id_user'];
    $header_query = "SELECT foto_profil FROM users WHERE id='$user_id'";
    $header_result = mysqli_query($conn, $header_query);
    if ($header_result && mysqli_num_rows($header_result) > 0) {
        $header_data = mysqli_fetch_array($header_result);
        if (!empty($header_data['foto_profil'])) {
            $header_foto_profil_path = 'img/' . $header_data['foto_profil'];
        }
    }
}

// Ambil kategori yang dipilih dari URL, default ke 'all' jika tidak ada
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Query untuk mengambil produk berdasarkan kategori
$query = "SELECT * FROM tb_produk";
if ($selected_category != 'all') {
    // Ambil id_kategori dari nama kategori
    $category_id_query = "SELECT id_kategori FROM kategori WHERE nama_kategori = '$selected_category'";
    $category_id_result = mysqli_query($conn, $category_id_query);
    if ($category_id_result && mysqli_num_rows($category_id_result) > 0) {
        $category_row = mysqli_fetch_assoc($category_id_result);
        $category_id = $category_row['id_kategori'];
        $query .= " WHERE id_kategori = '$category_id'";
    } else {
        // Jika kategori tidak ditemukan, tampilkan semua produk atau tampilkan pesan error
        $query = "SELECT * FROM tb_produk"; // Fallback to all products
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Gitar Berkualitas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3a0ca3;
            --secondary-color: #f72585;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: var(--light-color);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            z-index: 1000;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .logo span {
            color: var(--secondary-color);
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 30px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--primary-color);
        }
        
        .menu-toggle {
            display: none;
            cursor: pointer;
        }

        .hero-image img {
            width: 100%;
            height: 400px; /* bisa disesuaikan, misalnya 350px–450px */
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.5s;
        }

        /* Hero Section */
        .hero {
            padding-top: 120px;
            padding-bottom: 80px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .hero-text {
            flex: 1;
            padding-right: 40px;
        }
        
        .hero-text h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .hero-text p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #555;
        }
        
        .cta-button {
            display: inline-block;
            background-color: var(--primary-color);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border: 2px solid var(--primary-color);
        }
        
        .cta-button:hover {
            background-color: transparent;
            color: var(--primary-color);
        }
        
        .hero-image {
            flex: 1;
            position: relative;
        }
        
        .hero-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.5s;
        }
        
        .hero-image:hover img {
            transform: scale(1.02);
        }
        
        /* Featured Products */
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }
        
        .section-title h2 {
            font-size: 36px;
            color: var(--primary-color);
            display: inline-block;
            position: relative;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            width: 60%;
            height: 3px;
            background: var(--secondary-color);
            left: 20%;
            bottom: -10px;
        }
        
        .products {
            padding: 80px 0;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .product-image {
        height: 300px; /* Tetap pertahankan tinggi wadah */
        overflow: hidden;
        display: flex; /* Tambahkan ini */
        justify-content: center; /* Tambahkan ini */
        align-items: center; /* Tambahkan ini */
    }
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* UBAH INI dari 'cover' menjadi 'contain' */
        transition: transform 0.5s;
    }
        
        .product-card:hover .product-image img {
            transform: scale(1.1);
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-info h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        
        .product-info p {
            color: #666;
            margin-bottom: 15px;
        }
        
        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }
        
        /* About Section */
        .about {
            padding: 80px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .about-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .about-image {
            flex: 1;
            padding-right: 40px;
        }
        
        .about-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-text h2 {
            font-size: 36px;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .about-text p {
            margin-bottom: 15px;
        }
        
        /* Contact Section */
        .contact {
            padding: 80px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }
        
        .contact-info {
            padding-right: 20px;
        }
        
        .contact-info h3 {
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .contact-item {
            display: flex;
            margin-bottom: 20px;
        }
        
        .contact-icon {
            margin-right: 15px;
            color: var(--secondary-color);
            font-size: 20px;
        }
        
        .contact-text h4 {
            font-size: 18px;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .contact-text p {
            color: #555;
        }
        
        .contact-form .form-group {
            margin-bottom: 20px;
        }
        
        .contact-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .contact-form textarea {
            height: 120px;
        }
        
        .submit-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            border: 2px solid var(--primary-color);
        }
        
        .submit-btn:hover {
            background-color: transparent;
            color: var(--primary-color);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--accent-color);
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: var(--accent-color);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
        }
        
        .social-links a {
            color: white;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .social-links a:hover {
            color: var(--accent-color);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero-content,
            .about-content {
                flex-direction: column;
            }
            
            .hero-text,
            .about-text,
            .hero-image,
            .about-image {
                padding: 0;
                margin-bottom: 30px;
                width: 100%;
            }
            
            .about-image {
                order: -1;
            }
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background-color: white;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                padding-top: 40px;
                transition: left 0.3s ease-in-out;
            }
            
            .nav-links.active {
                left: 0;
            }
            
            .nav-links li {
                margin: 15px 0;
            }
            
            .hero {
                padding-top: 100px;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .section-title h2 {
                font-size: 30px;
            }
        }

        /* Category Filter Styles */
        .category-filter {
            text-align: center;
            margin-bottom: 30px;
        }

        .category-filter a {
            display: inline-block;
            padding: 8px 20px;
            margin: 0 10px;
            border: 1px solid var(--primary-color);
            border-radius: 20px;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 500;
            transition: all 0.3s;
        }

        .category-filter a:hover,
        .category-filter a.active {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <a href="#" class="logo">🎸Gitarnya<span>UMKM</span></a>
                <div class="menu-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </div>   
                <ul class="nav-links">
    <li><a href="#home">Beranda</a></li>
    <li><a href="#products">Produk</a></li>
    <li><a href="#about">Tentang Kami</a></li>
    <li><a href="#contact">Kontak</a></li>
    <li>
    <a href="keranjang.php" style="display:flex;align-items:center;">
        <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png" 
             alt="Keranjang" 
             style="width:30px;height:30px;object-fit:cover;">
    </a>
</li>

    <!-- Ganti teks Profil jadi foto profil -->
    <li>
        <a href="profile.php" style="display:flex;align-items:center;">
            <img src="<?= $header_foto_profil_path ?>" 
                 alt="Foto Profil" 
                 style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
        </a>
    </li>
</ul>

            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Kualitas Gitar Terbaik dari Pengrajin Lokal</h1>
                    <p>Kami memproduksi gitar akustik dan elektrik dengan bahan pilihan dan pengerjaan yang teliti. Setiap gitar dibuat dengan dedikasi tinggi untuk menghasilkan suara yang indah.</p>
                    <a href="#products" class="cta-button">Lihat Produk Kami</a>
                </div>
                <div class="hero-image">
                    <img src="guitar.jpg" alt="Artisanal guitar workshop with craftsman handcrafting a beautiful wooden guitar in natural light" />
                </div>
            </div>
        </div>
    </section>

        <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <img src="" alt="Group of local guitar craftsmen working together in a well-lit workshop with various tools and materials" />
                </div>
                <div class="about-text">
                    <h2>Tentang Kami</h2>
                    <p>Kami adalah UMKM lokal yang berdedikasi untuk menghasilkan gitar berkualitas tinggi dengan tangan pengrajin berpengalaman. Setiap gitar dibuat dengan penuh perhatian terhadap detail dan kualitas suara.</p>
                    <p>Dengan lebih dari 15 tahun pengalaman dalam pembuatan gitar, kami menggabungkan teknik tradisional dengan inovasi modern untuk menciptakan instrumen yang sempurna untuk musisi dari semua level.</p>
                    <p>Semua bahan kayu yang kami gunakan dipilih dengan hati-hati dan melalui proses pengeringan yang tepat untuk memastikan stabilitas dan kualitas suara terbaik.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products" id="products">
        <div class="container">
            <div class="section-title">
                <h2>Produk Kami</h2>
            </div>

            <!-- Category Filter Buttons -->
<div class="category-filter">
    <a href="?category=all#products" class="<?= ($selected_category == 'all') ? 'active' : '' ?>">Semua</a>
    <a href="?category=Electric#products" class="<?= ($selected_category == 'Electric') ? 'active' : '' ?>">Electric</a>
    <a href="?category=Akustik#products" class="<?= ($selected_category == 'Akustik') ? 'active' : '' ?>">Akustik</a>
    <a href="?category=Classic#products" class="<?= ($selected_category == 'Classic') ? 'active' : '' ?>">Klasik</a>
</div>


            <div class="product-grid">
                <?php
                    $tampil = mysqli_query($conn, $query);
                    if (mysqli_num_rows($tampil) > 0) {
                        while ($data = mysqli_fetch_array($tampil)) {
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/<?= $data['foto'] ?>" alt="<?= $data['nama'] ?>">
                    </div>
                    <div class="product-info">
                        <h3><?= $data['nama'] ?></h3>
                        <div class="product-price">Rp <?= number_format($data['harga'], 0, ',', '.') ?></div>
                        <a href="detail2.php?id=<?= $data['id'] ?>" class="cta-button">View</a>
                    </div>
                </div>
                <?php 
                        }
                    } else {
                        echo "<p style='text-align: center; width: 100%;'>Tidak ada produk dalam kategori ini.</p>";
                    }
                ?>
            </div>
        </div>
    </section>

<!-- Footer -->
<footer>
  <div class="container">
    <div class="footer-content">
      <div class="footer-column">
        <h3>Tentang Kami</h3>
        <p>UMKM Gitar Berkualitas adalah produsen gitar lokal yang berdedikasi pada kualitas dan kepuasan pelanggan.</p>
      </div>
      <div class="footer-column">
        <h3>Link Cepat</h3>
        <ul>
          <li><a href="#home">Beranda</a></li>
          <li><a href="#products">Produk</a></li>
          <li><a href="#about">Tentang Kami</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Hubungi Kami</h3>
        <ul>
          <li>Email: info@gitarnyaumkm.com</li>
          <li>Telepon: +62 812 3456 7890</li>
          <li>Alamat: Jl. Contoh No. 123, Kota Contoh</li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Ikuti Kami</h3>
        <div class="social-links">
          <a href="#" aria-label="Facebook">FB</a>
          <a href="#" aria-label="Twitter">TW</a>
          <a href="#" aria-label="Instagram">IG</a>
        </div>
      </div>
    </div>
    <div class="copyright">
      &copy; 2023 UMKM Gitar Berkualitas. All rights reserved.
    </div>
  </div>
</footer>
    
<script>
    // JavaScript untuk toggle menu responsive
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
</script>
</body>
</html>
<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location:login.php');
    exit;
}

// Ambil data user
$query = "SELECT * FROM users WHERE id='{$_SESSION['id_user']}'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_array($result);

$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input dan bersihkan
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $alamat = trim(mysqli_real_escape_string($conn, $_POST['alamat']));
    $hp = trim(mysqli_real_escape_string($conn, $_POST['hp'])); // Tambahkan input HP jika ada

    // Validasi sederhana
    if (empty($username)) {
        $errors[] = "Username tidak boleh kosong.";
    }
    if (empty($email)) {
        $errors[] = "Email tidak boleh kosong.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if (empty($alamat)) {
        $errors[] = "Alamat tidak boleh kosong.";
    }

    // Cek email unik (kecuali email sendiri)
    $cek_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND id != '{$_SESSION['id_user']}'");
    if (mysqli_num_rows($cek_email) > 0) {
        $errors[] = "Email sudah digunakan oleh pengguna lain.";
    }

    $foto_profil_name = $data['foto_profil']; // Default ke foto profil yang sudah ada

    // Handle foto profil upload
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto_profil']['tmp_name'];
        $file_name = $_FILES['foto_profil']['name'];
        $file_size = $_FILES['foto_profil']['size'];
        $file_type = $_FILES['foto_profil']['type'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_extensions = ['jpeg', 'jpg', 'png', 'gif'];
        $max_file_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "Ekstensi file tidak diizinkan. Hanya JPG, JPEG, PNG, GIF yang diperbolehkan.";
        }
        if ($file_size > $max_file_size) {
            $errors[] = "Ukuran file terlalu besar. Maksimal 2MB.";
        }

        if (empty($errors)) {
            // Hapus foto lama jika bukan default.png
            if ($data['foto_profil'] && $data['foto_profil'] !== 'default.png' && file_exists('img/' . $data['foto_profil'])) {
                unlink('img/' . $data['foto_profil']);
            }

            // Buat nama file unik
            $foto_profil_name = uniqid('profile_') . '.' . $file_ext;
            $upload_path = 'img/' . $foto_profil_name;

            if (!move_uploaded_file($file_tmp, $upload_path)) {
                $errors[] = "Gagal mengunggah foto profil.";
            }
        }
    } elseif (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Tangani error upload lainnya
        $errors[] = "Terjadi kesalahan saat mengunggah file: " . $_FILES['foto_profil']['error'];
    }


    if (empty($errors)) {
        // Update data user
        $update = "UPDATE users SET username='$username', email='$email', alamat='$alamat', hp='$hp', foto_profil='$foto_profil_name' WHERE id='{$_SESSION['id_user']}'";
        if (mysqli_query($conn, $update)) {
            // Update session user jika perlu
            $_SESSION['user'] = $username;
            // Ambil ulang data setelah update untuk memastikan tampilan terbaru
            $query = "SELECT * FROM users WHERE id='{$_SESSION['id_user']}'";
            $result = mysqli_query($conn, $query);
            $data = mysqli_fetch_array($result);
            $success_message = "Profil berhasil diperbarui!";
            // Redirect ke halaman profil setelah update sukses
            // header('Location: profile.php');
            // exit;
        } else {
            $errors[] = "Terjadi kesalahan saat memperbarui profil: " . mysqli_error($conn);
        }
    }
}

// Tentukan path foto profil untuk ditampilkan di form
$current_foto_profil_path = 'img/' . ($data['foto_profil'] ?? 'default.png');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profil - GitarnyaUMKM</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Variabel CSS dari keranjang.php */
    :root {
        --primary-color: #3a0ca3;
        --secondary-color: #f72585;
        --accent-color: #4cc9f0;
        --light-color: #f8f9fa;
        --dark-color: #212529;
    }

    /* Reset & base */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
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

    /* Header Styles (dari keranjang.php) */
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
        display: none; /* Sembunyikan di desktop */
        cursor: pointer;
    }
    .nav-links img {
        width: 30px;
        height: 30px;
        object-fit: cover;
    }
    .nav-links li:last-child img { /* Untuk profil */
        width: 35px;
        height: 35px;
        border-radius: 50%;
    }

    /* Main Content Styling (disesuaikan dari cart-section) */
    .edit-profile-section {
        padding-top: 120px; /* Sesuaikan dengan tinggi header */
        padding-bottom: 80px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 100px);
        display: flex; /* Untuk centering card */
        justify-content: center; /* Untuk centering card */
        align-items: flex-start; /* Untuk centering card */
    }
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

    /* Card Styling (disesuaikan) */
    .card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        overflow: hidden;
        width: 100%;
        max-width: 500px; /* Batasi lebar card */
        margin-top: 20px; /* Sedikit jarak dari section-title */
    }
    .card-header {
        background: var(--primary-color);
        color: white;
        padding: 15px 20px;
        font-size: 1.5rem;
        font-weight: 600;
        border-bottom: none; /* Hapus border bawaan bootstrap */
    }
    .card-body {
        padding: 30px;
    }
    .form-label {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 8px;
        display: block;
    }
    input.form-control,
    textarea.form-control {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px 15px;
        font-size: 1rem;
        transition: border-color 0.3s;
        font-family: inherit;
        resize: vertical;
    }
    input.form-control:focus,
    textarea.form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(58, 12, 163, 0.25);
        outline: none;
    }
    .alert {
        border-radius: 8px;
        font-size: 0.9rem;
        padding: 12px 20px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }

    /* Buttons (dari keranjang.php) */
    .btn {
        display: inline-block;
        padding: 10px 24px;
        border-radius: 30px; /* Menyesuaikan dengan cta-button di index2.php */
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        border: 2px solid; /* Tambahkan border untuk konsistensi */
        transition: all 0.3s ease;
        text-decoration: none;
        user-select: none;
    }
    .btn-primary {
        background-color: var(--primary-color);
        color: #fff;
        border-color: var(--primary-color);
        box-shadow: 0 4px 8px rgba(58,12,163,0.4);
    }
    .btn-primary:hover {
        background-color: transparent;
        color: var(--primary-color);
        box-shadow: none;
    }
    .btn-secondary {
        background-color: #6c757d;
        color: #fff;
        border-color: #6c757d;
        box-shadow: 0 4px 8px rgba(108,117,125,0.4);
    }
    .btn-secondary:hover {
        background-color: transparent;
        color: #6c757d;
        box-shadow: none;
    }

    /* Foto Profil Preview */
    .profile-pic-preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid var(--primary-color);
        margin-bottom: 15px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    /* Footer Styles (dari keranjang.php) */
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

    /* Responsive (dari keranjang.php) */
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
        .edit-profile-section {
            padding-top: 100px;
            align-items: flex-start; /* Kembali ke atas untuk mobile */
        }
        .section-title h2 {
            font-size: 30px;
        }
        .card {
            margin-top: 0; /* Hapus margin-top di mobile */
            border-radius: 0; /* Hapus border-radius di mobile untuk full width */
            box-shadow: none; /* Hapus shadow di mobile */
        }
        .card-body {
            padding: 20px;
        }
    }
  </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <a href="index2.php" class="logo">🎸Gitarnya<span>UMKM</span></a>
                <div class="menu-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </div>
                <ul class="nav-links">
                    <li><a href="index2.php#home">Beranda</a></li>
                    <li><a href="index2.php#products">Produk</a></li>
                    <li><a href="index2.php#about">Tentang Kami</a></li>
                    <li><a href="index2.php#contact">Kontak</a></li>
                    <li>
                        <a href="keranjang.php" style="display:flex;align-items:center;">
                            <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png"
                                 alt="Keranjang"
                                 style="width:30px;height:30px;object-fit:cover;">
                        </a>
                    </li>
                    <li>
                        <a href="profile.php" style="display:flex;align-items:center;">
                            <?php
                            // Ambil data user lagi untuk header agar foto profil terbaru muncul
                            $header_query = "SELECT foto_profil FROM users WHERE id='{$_SESSION['id_user']}'";
                            $header_result = mysqli_query($conn, $header_query);
                            $header_data = mysqli_fetch_array($header_result);
                            $header_foto_profil_path = 'img/' . ($header_data['foto_profil'] ?? 'default.png');
                            ?>
                            <img src="<?= $header_foto_profil_path ?>"
                                 alt="Foto Profil"
                                 style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="edit-profile-section">
        <div class="container">
            <div class="section-title">
                <h2>Edit Profil Anda</h2>
            </div>
            <div class="card shadow-lg">
                <div class="card-header">
                    <h4>Informasi Profil</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                      <div class="alert alert-danger">
                        <ul class="mb-0">
                          <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                          <?php endforeach; ?>
                        </ul>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($success_message)): ?>
                      <div class="alert alert-success">
                        <?= htmlspecialchars($success_message) ?>
                      </div>
                    <?php endif; ?>
                    <form method="post" action="" enctype="multipart/form-data">
                      <div class="text-center">
                          <img src="<?= $current_foto_profil_path ?>" alt="Foto Profil Saat Ini" class="profile-pic-preview">
                      </div>
                      <label for="foto_profil" class="form-label">Ganti Foto Profil</label>
                      <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*" />
                      <small class="text-muted">Maksimal 2MB (JPG, JPEG, PNG, GIF)</small>

                      <label for="username" class="form-label" style="margin-top: 15px;">Username</label>
                      <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($data['username']) ?>" required />

                      <label for="email" class="form-label" style="margin-top: 15px;">Email</label>
                      <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required />

                      <label for="alamat" class="form-label" style="margin-top: 15px;">Alamat</label>
                      <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($data['alamat']) ?></textarea>
                      
                      <label for="hp" class="form-label" style="margin-top: 15px;">No. HP</label>
                      <input type="text" class="form-control" id="hp" name="hp" value="<?= htmlspecialchars($data['hp'] ?? '') ?>" />

                      <div class="d-flex justify-content-between" style="margin-top: 30px;">
                        <a href="profile.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                      </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (dari keranjang.php) -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>GitarnyaUMKM</h3>
                    <p>Platform terbaik untuk menemukan gitar berkualitas dari UMKM lokal.</p>
                </div>
                <div class="footer-column">
                    <h3>Tautan Cepat</h3>
                    <ul>
                        <li><a href="index2.php#home">Beranda</a></li>
                        <li><a href="index2.php#products">Produk</a></li>
                        <li><a href="index2.php#about">Tentang Kami</a></li>
                        <li><a href="index2.php#contact">Kontak</a></li>
                        <li><a href="keranjang.php">Keranjang</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Ikuti Kami</h3>
                    <div class="social-links">
                        <a href="#"><!-- SVG for Facebook --></a>
                        <a href="#"><!-- SVG for Twitter --></a>
                        <a href="#"><!-- SVG for Instagram --></a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2023 GitarnyaUMKM. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        // JavaScript untuk toggle menu responsive (dari keranjang.php)
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    </script>
</body>
</html>
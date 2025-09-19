    <?php
        include 'koneksi.php';
    session_start();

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


    $id = $_GET['id'];

    $tampil = mysqli_query($conn, "SELECT * FROM tb_produk where id='$id'");
    if (mysqli_num_rows($tampil) > 0) {
        while ($data = mysqli_fetch_array($tampil)) {
            $nama = $data['nama'];
            $harga = $data['harga'];
            $foto = $data['foto'];
            $deskripsi = $data['deskripsi'];
            $stok = $data['stok'];
        }
    }

    // Jika data tidak ditemukan
    if (!$tampil || mysqli_num_rows($tampil) == 0) {
        echo "<h2>Produk tidak ditemukan.</h2>";
        exit;
    }

    $data = mysqli_fetch_assoc($tampil);
    ?>

   <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk <?= $data['nama'] ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
    --primary-color: #3a0ca3;
    --secondary-color: #f72585;
    --accent-color: #4cc9f0;
    --light-color: #f8f9fa;
    --dark-color: #212529;
}

/* RESET */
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

/* NAVBAR */
header {
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: fixed;
    width: 100%;
    z-index: 1000;
    top: 0;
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

/* Responsive Nav (mobile) */
@media (max-width: 768px) {
    nav {
        flex-direction: column;
        align-items: flex-start;
    }

    .nav-links {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
    }

    .nav-links li {
        margin: 10px 0;
    }
}


        .product-detail {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: flex-start;
            margin-top: 60px;
        }

        .product-image {
            flex: 1;
            min-width: 300px;
        }

        .product-image img {
            width: 100%;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .product-info {
            flex: 1;
            min-width: 280px;
        }

        .product-info h1 {
            font-size: 32px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 24px;
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .product-description {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #555;
        }

        .add-to-cart-form {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .add-to-cart-form input[type="number"] {
            width: 80px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        .add-to-cart-form input[type="submit"] {
            background-color: var(--primary-color);
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid var(--primary-color);
        }

        .add-to-cart-form input[type="submit"]:hover {
            background-color: transparent;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .product-detail {
                flex-direction: column;
            }

            .product-info {
                text-align: center;
            }

            .add-to-cart-form {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<!-- ================= NAVBAR (copy dari index) ================ -->
<header>
    <div class="container">
        <nav>
            <a href="index2.php" class="logo">🎸Gitarnya<span>UMKM</span></a>
            <ul class="nav-links">
                <li><a href="index2.php#home">Beranda</a></li>
                <li><a href="index2.php#products">Produk</a></li>
                <li><a href="index2.php#about">Tentang Kami</a></li>
                <li><a href="index2.php#contact">Kontak</a></li>
                <li>
                    <a href="keranjang.php" style="display:flex;align-items:center;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png" alt="Keranjang" style="width:30px;height:30px;">
                    </a>
                </li>
                <li>
                    <a href="profile.php" style="display:flex;align-items:center;">
                        <img src="<?= $header_foto_profil_path ?>" alt="Foto Profil" style="width:35px;height:35px;border-radius:50%;">
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>

<!-- =================== KONTEN DETAIL PRODUK =================== -->


    <!-- Breadcrumb -->
    <div class="container" style="margin-top: 30px;">
        <p style="font-size: 14px; color: #666;">
            <a href="index2.php" style="color: var(--primary-color); text-decoration: none;">Beranda</a> &raquo; 
            <span>Detail Produk</span>
        </p>
    </div>

    <!-- Detail Produk -->
    <div class="container">
        <div class="product-detail">
            <div class="product-image">
                <img src="img/<?= $foto ?>" alt="<?= htmlspecialchars($nama) ?>">
            </div>
            <div class="product-info">
                <h1><?= htmlspecialchars($nama) ?></h1>
                <div class="product-price">Rp <?= number_format($harga, 0, ',', '.') ?></div>
                <div class="product-description"><strong>Stok:</strong> <?= nl2br(htmlspecialchars($stok)) ?></div>
                <div class="product-description"><?= nl2br(htmlspecialchars($deskripsi)) ?></div>

                <form method="post" action="keranjang.php?id=<?= $id ?>" class="add-to-cart-form">
                    <input type="number" name="jumlah" value="1" min="1">
                    <input type="hidden" name="hidden_nama" value="<?= $nama ?>">
                    <input type="hidden" name="hidden_harga" value="<?= $harga ?>">
                    <input type="hidden" name="hidden_foto" value="<?= $foto ?>">
                    <input type="submit" name="add" value="Tambah ke Keranjang">
                </form>
            </div>
        </div>
    </div>

</body>
</html>
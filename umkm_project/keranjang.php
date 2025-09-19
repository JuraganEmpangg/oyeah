<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header('location:login.php');
}


$conn = mysqli_connect("localhost", "root", "", "db_toko");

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

$id_user = $_SESSION['id_user'];

if (isset($_POST['add'])) {
    $id_produk = $_GET["id"];

    if (isset($_SESSION["cart"] [$id_produk])) {
        $_SESSION["cart"] [$id_produk] ['jumlah'] += $_POST["jumlah"];
    } else {
        $_SESSION["cart"] [$id_produk] = array(    
            'id' => $id_produk,
            'nama' => $_POST["hidden_nama"],
            'harga' => $_POST["hidden_harga"],
            'foto' => $_POST["hidden_foto"],
            'jumlah' => $_POST["jumlah"]
        );
    }

    echo '<script>window.location="keranjang.php"</script>';
}

if (isset($_GET["aksi"])) {
    if ($_GET["aksi"] == "hapus") {
        $id_produk = $_GET["id"];
        if (isset($_SESSION["cart"] [$id_produk])) {
            unset($_SESSION["cart"] [$id_produk]);
            echo '<script>alert("Produk berhasil dihapus.")</script>';
            echo '<script>window.location="keranjang.php"</script>';
        }
    } elseif ($_GET["aksi"] == "beli") {

        $total = 0;
        foreach ($_SESSION["cart"] as $value) {
            $total += ($value["jumlah"] * $value["harga"]);
        }

        $query = mysqli_query(
            $conn,
            "INSERT INTO tb_transaksi(tanggal, id_pelanggan, total_harga)
            VALUES ('". date("Y-m-d") . "', '$id_user', '$total')"
          )
            or die("Error insert transaksi: " . mysqli_error($conn));
            $id_transaksi = mysqli_insert_id($conn);

        foreach ($_SESSION["cart"] as $value) {
            $id_produk = $value['id'];
            $jumlah = $value['jumlah'];
            $sql = "INSERT INTO tb_detail(id_transaksi, id_produk, jumlah)
                        VALUES ('$id_transaksi', '$id_produk', '$jumlah')";
            mysqli_query($conn, $sql);
        }

        // Simpan detail produk
        unset($_SESSION["cart"]);
        echo "<script>window.location='cetak.php?id=" . $id_transaksi . "'</script>";
        exit; 
    }
}

// // Handle remove item from cart
// if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
//     $id_produk_hapus = $_GET['id'];
//     if (isset($_SESSION['cart'][$id_produk_hapus])) {
//         unset($_SESSION['cart'][$id_produk_hapus]);
//     }
//     echo '<script>window.location="keranjang.php"</script>';
// }

// // Handle checkout (beli)
// if (isset($_GET['aksi']) && $_GET['aksi'] == 'beli') {
//     if (!empty($_SESSION['cart'])) {
//         // Logic untuk proses pembelian, misalnya menyimpan ke database, mengurangi stok, dll.
//         // Untuk contoh ini, kita hanya akan mengosongkan keranjang dan memberikan pesan sukses.
//         unset($_SESSION['cart']);
//         echo '<script>alert("Pembelian berhasil! Terima kasih telah berbelanja."); window.location="index2.php";</script>';
//     } else {
//         echo '<script>alert("Keranjang Anda kosong."); window.location="keranjang.php";</script>';
//     }
// }

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - GitarnyaUMKM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Variabel CSS dari index2.php */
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
            max-width: 1200px; /* Menyesuaikan dengan index2.php */
            margin: 0 auto; /* Menyesuaikan dengan index2.php */
            padding: 0 20px; /* Menyesuaikan dengan index2.php */
        }

        /* Header Styles (Menyesuaikan dengan index2.php) */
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
        /* Tambahan untuk ikon keranjang dan profil */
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

        /* Main Content Styling */
        .cart-section {
            padding-top: 120px; /* Sesuaikan dengan tinggi header */
            padding-bottom: 80px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: calc(100vh - 100px); /* Agar footer tidak terlalu naik jika konten sedikit */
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

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        thead tr {
            background: var(--primary-color); /* Menggunakan primary-color */
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
        }
        thead th {
            padding: 15px 12px;
            text-align: center;
            vertical-align: middle;
        }
        tbody tr {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        tbody tr td {
            padding: 15px 12px;
            vertical-align: middle;
            text-align: center;
            font-size: 0.95rem;
        }
        tbody tr td:first-child {
            width: 50px;
            font-weight: 600;
        }
        .produk-info {
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: left;
        }
        .produk-info img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .produk-nama {
            font-weight: 600;
            color: var(--dark-color); /* Menyesuaikan dengan dark-color */
        }
        .harga, .subtotal {
            color: var(--secondary-color); /* Menggunakan secondary-color */
            font-weight: 600;
        }
        .jumlah {
            font-weight: 500;
            font-size: 1rem;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
            text-decoration: none;
            user-select: none;
        }
        .btn-hapus {
            background-color: #e74c3c; /* Tetap merah untuk hapus */
            color: #fff;
        }
        .btn-hapus:hover {
            background-color: #c0392b;
        }
        .btn-beli {
            background-color: var(--primary-color); /* Menggunakan primary-color */
            color: #fff;
            float: right;
            padding: 10px 24px;
            font-size: 1rem;
            margin-top: 10px;
            border-radius: 30px; /* Menyesuaikan dengan cta-button di index2.php */
            box-shadow: 0 4px 8px rgba(58,12,163,0.4); /* Shadow sesuai primary-color */
            border: 2px solid var(--primary-color); /* Border sesuai primary-color */
            transition: all 0.3s;
        }
        .btn-beli:hover {
            background-color: transparent;
            color: var(--primary-color);
            box-shadow: none; /* Hapus shadow saat hover */
        }

        /* Grand total row */
        tfoot tr td {
            font-weight: 700;
            font-size: 1.1rem;
            padding: 15px 12px;
            text-align: right;
            color: var(--dark-color); /* Menyesuaikan dengan dark-color */
        }
        tfoot tr td.total-label {
            text-align: left;
            font-size: 1.2rem;
            color: var(--primary-color); /* Menyesuaikan dengan primary-color */
        }

        /* Empty Cart Message */
        .empty-cart-message {
            text-align:center;
            font-size:1.2rem;
            margin-top: 40px;
            color: #777;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        /* Footer Styles (Menyesuaikan dengan index2.php) */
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

        /* Responsive (Menyesuaikan dengan index2.php) */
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
            .cart-section {
                padding-top: 100px;
            }
            .section-title h2 {
                font-size: 30px;
            }

            /* Table Responsive for smaller screens */
            table, thead, tbody, tfoot, tr, th, td {
                display: block;
            }
            thead tr {
                display: none;
            }
            tbody tr {
                margin-bottom: 20px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                border-radius: 10px;
                padding: 15px;
            }
            tbody tr td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                font-size: 0.9rem;
            }
            tbody tr td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 10px;
                font-weight: 600;
                text-align: left;
                color: #555;
            }
            tfoot tr td {
                text-align: right;
                padding-left: 0;
            }
            .btn-beli {
                float: none;
                width: 100%;
                text-align: center;
                margin-top: 20px;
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
                            <img src="<?= $header_foto_profil_path ?>"
                                 alt="Foto Profil"
                                 style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="cart-section">
        <div class="container">
            <div class="section-title">
                <h2>Keranjang Belanja Anda</h2>
            </div>
            <form method="post">
                <?php if (!empty($_SESSION["cart"])) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        $no = 1;
                        foreach ($_SESSION["cart"] as $key => $value) {
                            $subtotal = $value["jumlah"] * $value["harga"];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td data-label="No"><?= $no++; ?></td>
                            <td data-label="Produk">
                                <div class="produk-info">
                                    <img src="img/<?= htmlspecialchars($value["foto"]) ?>" alt="<?= htmlspecialchars($value["nama"]) ?>" />
                                    <div class="produk-nama"><?= htmlspecialchars($value["nama"]) ?></div>
                                </div>
                            </td>
                            <td data-label="Jumlah" class="jumlah"><?= (int)$value["jumlah"] ?></td>
                            <td data-label="Harga" class="harga">Rp <?= number_format($value["harga"], 0, ',', '.') ?></td>
                            <td data-label="Subtotal" class="subtotal">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td data-label="Aksi">
                                <a href="keranjang.php?aksi=hapus&id=<?= urlencode($value["id"]) ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus produk ini dari keranjang?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="total-label">Grand Total</td>
                            <td class="subtotal">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td>
                                <a href="keranjang.php?aksi=beli" class="btn btn-beli">Beli Sekarang</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                <?php } else { ?>
                    <p class="empty-cart-message">Belum Ada Produk di Keranjang</p>
                <?php } ?>
            </form>
        </div>
    </section>

    <script>
        // JavaScript untuk toggle menu responsive (dari index2.php)
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    </script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header('location:login.php');
    exit;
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

$id_transaksi = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_transaksi == 0) {
    echo "<script>alert('ID Transaksi tidak valid.'); window.location='index2.php';</script>";
    exit;
}

// Ambil data transaksi
$query_transaksi = "SELECT t.*, u.username FROM tb_transaksi t JOIN users u ON t.id_pelanggan = u.id WHERE t.id_transaksi = $id_transaksi";
$result_transaksi = mysqli_query($conn, $query_transaksi);
$transaksi = mysqli_fetch_assoc($result_transaksi);

if (!$transaksi) {
    echo "<script>alert('Transaksi tidak ditemukan.'); window.location='index2.php';</script>";
    exit;
}

// Ambil detail produk dalam transaksi
$query_detail = "SELECT td.jumlah, p.nama, p.harga, p.foto FROM tb_detail td JOIN tb_produk p ON td.id_produk = p.id WHERE td.id_transaksi = $id_transaksi";
$result_detail = mysqli_query($conn, $query_detail);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Transaksi #<?= $transaksi['id_transaksi'] ?> - GitarnyaUMKM</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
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
            display: none;
            cursor: pointer;
        }
        .nav-links img {
            width: 30px;
            height: 30px;
            object-fit: cover;
        }
        .nav-links li:last-child img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
        }

        /* Main Content Styling */
        .invoice-section {
            padding-top: 120px;
            padding-bottom: 80px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: calc(100vh - 100px);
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

        /* Invoice Details */
        .invoice-details {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .invoice-details p {
            margin-bottom: 10px;
            font-size: 1.1rem;
            color: #555;
        }
        .invoice-details p strong {
            color: var(--dark-color);
            min-width: 120px;
            display: inline-block;
        }

        /* Table Styling */
        .invoice-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .invoice-table thead tr {
            background: var(--primary-color);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .invoice-table thead th {
            padding: 15px 12px;
            text-align: center;
            vertical-align: middle;
        }
        .invoice-table tbody tr {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .invoice-table tbody tr td {
            padding: 15px 12px;
            vertical-align: middle;
            text-align: center;
            font-size: 0.95rem;
        }
        .invoice-table tbody tr td:first-child {
            width: 50px;
            font-weight: 600;
        }
        .invoice-table .produk-info {
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: left;
        }
        .invoice-table .produk-info img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .invoice-table .produk-nama {
            font-weight: 600;
            color: var(--dark-color);
        }
        .invoice-table .harga, .invoice-table .subtotal {
            color: var(--secondary-color);
            font-weight: 600;
        }
        .invoice-table .jumlah {
            font-weight: 500;
            font-size: 1rem;
        }

        /* Grand total row */
        .invoice-table tfoot tr td {
            font-weight: 700;
            font-size: 1.1rem;
            padding: 15px 12px;
            text-align: right;
            color: var(--dark-color);
        }
        .invoice-table tfoot tr td.total-label {
            text-align: left;
            font-size: 1.2rem;
            color: var(--primary-color);
        }

        /* Print Button */
        .print-button-container {
            text-align: center;
            margin-top: 40px;
        }
        .btn-print {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            border: 2px solid var(--primary-color);
            text-decoration: none;
            display: inline-block;
        }
        .btn-print:hover {
            background-color: transparent;
            color: var(--primary-color);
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
            .invoice-section {
                padding-top: 100px;
            }
            .section-title h2 {
                font-size: 30px;
            }

            /* Table Responsive for smaller screens */
            .invoice-table, .invoice-table thead, .invoice-table tbody, .invoice-table tfoot, .invoice-table tr, .invoice-table th, .invoice-table td {
                display: block;
            }
            .invoice-table thead tr {
                display: none;
            }
            .invoice-table tbody tr {
                margin-bottom: 20px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                border-radius: 10px;
                padding: 15px;
            }
            .invoice-table tbody tr td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                font-size: 0.9rem;
            }
            .invoice-table tbody tr td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 10px;
                font-weight: 600;
                text-align: left;
                color: #555;
            }
            .invoice-table tfoot tr td {
                text-align: right;
                padding-left: 0;
            }
            .invoice-details p {
                font-size: 1rem;
            }
            .invoice-details p strong {
                min-width: 90px;
            }
        }

        /* Print Styles */
        @media print {
            header, footer, .print-button-container {
                display: none;
            }
            body {
                background-color: #fff;
                color: #000;
            }
            .invoice-section {
                padding-top: 20px;
                background: none;
            }
            .container {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
            }
            .invoice-details, .invoice-table {
                box-shadow: none;
                border: 1px solid #eee;
                margin-bottom: 20px;
            }
            .invoice-table thead tr {
                background: #eee;
                color: #000;
            }
            .invoice-table tbody tr {
                box-shadow: none;
                border-bottom: 1px solid #eee;
                border-radius: 0;
            }
            .invoice-table tbody tr:last-child {
                border-bottom: none;
            }
            .invoice-table tbody tr td {
                padding: 8px 12px;
            }
            .invoice-table .produk-info img {
                width: 40px;
                height: 40px;
            }
            .invoice-table .produk-nama {
                font-size: 0.9rem;
            }
            .invoice-table .harga, .invoice-table .subtotal {
                color: #000;
            }
            .invoice-table tfoot tr td {
                border-top: 2px solid #000;
                padding-top: 15px;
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

    <section class="invoice-section">
        <div class="container">
            <div class="section-title">
                <h2>Detail Transaksi</h2>
            </div>

            <div class="invoice-details">
                <p><strong>ID Transaksi:</strong> #<?= htmlspecialchars($transaksi['id_transaksi']) ?></p>
                <p><strong>Tanggal:</strong> <?= htmlspecialchars(date('d F Y', strtotime($transaksi['tanggal']))) ?></p>
                <p><strong>Pelanggan:</strong> <?= htmlspecialchars($transaksi['username']) ?></p>
                <p><strong>Total Pembayaran:</strong> Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></p>
            </div>

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $grand_total_produk = 0; // Untuk menghitung total dari produk yang ditampilkan
                    while ($detail = mysqli_fetch_assoc($result_detail)) {
                        $subtotal_produk = $detail['jumlah'] * $detail['harga'];
                        $grand_total_produk += $subtotal_produk;
                    ?>
                    <tr>
                        <td data-label="No"><?= $no++; ?></td>
                        <td data-label="Produk">
                            <div class="produk-info">
                                <img src="img/<?= htmlspecialchars($detail['foto']) ?>" alt="<?= htmlspecialchars($detail['nama']) ?>" />
                                <div class="produk-nama"><?= htmlspecialchars($detail['nama']) ?></div>
                            </div>
                        </td>
                        <td data-label="Harga Satuan" class="harga">Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                        <td data-label="Jumlah" class="jumlah"><?= (int)$detail['jumlah'] ?></td>
                        <td data-label="Subtotal" class="subtotal">Rp <?= number_format($subtotal_produk, 0, ',', '.') ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="total-label">Grand Total</td>
                        <td class="subtotal">Rp <?= number_format($grand_total_produk, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>

            <div class="print-button-container">
                <button onclick="window.print()" class="btn-print">Cetak Invoice</button>
            </div>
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
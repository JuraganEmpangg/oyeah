<?php
include 'koneksi.php'; // Pastikan koneksi.php sudah benar

$id_transaksi = $_GET['id_transaksi'] ?? 0;

if ($id_transaksi == 0) {
    echo "<div class='alert alert-danger'>ID Transaksi tidak ditemukan.</div>";
    echo "<a href='dashboard.php?page=transaksi' class='btn btn-primary'>Kembali ke Daftar Transaksi</a>";
    exit;
}

// Ambil data transaksi utama
$query_transaksi_utama = "SELECT t.*, p.username, p.email, p.alamat, p.hp 
                          FROM tb_transaksi t 
                          JOIN users p ON t.id_pelanggan = p.id
                          WHERE t.id_transaksi = '$id_transaksi'";
$result_transaksi_utama = mysqli_query($conn, $query_transaksi_utama);
$data_transaksi_utama = mysqli_fetch_array($result_transaksi_utama);

if (!$data_transaksi_utama) {
    echo "<div class='alert alert-danger'>Data transaksi tidak ditemukan.</div>";
    echo "<a href='dashboard.php?page=transaksi' class='btn btn-primary'>Kembali ke Daftar Transaksi</a>";
    exit;
}
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detail Transaksi #<?= $data_transaksi_utama['id_transaksi'] ?></h1>
</div>

<div class="row">
    <div class="col-md-6">
        <h4>Informasi Transaksi</h4>
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>ID Transaksi:</strong> <?= $data_transaksi_utama['id_transaksi'] ?></li>
            <li class="list-group-item"><strong>Tanggal:</strong> <?= $data_transaksi_utama['tanggal'] ?></li>
            <li class="list-group-item"><strong>Total Harga:</strong> Rp <?= number_format($data_transaksi_utama['total_harga'], 0, ',', '.') ?></li>
            <!-- <li class="list-group-item"><strong>Status:</strong> <?= $data_transaksi_utama['status_transaksi'] ?></li> -->
        </ul>
    </div>
    <div class="col-md-6">
        <h4>Informasi Pelanggan</h4>
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Nama:</strong> <?= $data_transaksi_utama['username'] ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= $data_transaksi_utama['email'] ?></li>
            <li class="list-group-item"><strong>Telepon:</strong> <?= $data_transaksi_utama['hp'] ?></li>
            <li class="list-group-item"><strong>Alamat:</strong> <?= $data_transaksi_utama['alamat'] ?></li>
        </ul>
    </div>
</div>

<h4 class="mt-4">Produk yang Dibeli</h4>
<div class="table-responsive small">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Produk</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Harga Satuan</th>
                <th scope="col">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no_detail = 1;
            $query_detail = "SELECT dt.*, p.* 
                            FROM tb_detail dt 
                            JOIN tb_produk p ON dt.id_produk = p.id 
                            WHERE dt.id_transaksi = '$id_transaksi'";
            $result_detail = mysqli_query($conn, $query_detail);
            $grand_subtotal = 0;

            if (mysqli_num_rows($result_detail) > 0) {
                while($data_detail = mysqli_fetch_array($result_detail)) {
                    $subtotal = $data_detail['jumlah'] * $data_detail['harga'];
                    $grand_subtotal += $subtotal;
            ?>
            <tr>
                <td><?= $no_detail++ ?></td>
                <td><?= $data_detail['nama'] ?></td>
                <td><?= $data_detail['jumlah'] ?></td>
                <td>Rp <?= number_format($data_detail['harga'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>Tidak ada detail produk untuk transaksi ini.</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total Keseluruhan:</th>
                <th>Rp <?= number_format($grand_subtotal, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>
</div>
<a href="dashboard.php?page=transaksi" class="btn btn-secondary mt-3">Kembali ke Daftar Transaksi</a>
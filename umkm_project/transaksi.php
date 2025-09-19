<?php
include 'koneksi.php'; // Pastikan koneksi.php sudah benar
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Daftar Transaksi</h1>
</div>

<div class="table-responsive small">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">ID Transaksi</th>
                <th scope="col">Pelanggan</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Total Harga</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query_transaksi = "SELECT t.*, p.username FROM tb_transaksi t JOIN users p ON t.id_pelanggan = p.id ORDER BY t.tanggal DESC";
            $result_transaksi = mysqli_query($conn, $query_transaksi);

            if (mysqli_num_rows($result_transaksi) > 0) {
                while($data_transaksi = mysqli_fetch_array($result_transaksi)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data_transaksi['id_transaksi'] ?></td>
                <td><?= $data_transaksi['username'] ?></td>
                <td><?= $data_transaksi['tanggal'] ?></td>
                <td>Rp <?= number_format($data_transaksi['total_harga'], 0, ',', '.') ?></td>
                <!-- <td><?= $data_transaksi['status_transaksi'] ?></td> -->
                <td>
                    <a href="dashboard.php?page=detail_transaksi&id_transaksi=<?= $data_transaksi['id_transaksi'] ?>" class="btn btn-sm btn-info text-white">Detail</a>
                    <!-- Tambahkan aksi lain jika diperlukan, misal edit status -->
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Tidak ada data transaksi.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
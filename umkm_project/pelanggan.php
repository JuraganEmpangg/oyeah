<?php
include 'koneksi.php'; // Pastikan koneksi.php sudah benar
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Pelanggan</h1>
</div>

<div class="table-responsive small">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">ID Pelanggan</th>
                <th scope="col">Nama</th>
                <th scope="col">Email</th>
                <th scope="col">Telepon</th>
                <th scope="col">Alamat</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query_pelanggan = "SELECT * FROM users ORDER BY username ASC";
            $result_pelanggan = mysqli_query($conn, $query_pelanggan);

            if (mysqli_num_rows($result_pelanggan) > 0) {
                while($data_pelanggan = mysqli_fetch_array($result_pelanggan)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data_pelanggan['id'] ?></td>
                <td><?= $data_pelanggan['username'] ?></td>
                <td><?= $data_pelanggan['email'] ?></td>
                <td><?= $data_pelanggan['hp'] ?></td>
                <td><?= $data_pelanggan['alamat'] ?></td>
                <td>
                    <a href="#" class="btn btn-sm btn-info text-white">Lihat</a>
                    <!-- Tombol Reset Password baru -->
                    <a href="dashboard.php?page=pelanggan&aksi=reset_password&id=<?= $data_pelanggan['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin mereset password pelanggan ini? Password akan diatur ulang menjadi \'password123\'.')">Reset Password</a>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Tidak ada data pelanggan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

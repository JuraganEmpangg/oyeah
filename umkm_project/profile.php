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


// Tentukan path foto profil
$foto_profil_path = 'img/' . ($data['foto_profil'] ?? 'default.png'); // Menggunakan default.png jika tidak ada


// Ambil riwayat transaksi
// $transaksi = mysqli_query($conn, "SELECT * FROM transaksi WHERE user_id='{$_SESSION['id_user']}' ORDER BY tanggal DESC");

// Hitung ringkasan
// $total_transaksi = mysqli_num_rows($transaksi);
// $total_belanja = 0;
// mysqli_data_seek($transaksi, 0); // reset pointer
// while($row = mysqli_fetch_assoc($transaksi)) {
//     $total_belanja += $row['total_harga'];
// }
// mysqli_data_seek($transaksi, 0); // reset pointer lagi untuk loop tabel
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .card-header {
      background: #3a0ca3;
      color: white;
    }
    .btn-primary {
      background: #3a0ca3;
      border: none;
    }
    .btn-primary:hover {
      background: #f72585;
    }
    .btn-warning, .btn-danger {
      border-radius: 8px;
    }
    table thead {
      background: #3a0ca3;
      color: white;
    }
    .profile-pic {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #3a0ca3;
    }
  </style>
</head>
<body>


  <div class="container mt-5">

<!-- Selamat Datang -->
    <div class="text-center mb-4">
      <img src="<?= $foto_profil_path ?>" alt="Foto Profil <?= htmlspecialchars($data['username']) ?>" class="profile-pic mb-3">
      <h2>Selamat Datang, <span class="text-primary"><?= htmlspecialchars($data['username']) ?></span>!</h2>
      <p class="text-muted">Senang melihatmu kembali 😊</p>
    </div>

    <!-- Detail Profil -->
    <div class="card shadow-lg mb-4">
      <div class="card-header">
        <h4>Profil Saya</h4>
      </div>
      <div class="card-body">
        <p><strong>Nama:</strong> <?= $data['username'] ?></p>
        <p><strong>Email:</strong> <?= $data['email'] ?></p>
        <p><strong>Alamat:</strong> <?= $data['alamat'] ?></p>
        <p><strong>No. HP:</strong> <?= $data['hp'] ?? '-' ?></p>
        <p><strong>Tanggal Bergabung:</strong> <?= date("d-m-Y", strtotime($data['created_at'] ?? date('Y-m-d'))) ?></p>
        <a href="edit_profile.php" class="btn btn-warning">Edit Profil</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>

    <!-- Ringkasan -->
    <div class="row text-center mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <h5>Total Transaksi</h5>
          <!-- <h3 class="text-primary"><?= $total_transaksi ?></h3> -->
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <h5>Total Belanja</h5>
          <!-- <h3 class="text-success">Rp <?= number_format($total_belanja,0,',','.') ?></h3> -->
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <h5>Status Akun</h5>
          <h3><span class="badge bg-success">Aktif</span></h3>
        </div>
      </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="card shadow-lg">
      <div class="card-header">
        <h4>Riwayat Transaksi</h4>
      </div>
      <div class="card-body">
        <!-- <?php if ($total_transaksi > 0): ?> -->
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Produk</th>
                  <th>Jumlah</th>
                  <th>Total Harga</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no = 1;
                mysqli_data_seek($transaksi, 0);
                while($row = mysqli_fetch_assoc($transaksi)): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date("d-m-Y", strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['produk'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($row['total_harga'],0,',','.') ?></td>
                    <td>
                      <?php if($row['status'] == 'selesai'): ?>
                        <span class="badge bg-success">Selesai</span>
                      <?php elseif($row['status'] == 'pending'): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                      <?php else: ?>
                        <span class="badge bg-danger">Batal</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted">Belum ada transaksi.</p>
        <?php endif; ?>
      </div>
    </div>

  </div>
</body>
</html>

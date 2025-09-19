<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hp       = $_POST['hp'];
    $alamat   = $_POST['alamat'];

    if ($nama && $email && $username && $password) {
        $register = mysqli_query(
            $conn,
            "INSERT INTO users(nama,email,username,password,hp,alamat,role) 
            VALUES('$nama','$email','$username','$password','$hp','$alamat','user')"
        );
        if ($register) {
            header('Location: login.php');
        } else {
            $error = "Gagal registrasi, coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - GitarnyaUMKM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: url('gitar-bg.jpg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(58,12,163,0.9);
            padding: 15px 40px;
            color: #fff;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }
        .auth-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: linear-gradient(135deg, rgba(58,12,163,0.8), rgba(247,37,133,0.7));
        }
        .auth-container {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 400px;
        }
        h2 {
            text-align: center;
            color: #3a0ca3;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 30px;
            font-size: 14px;
            outline: none;
        }
        textarea {
            border-radius: 15px;
        }
        button {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            border: none;
            background: #3a0ca3;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #f72585;
        }
        .link {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }
        .link a {
            color: #f72585;
            text-decoration: none;
        }
        .error {
            color: red;
            margin: 10px 0;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>🎸 GitarnyaUMKM</div>
        <div>
            <a href="index2.php">Home</a>
            <a href="login.php">Login</a>
        </div>
    </div>

    <div class="auth-wrapper">
        <div class="auth-container">
            <h2>Registrasi Akun</h2>
            <?php if (isset($error)) { echo "<div class='error'>$error</div>"; } ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="text" name="hp" placeholder="No. HP" required>
                <textarea name="alamat" placeholder="Alamat Lengkap" required></textarea>
                <input type="file" name="foto_profile" accept="image/*" >
                <button type="submit" name="register">Daftar</button>
            </form>
            <div class="link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>
</body>
</html>

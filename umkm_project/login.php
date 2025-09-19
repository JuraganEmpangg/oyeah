<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $login = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($login) > 0) {
        $data = mysqli_fetch_array($login);
        if ($data['role'] == "admin") {
            $_SESSION['admin'] = $username;
            header("Location: dashboard.php");
        } elseif ($data['role'] == "user") {
            $_SESSION['user'] = $data['username'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['id_user'] = $data['id'];
            header("Location: index2.php");
        }
    } else {
        echo "Username atau Password salah!";
        header("Location: login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - GitarnyaUMKM</title>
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
            width: 350px;
            text-align: center;
        }
        h2 {
            color: #3a0ca3;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 30px;
            outline: none;
            font-size: 14px;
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
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div> 🎸 GitarnyaUMKM</div>
        <div>
            <a href="index2.php">Home</a>
            <a href="register.php">Daftar</a>
        </div>
    </div>

    <div class="auth-wrapper">
        <div class="auth-container">
            <h2>Login</h2>
            <?php if (isset($error)) { echo "<div class='error'>$error</div>"; } ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit" name="login">Masuk</button>
            </form>
            <div class="link">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>

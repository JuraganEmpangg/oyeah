<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko";

$conn=mysqli_connect($host, $user, $pass, $db);

if ($conn->connect_error){
    echo "koneksi gagal.";
    die ('error');
}

?>
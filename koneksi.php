<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "sigma_jtik"; // sesuaikan dengan nama database kamu

$conn = mysqli_connect($host, $user, $password, $database);

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// optional: echo "Koneksi berhasil";

?>
<?php
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM admin 
WHERE email='$email' AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['id_admin'] = $data['id_admin'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    if($data['role'] == 'admin'){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: kaprodi/dashboard.php");
    }

}else{
    echo "Login gagal ❌";
}
?>
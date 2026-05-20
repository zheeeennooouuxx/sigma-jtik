<?php
include '../koneksi.php';

$token = $_POST['token'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];

if($password !== $confirm){
    die("Password tidak sama!");
}

// Bagian hash dimatikan, kita gunakan $password langsung
// $hash = password_hash($password, PASSWORD_DEFAULT); 

$query = mysqli_query($conn, "
    UPDATE admin 
    SET password = '$password', 
        reset_token = NULL,
        token_expired = NULL
    WHERE reset_token = '$token'
");

if($query){
    echo "<script>
            alert('Password berhasil diubah!');
            window.location.href = '../login.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal reset password: " . addslashes(mysqli_error($conn)) . "');
            window.history.back();
          </script>";
}
?>
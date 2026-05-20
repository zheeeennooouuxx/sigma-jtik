<?php 
session_start();
include '../../koneksi.php';

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Jalankan query hapus
    $hapus = mysqli_query($conn, "DELETE FROM pengumuman WHERE id_pengumuman = '$id'");

    if($hapus){
        // Jika berhasil, kirim status sukses
        header("Location: index.php?msg=hapus_oke");
    } else {
        // Jika gagal, kirim status gagal
        header("Location: index.php?msg=hapus_gagal");
    }
} else {
    header("Location: index.php");
}
exit;
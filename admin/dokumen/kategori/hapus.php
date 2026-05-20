<?php 
session_start();
include '../../../koneksi.php';

$id = $_GET['id'];

// Cek apakah kategori masih dipakai oleh dokumen manapun
$cek = mysqli_query($conn, "SELECT id_dokumen FROM dokumen WHERE id_kategori = '$id'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Gagal! Kategori ini masih memiliki dokumen.'); window.location.href='index.php';</script>";
} else {
    mysqli_query($conn, "DELETE FROM kategori_dokumen WHERE id_kategori = '$id'");
    echo "<script>alert('Kategori dihapus!'); window.location.href='index.php';</script>";
}
?>
<?php 
session_start();
include '../../../koneksi.php';

// Pastikan hanya admin yang bisa akses
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    exit;
}

$id = $_GET['id'];

// Cek lagi apakah masih ada berita yang pakai kategori ini (Double Security)
$cek = mysqli_query($conn, "SELECT id_berita FROM berita WHERE id_kategori_berita = '$id'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Gagal! Kategori ini masih memiliki berita aktif.'); window.location.href='index.php';</script>";
} else {
    $hapus = mysqli_query($conn, "DELETE FROM kategori_berita WHERE id_kategori_berita = '$id'");
    if($hapus){
        echo "<script>alert('Kategori berhasil dihapus.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan database.'); window.location.href='index.php';</script>";
    }
}
?>
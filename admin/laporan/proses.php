<?php
session_start();
include '../../koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

// VALIDASI
if(!in_array($aksi, ['diproses','selesai'])){
    die("Aksi tidak valid");
}

// JIKA SELESAI → ISI TANGGAL
if($aksi == 'selesai'){
    mysqli_query($conn, "
    UPDATE laporan_link_error 
    SET status='selesai', tanggal_selesai=NOW()
    WHERE id_laporan=$id
    ");
}else{
    mysqli_query($conn, "
    UPDATE laporan_link_error 
    SET status='diproses'
    WHERE id_laporan=$id
    ");
}

header("Location: index.php");
?>
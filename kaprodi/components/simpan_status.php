<?php
// ==========================
// KONFIGURASI
// ==========================
date_default_timezone_set('Asia/Makassar');
include '../../koneksi.php';

$tanggal = date('Y-m-d');

// ==========================
// AMBIL DATA LINK SISTEM
// ==========================
$total_link = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM link_sistem
"))['total'];

$link_aktif = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM link_sistem WHERE status='aktif'
"))['total'];

$link_rusak = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM link_sistem WHERE status='nonaktif'
"))['total'];

// ==========================
// AMBIL DATA DOKUMEN
// ==========================
$total_dokumen = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM dokumen
"))['total'];

$dokumen_aktif = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM dokumen WHERE status_link='aktif'
"))['total'];

$dokumen_rusak = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM dokumen WHERE status_link='nonaktif'
"))['total'];

// ==========================
// CEK APAKAH SUDAH ADA DATA HARI INI
// ==========================
$cek = mysqli_query($conn, "
    SELECT * FROM log_status_harian WHERE tanggal='$tanggal'
");

if(mysqli_num_rows($cek) > 0){

    // ======================
    // UPDATE DATA
    // ======================
    $update = mysqli_query($conn, "
        UPDATE log_status_harian SET
            total_link='$total_link',
            link_aktif='$link_aktif',
            link_rusak='$link_rusak',
            total_dokumen='$total_dokumen',
            dokumen_aktif='$dokumen_aktif',
            dokumen_rusak='$dokumen_rusak'
        WHERE tanggal='$tanggal'
    ");

    if($update){
        echo "✅ Data hari ini berhasil di-update";
    } else {
        echo "❌ Gagal update: " . mysqli_error($conn);
    }

} else {

    // ======================
    // INSERT DATA BARU
    // ======================
    $insert = mysqli_query($conn, "
        INSERT INTO log_status_harian 
        (tanggal, total_link, link_aktif, link_rusak, total_dokumen, dokumen_aktif, dokumen_rusak)
        VALUES 
        ('$tanggal','$total_link','$link_aktif','$link_rusak','$total_dokumen','$dokumen_aktif','$dokumen_rusak')
    ");

    if($insert){
        echo "✅ Data hari ini berhasil disimpan";
    } else {
        echo "❌ Gagal insert: " . mysqli_error($conn);
    }
}

// ==========================
// DEBUG INFO (OPSIONAL)
// ==========================
echo "<hr>";
echo "Tanggal: $tanggal <br>";
echo "Link Aktif: $link_aktif / $total_link <br>";
echo "Dokumen Aktif: $dokumen_aktif / $total_dokumen <br>";

// ==========================
// HITUNG UPTIME (REAL)
// ==========================
$total_semua = $total_link + $total_dokumen;
$total_aktif = $link_aktif + $dokumen_aktif;

$uptime = ($total_semua > 0) ? ($total_aktif / $total_semua) * 100 : 0;

echo "<b>Uptime Hari Ini: " . round($uptime,2) . "%</b>";
?>
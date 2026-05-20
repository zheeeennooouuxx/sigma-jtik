<?php
include '../../koneksi.php';

// 1. Ambil ID Dokumen dari URL
$id_link = $_GET['id_link'] ?? '';

// 2. Query khusus ke tabel dokumen
$query_doc = mysqli_query($conn, "SELECT nama_dokumen FROM dokumen WHERE id_dokumen = '$id_link'");
$doc = mysqli_fetch_assoc($query_doc);

// Jika ID tidak valid atau tidak ditemukan di tabel dokumen
if (!$doc) {
    echo "<script>alert('Dokumen tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['submit_lapor'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelapor']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // 3. Masukkan data ke tabel laporan_link_error
    // Kita isi 'tipe_link' secara manual dengan string 'dokumen'
    // Status kita set ke 'menunggu' sesuai struktur ENUM di databasemu
    $sql = "INSERT INTO laporan_link_error (id_link, tipe_link, nama_pelapor, pesan, status) 
            VALUES ('$id_link', 'dokumen', '$nama', '$pesan', 'menunggu')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Laporan berhasil dikirim. Terima kasih!'); window.location='index.php';</script>";
    } else {
        $error = "Gagal mengirim laporan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Link Error - Dokumen</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .form-card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 90%; max-width: 400px; }
        h2 { color: #e11d48; font-size: 20px; margin-bottom: 10px; }
        
        /* Kotak informasi dokumen yang dilaporkan */
        .info-box { background: #fff1f2; padding: 15px; border-radius: 10px; border-left: 4px solid #e11d48; margin-bottom: 25px; }
        .info-box small { color: #e11d48; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        .info-box p { color: #1e293b; font-size: 15px; font-weight: 600; margin: 5px 0 0 0; line-height: 1.4; }

        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #1e293b; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 15px; box-sizing: border-box; font-size: 14px; transition: 0.3s; }
        input:focus, textarea:focus { outline: none; border-color: #e11d48; box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.1); }
        
        .btn-kirim { background: #e11d48; color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s; font-size: 15px; }
        .btn-kirim:hover { background: #be123c; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(225, 29, 72, 0.3); }
        
        .back-link { display: block; text-align: center; margin-top: 15px; font-size: 13px; color: #64748b; text-decoration: none; transition: 0.2s; }
        .back-link:hover { color: #1e293b; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Lapor Link Rusak</h2>
    
    <div class="info-box">
        <small>Dokumen yang dilaporkan:</small>
        <p><?= htmlspecialchars($doc['nama_dokumen']) ?></p>
    </div>

    <form method="POST">
        <label>Nama Pelapor</label>
        <input type="text" name="nama_pelapor" placeholder="Masukkan nama Anda" required>

        <label>Detail Kendala</label>
        <textarea name="pesan" rows="4" placeholder="Contoh: File tidak ditemukan atau akses Google Drive ditolak." required></textarea>

        <button type="submit" name="submit_lapor" class="btn-kirim">Kirim Laporan</button>
        <a href="index.php" class="back-link">← Kembali ke Daftar Dokumen</a>
    </form>
</div>

</body>
</html>
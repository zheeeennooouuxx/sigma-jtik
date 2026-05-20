<?php
include '../../koneksi.php';

// 1. Ambil ID Link dari URL
$id_link = $_GET['id_link'] ?? '';

// 2. Query khusus ke tabel link_sistem
$query_sys = mysqli_query($conn, "SELECT nama_sistem FROM link_sistem WHERE id_link = '$id_link'");
$sys = mysqli_fetch_assoc($query_sys);

// Jika ID tidak valid
if (!$sys) {
    echo "<script>alert('Sistem tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['submit_lapor'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelapor']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // 3. Masukkan ke tabel laporan_link_error
    // Tipe kita kunci sebagai 'sistem'
    $sql = "INSERT INTO laporan_link_error (id_link, tipe_link, nama_pelapor, pesan, status, tanggal_lapor) 
            VALUES ('$id_link', 'sistem', '$nama', '$pesan', 'menunggu', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Laporan kendala sistem berhasil dikirim!'); window.location='index.php';</script>";
    } else {
        $error = "Gagal mengirim laporan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Kendala Sistem - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .form-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 90%; max-width: 420px; }
        h2 { color: #121f2d; font-size: 22px; margin-bottom: 10px; font-weight: 800; }
        
        .info-panel { background: #f1f5f9; padding: 15px; border-radius: 12px; margin-bottom: 25px; border-left: 5px solid #6366f1; }
        .info-panel small { color: #6366f1; font-weight: 800; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-panel p { color: #1e293b; font-size: 15px; font-weight: 700; margin: 5px 0 0 0; }

        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #475569; }
        input, textarea { width: 100%; padding: 12px 15px; border: 1.5px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; box-sizing: border-box; font-size: 14px; transition: 0.3s; }
        input:focus, textarea:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
        
        .btn-send { background: #121f2d; color: white; border: none; padding: 15px; width: 100%; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 15px; margin-top: 10px; }
        .btn-send:hover { background: #e67e22; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(230, 126, 34, 0.2); }
        
        .cancel-btn { display: block; text-align: center; margin-top: 20px; font-size: 13px; color: #94a3b8; text-decoration: none; font-weight: 500; }
        .cancel-btn:hover { color: #e11d48; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Lapor Kendala</h2>
    <p style="font-size: 14px; color: #64748b; margin-bottom: 20px;">Laporkan jika sistem di bawah ini tidak dapat diakses atau bermasalah.</p>
    
    <div class="info-panel">
        <small>Nama Sistem Informasi:</small>
        <p><?= htmlspecialchars($sys['nama_sistem']) ?></p>
    </div>

    <form method="POST">
        <label>Nama Lengkap / NIM</label>
        <input type="text" name="nama_pelapor" placeholder="Contoh: Andi - 2102095011" required>

        <label>Deskripsi Kendala</label>
        <textarea name="pesan" rows="4" placeholder="Jelaskan kendala yang dialami saat membuka layanan ini..." required></textarea>

        <button type="submit" name="submit_lapor" class="btn-send">Kirim Laporan</button>
        <a href="index.php" class="cancel-btn">Batal & Kembali</a>
    </form>
</div>

</body>
</html>
<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include '../../koneksi.php';

// 🔐 PROTEKSI KAPRODI
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'kaprodi'){
    header("Location: ../../login.php");
    exit;
}

$id_kaprodi = $_SESSION['id_admin'];

// --- LOGIKA DETEKSI SUMBER MASALAH ---
$id_link = isset($_GET['id_link']) ? mysqli_real_escape_string($conn, $_GET['id_link']) : null;
$id_dokumen = isset($_GET['id_dokumen']) ? mysqli_real_escape_string($conn, $_GET['id_dokumen']) : null;

$nama_objek = "";
$tipe_laporan = "";

if ($id_link) {
    // Jika dari Link Sistem
    $q = mysqli_query($conn, "SELECT nama_sistem FROM link_sistem WHERE id_link='$id_link'");
    $data = mysqli_fetch_assoc($q);
    $nama_objek = $data['nama_sistem'] ?? "Link Tidak Ditemukan";
    $tipe_laporan = "Sistem Utama";
} elseif ($id_dokumen) {
    // Jika dari Link Dokumen
    $q = mysqli_query($conn, "SELECT nama_dokumen FROM dokumen WHERE id_dokumen='$id_dokumen'");
    $data = mysqli_fetch_assoc($q);
    $nama_objek = $data['nama_dokumen'] ?? "Dokumen Tidak Ditemukan";
    $tipe_laporan = "Arsip Dokumen";
} else {
    echo "<script>alert('Pilih item yang bermasalah terlebih dahulu!'); window.location='../dashboard.php';</script>";
    exit;
}

// Ambil data admin tujuan
$admin_query = mysqli_query($conn, "SELECT id_admin, nama FROM admin WHERE role='admin'");

include '../components/navbar.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Instruksi - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root { --primary: #6366f1; --bg: #f8fafc; --white: #ffffff; --text-main: #1e293b; --border: #e2e8f0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text-main); margin: 0; padding: 0; }
        .container { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .back-link { text-decoration: none; color: #64748b; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; transition: 0.2s; }
        .back-link:hover { color: var(--primary); }
        .form-card { background: var(--white); border-radius: 16px; padding: 35px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid var(--border); }
        .form-header { margin-bottom: 30px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; }
        .form-header h2 { margin: 0; font-size: 22px; font-weight: 700; color: #0f172a; }
        .form-header p { margin: 5px 0 0; color: #64748b; font-size: 14px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        select, input, textarea { width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid var(--border); font-family: 'Inter', sans-serif; font-size: 14px; color: var(--text-main); transition: all 0.3s; background: #fbfcfe; }
        select:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); background: #fff; }
        input[readonly] { background-color: #f1f5f9; color: #475569; font-weight: 600; cursor: not-allowed; }
        .btn-kirim { width: 100%; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); }
        .btn-kirim:hover { background: #4f46e5; transform: translateY(-2px); }
        .info-box { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; color: #1e40af; font-size: 13px; }
        .badge-type { background: #e0e7ff; color: #4338ca; padding: 2px 8px; border-radius: 4px; font-size: 11px; margin-left: 10px; }
    </style>
</head>
<body>

<div class="container">
    <a href="../dashboard.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Monitoring
    </a>

    <div class="form-card">
        <div class="form-header">
            <h2><i class="fa-solid fa-paper-plane" style="color: var(--primary); margin-right: 10px;"></i> Kirim Instruksi</h2>
            <p>Laporkan kendala <?= strtolower($tipe_laporan) ?> kepada administrator.</p>
        </div>

        <div class="info-box">
            <i class="fa-solid fa-circle-info"></i>
            <span>Laporan ini akan dikategorikan sebagai <strong><?= $tipe_laporan ?></strong>.</span>
        </div>

        <form method="POST">
            <div class="form-group">
                <label><i class="fa-solid fa-user-gear"></i> Pilih Admin Tujuan</label>
                <select name="id_admin" required>
                    <option value="" disabled selected>-- Pilih Admin --</option>
                    <?php while($a = mysqli_fetch_assoc($admin_query)){ ?>
                        <option value="<?= $a['id_admin'] ?>"><?= htmlspecialchars($a['nama']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-magnifying-glass"></i> Nama Item Bermasalah <span class="badge-type"><?= $tipe_laporan ?></span></label>
                <input type="text" value="<?= htmlspecialchars($nama_objek) ?>" readonly>
                
                <input type="hidden" name="id_link" value="<?= htmlspecialchars($id_link) ?>">
                <input type="hidden" name="id_dokumen" value="<?= htmlspecialchars($id_dokumen) ?>">
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-comment-dots"></i> Detail Kendala / Instruksi</label>
                <textarea name="pesan" required placeholder="Tuliskan instruksi perbaikan untuk admin..."></textarea>
            </div>

            <button type="submit" name="kirim" class="btn-kirim">
                Kirim Laporan <i class="fa-solid fa-chevron-right"></i>
            </button>
        </form>
    </div>
</div>

<?php
if(isset($_POST['kirim'])){
    $id_admin = mysqli_real_escape_string($conn, $_POST['id_admin']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Ambil kembali ID dari hidden input
    $p_id_link = !empty($_POST['id_link']) ? "'".mysqli_real_escape_string($conn, $_POST['id_link'])."'" : "NULL";
    $p_id_dokumen = !empty($_POST['id_dokumen']) ? "'".mysqli_real_escape_string($conn, $_POST['id_dokumen'])."'" : "NULL";

    // Query INSERT (Pastikan struktur tabel pesan_kaprodi memiliki kolom id_link dan id_dokumen yang nullable)
    $query_simpan = "INSERT INTO pesan_kaprodi (id_admin, id_link, id_dokumen, id_kaprodi, pesan)
                     VALUES ('$id_admin', $p_id_link, $p_id_dokumen, '$id_kaprodi', '$pesan')";

    if(mysqli_query($conn, $query_simpan)){
        echo "<script>
                alert('Laporan berhasil dikirim ke Admin!'); 
                window.location='riwayat_pesan.php';
              </script>";
    } else {
        echo "<script>alert('Gagal mengirim pesan: " . mysqli_error($conn) . "');</script>";
    }
}
?>

</body>
</html>
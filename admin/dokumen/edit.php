<?php
session_start();
include '../../koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

// Ambil ID dengan keamanan
$id = mysqli_real_escape_string($conn, $_GET['id'] ?? 0);

// Ambil data lama berdasarkan ID
$query_data = mysqli_query($conn, "SELECT * FROM dokumen WHERE id_dokumen='$id'");
$d = mysqli_fetch_assoc($query_data);

// Jika data tidak ditemukan
if(!$d){
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}

if(isset($_POST['submit'])){
    // Keamanan input
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $update = mysqli_query($conn, "UPDATE dokumen SET
        nama_dokumen='$nama',
        id_kategori='$kategori',
        link_drive='$link',
        deskripsi='$deskripsi'
        WHERE id_dokumen='$id'");

    if($update){
        echo "<script>alert('Dokumen Berhasil Diperbarui!'); window.location.href='index.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumen - SIGMA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-soft: rgba(99, 102, 241, 0.1);
            --sidebar-width: 280px;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-header { padding: 30px 25px; border-bottom: 1px solid #f1f5f9; }
        .logo-box { display: flex; align-items: center; gap: 12px; }
        .logo-badge { background: var(--primary); color: white; padding: 8px 12px; border-radius: 10px; font-weight: 800; font-size: 18px; box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.2); }
        .logo-text { font-weight: 700; font-size: 11px; color: var(--text-muted); letter-spacing: 1px; text-transform: uppercase; }

        .sidebar-menu { flex: 1; padding: 20px 15px; overflow-y: auto; }
        .menu-group-label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin: 15px 0 10px 15px; }
        
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px;
            text-decoration: none; color: var(--text-main);
            padding: 12px 15px; border-radius: 12px; margin-bottom: 4px;
            font-weight: 500; font-size: 14px; transition: 0.2s;
        }
        .sidebar-menu a i { font-size: 18px; width: 25px; color: var(--text-muted); }
        .sidebar-menu a:hover { background: var(--primary-soft); color: var(--primary); }
        .sidebar-menu a.active { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); }
        .sidebar-menu a.active i { color: white; }
        .user-info { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; padding: 0 5px; }
        .avatar { width: 40px; height: 40px; background: var(--primary-soft); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .user-detail b { font-size: 13px; display: block; color: var(--text-main); }
        .user-detail span { font-size: 11px; color: var(--text-muted); }

        .sidebar-footer { padding: 20px; border-top: 1px solid var(--border); background: #fcfdfe; }
        .btn-logout { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background: #fee2e2; color: #ef4444; text-decoration: none; padding: 12px; border-radius: 12px; font-weight: 700; font-size: 13px; transition: 0.2s; }
        .btn-logout:hover { background: #ef4444; color: white; }

        /* --- MAIN CONTENT STYLE --- */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
        }

        .form-card {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid var(--border);
        }

        .form-header { margin-bottom: 30px; border-bottom: 2px solid #f8fafc; padding-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .form-header h2 { font-size: 24px; font-weight: 700; color: #0f172a; }

        .info-id { display: inline-block; background: #f1f5f9; color: #64748b; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; margin-bottom: 20px; }

        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text-muted); }
        input[type="text"], input[type="url"], select, textarea {
            width: 100%; padding: 14px; border: 2px solid #f1f5f9;
            border-radius: 14px; outline: none; margin-bottom: 24px;
            font-size: 14px; transition: 0.2s; background: #f8fafc;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px var(--primary-soft); }

        .link-group { position: relative; display: flex; align-items: center; margin-bottom: 24px; }
        .link-group input { margin-bottom: 0; padding-right: 100px; }
        .btn-cek {
            position: absolute; right: 8px; background: #fff; color: var(--primary);
            padding: 8px 14px; border-radius: 10px; text-decoration: none;
            font-size: 12px; font-weight: 600; border: 1px solid var(--border); transition: 0.2s;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-cek:hover { background: var(--primary); color: white; }

        textarea { height: 120px; resize: vertical; }
        .help-text { font-size: 11px; color: #94a3b8; margin-top: -20px; margin-bottom: 24px; display: block; }

        .btn-update { 
            background: var(--primary); color: white; padding: 16px; border: none; 
            border-radius: 14px; font-weight: 700; cursor: pointer; width: 100%; 
            font-size: 16px; transition: 0.3s; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); 
        }
        .btn-update:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3); }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-box">
                <div class="logo-badge">SIGMA</div>
                <div class="logo-text">Admin Panel</div>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-group-label">Utama</div>
            <a href="/sigma_jtik/admin/dashboard.php">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <div class="menu-group-label">Konten</div>
            <a href="/sigma_jtik/admin/berita/index.php">
                <i class="fa-solid fa-newspaper"></i> Berita
            </a>
            <a href="/sigma_jtik/admin/pengumuman/index.php">
                <i class="fa-solid fa-bullhorn"></i> Pengumuman
            </a>
            <a href="/sigma_jtik/admin/dokumen/index.php" class="active">
                <i class="fa-solid fa-file-pdf"></i> Dokumen
            </a>

            <div class="menu-group-label">Sistem & Laporan</div>
            <a href="/sigma_jtik/admin/link/index.php">
                <i class="fa-solid fa-link"></i> Link Sistem
            </a>
            <a href="/sigma_jtik/admin/laporan/index.php">
                <i class="fa-solid fa-chart-line"></i> Laporan
            </a>
            <a href="/sigma_jtik/admin/pesan/pesan.php">
                <i class="fa-solid fa-envelope-open-text"></i> Instruksi
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="avatar"><?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?></div>
                <div class="user-detail">
                    <b><?= htmlspecialchars($_SESSION['nama']); ?></b>
                    <span>Administrator</span>
                </div>
            </div>
            <a href="../../logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="form-card">
            <div class="form-header">
                <h2>Perbarui Dokumen</h2>
                <a href="index.php" style="text-decoration:none; color: var(--text-muted)">← Batal</a>
            </div>

            <form method="POST">
                <span class="info-id">ID Dokumen: #<?= $id; ?></span>

                <label>Nama Dokumen</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($d['nama_dokumen']); ?>" required placeholder="Masukkan nama dokumen...">

                <label>Kategori Dokumen</label>
                <select name="kategori" required>
                    <?php
                    $k = mysqli_query($conn, "SELECT * FROM kategori_dokumen");
                    while($row = mysqli_fetch_assoc($k)){
                    ?>
                    <option value="<?= $row['id_kategori']; ?>"
                        <?= $d['id_kategori'] == $row['id_kategori'] ? 'selected' : ''; ?>>
                        <?= $row['nama_kategori']; ?>
                    </option>
                    <?php } ?>
                </select>

                <label>Link Google Drive</label>
                <div class="link-group">
                    <input type="url" id="linkDrive" name="link" value="<?= htmlspecialchars($d['link_drive']); ?>" required placeholder="https://drive.google.com/...">
                    <a href="<?= htmlspecialchars($d['link_drive']); ?>" id="btnPreview" target="_blank" class="btn-cek">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Cek
                    </a>
                </div>
                <span class="help-text">* Pastikan akses link sudah "Siapa saja yang memiliki link"</span>

                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Tambahkan keterangan singkat dokumen..."><?= htmlspecialchars($d['deskripsi']); ?></textarea>

                <button type="submit" name="submit" class="btn-update">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Dokumen
                </button>
            </form>
        </div>
    </main>

    <script>
        // Update link tombol cek secara real-time saat input diubah
        const inputLink = document.getElementById('linkDrive');
        const btnPreview = document.getElementById('btnPreview');

        inputLink.addEventListener('input', function() {
            btnPreview.href = this.value;
        });
    </script>

</body>
</html>
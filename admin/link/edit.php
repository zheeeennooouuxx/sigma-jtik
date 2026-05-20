<?php
session_start();
include '../../koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id'] ?? 0);

// Ambil data lama
$query = mysqli_query($conn, "SELECT * FROM link_sistem WHERE id_link='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "<div style='padding:40px; font-family:Inter, sans-serif; text-align:center;'>
            <h3>Data tidak ditemukan!</h3>
            <a href='index.php'>Kembali ke Daftar</a>
          </div>";
    exit;
}

if(isset($_POST['submit'])){
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_sistem']);
    $url    = mysqli_real_escape_string($conn, $_POST['url']);
    $desk   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if(filter_var($url, FILTER_VALIDATE_URL)){
        mysqli_query($conn, "UPDATE link_sistem SET
            nama_sistem='$nama',
            url='$url',
            deskripsi='$desk',
            status='$status'
            WHERE id_link='$id'");

        header("Location: index.php?msg=update");
        exit;
    } else {
        $error = "Format URL tidak valid! Pastikan diawali dengan http:// atau https://";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Link Sistem - SIGMA Admin</title>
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
            --purple: #9b59b6;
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
            padding: 12px 15px; border-radius: 12px; margin-bottom: 5px;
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
            max-width: 700px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid var(--border);
        }

        .form-header { margin-bottom: 30px; border-bottom: 2px solid #f8fafc; padding-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .form-header h2 { font-size: 24px; font-weight: 700; color: #0f172a; }
        
        .alert-error {
            background: #fef2f2; color: #b91c1c; padding: 15px; border-radius: 12px;
            margin-bottom: 25px; font-size: 14px; border-left: 4px solid #ef4444;
        }

        .info-badge { display: inline-block; background: #f1f5f9; color: #64748b; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 20px; }

        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text-muted); }

        .url-input-group { position: relative; display: flex; align-items: center; margin-bottom: 24px; }
        .btn-check-link {
            position: absolute; right: 8px; background: #fff; color: var(--primary);
            padding: 8px 12px; border-radius: 10px; text-decoration: none;
            font-size: 12px; font-weight: 600; border: 1px solid var(--border); transition: 0.2s;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-check-link:hover { background: var(--primary); color: white; }

        input[type="text"], input[type="url"], select, textarea {
            width: 100%; padding: 14px; border: 2px solid #f1f5f9;
            border-radius: 14px; outline: none; margin-bottom: 24px;
            font-size: 14px; transition: 0.2s; background-color: #f8fafc;
        }
        input[type="url"] { padding-right: 100px; margin-bottom: 0; }
        input:focus, textarea:focus, select:focus { border-color: var(--purple); background: #fff; box-shadow: 0 0 0 4px rgba(155, 89, 182, 0.1); }

        textarea { height: 100px; resize: vertical; }

        .btn-update { 
            background: var(--purple); color: white; padding: 16px; border: none; 
            border-radius: 14px; font-weight: 700; cursor: pointer; width: 100%; 
            font-size: 16px; transition: 0.3s; box-shadow: 0 4px 12px rgba(155, 89, 182, 0.2); 
        }
        .btn-update:hover { background: #8e44ad; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(155, 89, 182, 0.3); }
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
            <a href="/sigma_jtik/admin/dokumen/index.php"   >
                <i class="fa-solid fa-file-pdf"></i> Dokumen
            </a>

            <div class="menu-group-label">Sistem & Laporan</div>
            <a href="/sigma_jtik/admin/link/index.php " class="active">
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
                <div class="avatar"><?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)); ?></div>
                <div class="user-detail">
                    <b><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?></b>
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
                <h2>Perbarui Link</h2>
                <a href="index.php" style="text-decoration:none; color: var(--text-muted); font-size: 14px;"><i class="fa-solid fa-xmark"></i> Batal</a>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert-error">
                    <strong>Gagal!</strong> <?= $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <span class="info-badge">ID LINK: #<?= $id ?></span>

                <label>Nama Sistem / Layanan</label>
                <input type="text" name="nama_sistem" value="<?= htmlspecialchars($data['nama_sistem']) ?>" required autofocus>

                <label>URL Website</label>
                <div class="url-input-group">
                    <input type="url" id="urlInput" name="url" value="<?= htmlspecialchars($data['url']) ?>" required placeholder="https://...">
                    <a href="<?= htmlspecialchars($data['url']) ?>" id="btnCek" target="_blank" class="btn-check-link">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Cek
                    </a>
                </div>
                <p style="font-size: 11px; color: #94a3b8; margin-bottom: 24px; margin-top: 5px;">* Pastikan URL diawali https://</p>

                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea>

                <label>Status</label>
                <select name="status">
                    <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif (Ditampilkan)</option>
                    <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':'' ?>>Nonaktif (Disembunyikan)</option>
                </select>

                <button type="submit" name="submit" class="btn-update">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </main>

    <script>
        // Update link tombol "Cek" secara real-time
        const urlInput = document.getElementById('urlInput');
        const btnCek = document.getElementById('btnCek');

        urlInput.addEventListener('input', function() {
            btnCek.href = this.value;
        });
    </script>

</body>
</html>
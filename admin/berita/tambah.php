<?php
session_start();
include '../../koneksi.php';

// Proteksi Halaman Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = $_POST['id_kategori'];
    $tanggal = $_POST['tanggal_publish'];
    $status = $_POST['status'];
    $created_by = $_SESSION['id_admin'] ?? 1;

    // --- LOGIKA UPLOAD GAMBAR ---
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];
    $folder    = "../../assets/img/berita/";
    
    // Pastikan folder ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_baru = time() . "_" . $nama_file;

    if(move_uploaded_file($tmp_name, $folder . $nama_baru)){
        mysqli_query($conn, "INSERT INTO berita 
        (judul, isi, id_kategori_berita, tanggal_publish, status, created_by, gambar)
        VALUES 
        ('$judul','$isi','$kategori','$tanggal','$status','$created_by', '$nama_baru')");

        header("Location: index.php?status=sukses");
        exit;
    } else {
        $error = "Gagal mengunggah gambar. Pastikan folder tujuan ada dan dapat ditulis.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - SIGMA Admin</title>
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
            padding: 12px 15px; border-radius: 12px; margin-bottom: 5px;
            font-weight: 500; font-size: 14px; transition: 0.2s;
        }
        .sidebar-menu a i { font-size: 18px; width: 25px; color: var(--text-muted); }
        .sidebar-menu a:hover { background: var(--primary-soft); color: var(--primary); }
        .sidebar-menu a.active { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); }
        .sidebar-menu a.active i { color: white; }

        .sidebar-footer { padding: 20px; border-top: 1px solid var(--border); background: #fcfdfe; }
        .user-info { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; padding: 0 5px; }
        .avatar { width: 40px; height: 40px; background: var(--primary-soft); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .user-detail b { font-size: 13px; display: block; color: var(--text-main); }
        .user-detail span { font-size: 11px; color: var(--text-muted); }
        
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
            max-width: 900px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid var(--border);
        }

        .form-header { margin-bottom: 35px; border-bottom: 2px solid #f8fafc; padding-bottom: 20px; display: flex; justify-content: space-between; align-items: center;}
        .form-header h2 { font-size: 24px; font-weight: 700; color: #0f172a; }
        
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text-muted); }
        input[type="text"], input[type="datetime-local"], input[type="file"], select, textarea {
            width: 100%; padding: 14px; border: 2px solid #f1f5f9;
            border-radius: 14px; outline: none; margin-bottom: 20px;
            font-size: 14px; transition: 0.2s;
        }
        input:focus, textarea:focus, select:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px var(--primary-soft); }

        textarea { height: 250px; resize: vertical; }
        .row { display: flex; gap: 20px; }
        .col { flex: 1; }

        .btn-submit { background: #2ecc71; color: white; padding: 16px 30px; border: none; border-radius: 14px; font-weight: 700; cursor: pointer; width: 100%; font-size: 16px; transition: 0.3s; }
        .btn-submit:hover { background: #27ae60; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3); }
        
        .alert-error { background: #fee2e2; color: #ef4444; padding: 15px; border-radius: 14px; margin-bottom: 25px; border: 1px solid #fecaca; font-size: 14px; }
    </style>
</head>
<body>

    <!-- Sidebar Lengkap -->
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
            <a href="/sigma_jtik/admin/berita/index.php" class="active">
                <i class="fa-solid fa-newspaper"></i> Berita
            </a>
            <a href="/sigma_jtik/admin/pengumuman/index.php">
                <i class="fa-solid fa-bullhorn"></i> Pengumuman
            </a>
            <a href="/sigma_jtik/admin/dokumen/index.php">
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
                <h2>Tambah Berita Baru</h2>
                <a href="index.php" style="text-decoration:none; color: var(--text-muted); font-size: 14px;"><i class="fa-solid fa-arrow-left"></i> Kembali ke List</a>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <label>Judul Berita</label>
                <input type="text" name="judul" placeholder="Masukkan judul berita..." required autofocus>

                <label>Isi Berita</label>
                <textarea name="isi" placeholder="Tuliskan detail berita secara lengkap..." required></textarea>

                <label>Gambar Headline</label>
                <input type="file" name="gambar" accept="image/*" required>

                <div class="row">
                    <div class="col">
                        <label>Kategori</label>
                        <select name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $kategori = mysqli_query($conn, "SELECT * FROM kategori_berita");
                            while($k = mysqli_fetch_assoc($kategori)){
                                echo "<option value='".$k['id_kategori_berita']."'>".$k['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col">
                        <label>Tanggal Publish</label>
                        <input type="datetime-local" name="tanggal_publish" required>
                    </div>
                </div>

                <label>Status Publikasi</label>
                <select name="status">
                    <option value="aktif">Aktif (Langsung Tampil)</option>
                    <option value="arsip">Arsip (Simpan Draft)</option>
                </select>

                <button type="submit" name="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> Simpan & Publikasikan Berita
                </button>
            </form>
        </div>
    </main>

</body>
</html>
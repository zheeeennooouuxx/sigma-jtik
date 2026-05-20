<?php 
session_start();
include '../../koneksi.php'; // Sesuaikan jalur koneksi ke root folder

// 1. Proteksi Halaman
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

// 2. Ambil Data Pengumuman yang mau diedit
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM pengumuman WHERE id_pengumuman = '$id'");
$data = mysqli_fetch_assoc($res);

// 3. Logika Update
if(isset($_POST['update'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $tgl_p = $_POST['tanggal_publish'];
    $tgl_b = $_POST['tanggal_berakhir'];
    $tipe = $_POST['tipe'];
    $status = $_POST['status'];

    $sql = "UPDATE pengumuman SET 
            judul = '$judul', 
            isi = '$isi', 
            tanggal_publish = '$tgl_p', 
            tanggal_berakhir = '$tgl_b', 
            tipe = '$tipe', 
            status = '$status' 
            WHERE id_pengumuman = '$id'";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Pengumuman berhasil diperbarui!'); window.location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman - SIGMA Admin</title>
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

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid #f1f5f9;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-badge {
            background: var(--primary);
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.2);
        }

        .logo-text {
            font-weight: 700;
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 15px;
            overflow-y: auto;
        }

        .menu-group-label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 15px 0 10px 15px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-main);
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .sidebar-menu a i {
            font-size: 18px;
            width: 25px;
            color: var(--text-muted);
            transition: 0.2s;
        }

        .sidebar-menu a:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .sidebar-menu a:hover i {
            color: var(--primary);
        }

        .sidebar-menu a.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .sidebar-menu a.active i {
            color: white;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border);
            background: #fcfdfe;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            padding: 0 5px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .user-detail b { font-size: 13px; display: block; color: var(--text-main); }
        .user-detail span { font-size: 11px; color: var(--text-muted); }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #fee2e2;
            color: #ef4444;
            text-decoration: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn-logout:hover { background: #ef4444; color: white; }

        /* --- MAIN CONTENT STYLE --- */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
        }

        .form-card {
            background: white;
            max-width: 850px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid var(--border);
        }

        .form-header { margin-bottom: 35px; border-bottom: 2px solid #f8fafc; padding-bottom: 20px; }
        .form-header h2 { font-size: 24px; font-weight: 700; color: #0f172a; }
        
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text-muted); }
        input, select, textarea {
            width: 100%; padding: 14px; border: 2px solid #f1f5f9;
            border-radius: 14px; outline: none; margin-bottom: 20px;
            font-family: inherit; font-size: 14px; transition: 0.2s;
        }
        input:focus, textarea:focus, select:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px var(--primary-soft); }

        .row { display: flex; gap: 20px; }
        .col { flex: 1; }

        .btn-group { display: flex; gap: 15px; margin-top: 10px; }
        .btn-update {
            background: #f1c40f; color: #1a2e3b; border: none;
            padding: 16px 30px; border-radius: 14px; font-weight: 700;
            cursor: pointer; flex: 2; font-size: 15px; transition: 0.3s;
        }
        .btn-update:hover { background: #d4ac0d; transform: translateY(-2px); }
        
        .btn-cancel {
            background: #f1f5f9; color: #64748b; text-decoration: none;
            padding: 16px 30px; border-radius: 14px; font-weight: 600;
            flex: 1; text-align: center; font-size: 15px;
        }
    </style>
</head>
<body>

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
                <i class="fa-solid fa-home"></i> Dashboard
            </a>

            <div class="menu-group-label">Konten</div>
            <a href="/sigma_jtik/admin/berita/index.php">
                <i class="fa-solid fa-newspaper"></i> Berita
            </a>
            <a href="/sigma_jtik/admin/pengumuman/index.php" class="active">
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
                <div class="avatar">
                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                </div>
                <div class="user-detail">
                    <b><?= htmlspecialchars($_SESSION['nama']); ?></b>
                    <span>Administrator</span>
                </div>
            </div>
            <a href="/sigma_jtik/logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="main-content">
        <div class="form-card">
            <div class="form-header">
                <h2>Ubah Pengumuman</h2>
                <p style="color: #94a3b8; font-size: 14px; margin-top: 5px;">Silakan perbarui informasi pada form di bawah ini.</p>
            </div>

            <form method="POST">
                <label>Judul Pengumuman</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required placeholder="Masukkan judul pengumuman...">

                <label>Isi Pengumuman</label>
                <textarea name="isi" rows="8" required placeholder="Tuliskan detail pengumuman di sini..."><?= htmlspecialchars($data['isi']) ?></textarea>

                <div class="row">
                    <div class="col">
                        <label><i class="fa-regular fa-calendar-check"></i> Tanggal Publish</label>
                        <input type="datetime-local" name="tanggal_publish" value="<?= date('Y-m-d\TH:i', strtotime($data['tanggal_publish'])) ?>" required>
                    </div>
                    <div class="col">
                        <label><i class="fa-regular fa-calendar-xmark"></i> Tanggal Berakhir</label>
                        <input type="datetime-local" name="tanggal_berakhir" value="<?= date('Y-m-d\TH:i', strtotime($data['tanggal_berakhir'])) ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <label>Tipe Pengumuman</label>
                        <select name="tipe">
                            <option value="agenda_jurusan" <?= $data['tipe'] == 'agenda_jurusan' ? 'selected' : '' ?>>Agenda Jurusan</option>
                        </select>
                    </div>
                    <div class="col">
                        <label>Status Tampil</label>
                        <select name="status">
                            <option value="aktif" <?= $data['status'] == 'aktif' ? 'selected' : '' ?>>Aktif (Tampilkan)</option>
                            <option value="nonaktif" <?= $data['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif (Draft)</option>
                        </select>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" name="update" class="btn-update">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="index.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
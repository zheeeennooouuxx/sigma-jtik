<?php
session_start();
include '../../koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'];

// Ambil data lama
$data = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita=$id");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = $_POST['id_kategori'];
    $tanggal = $_POST['tanggal_publish'];
    $status = $_POST['status'];

    // Handle Gambar
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];
    $folder    = "../../assets/img/berita/";

    if(!empty($nama_file)){
        // Jika user upload gambar baru
        $nama_baru = time() . "_" . $nama_file;
        
        if(move_uploaded_file($tmp_name, $folder . $nama_baru)){
            // Hapus gambar lama dari folder jika ada
            if(!empty($d['gambar']) && file_exists($folder . $d['gambar'])){
                unlink($folder . $d['gambar']);
            }
            $gambar_sql = ", gambar='$nama_baru'";
        }
    } else {
        $gambar_sql = "";
    }

    $update = mysqli_query($conn, "UPDATE berita SET 
        judul='$judul',
        isi='$isi',
        id_kategori_berita='$kategori',
        tanggal_publish='$tanggal',
        status='$status',
        updated_at=NOW()
        $gambar_sql
        WHERE id_berita=$id");

    if($update){
        echo "<script>alert('Berita berhasil diperbarui!'); window.location.href='index.php';</script>";
    } else {
        $error = "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - SIGMA Admin</title>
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

        textarea { height: 250px; resize: vertical; line-height: 1.6; }
        .row { display: flex; gap: 20px; }
        .col { flex: 1; }

        /* Preview Gambar */
        .current-img { margin-bottom: 20px; padding: 15px; border: 1px dashed var(--border); border-radius: 12px; background: #fafafa; text-align: center; }
        .current-img img { max-width: 200px; border-radius: 8px; display: block; margin: 10px auto; }

        .btn-update { background: var(--primary); color: white; padding: 16px 30px; border: none; border-radius: 14px; font-weight: 700; cursor: pointer; width: 100%; font-size: 16px; transition: 0.3s; }
        .btn-update:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }
        
        .alert-error { background: #fee2e2; color: #ef4444; padding: 15px; border-radius: 14px; margin-bottom: 25px; border: 1px solid #fecaca; font-size: 14px; }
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
                <h2>Perbarui Berita</h2>
                <a href="index.php" style="text-decoration:none; color: var(--text-muted); font-size: 14px;"><i class="fa-solid fa-xmark"></i> Batal</a>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 10px;">ID Berita: #<?= $id; ?></p>

                <label>Judul Berita</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($d['judul']); ?>" required>

                <label>Isi Berita</label>
                <textarea name="isi" required><?= htmlspecialchars($d['isi']); ?></textarea>

                <label>Gambar Headline</label>
                <?php if(!empty($d['gambar'])): ?>
                    <div class="current-img">
                        <label style="margin-bottom: 0;">Gambar saat ini:</label>
                        <img src="../../assets/img/berita/<?= $d['gambar']; ?>" alt="Preview">
                    </div>
                <?php endif; ?>
                <input type="file" name="gambar" accept="image/*">
                <small style="color: var(--text-muted); display: block; margin-top: -15px; margin-bottom: 20px;">*Kosongkan jika tidak ingin mengganti gambar</small>

                <div class="row">
                    <div class="col">
                        <label>Kategori</label>
                        <select name="id_kategori" required>
                            <?php
                            $kategori = mysqli_query($conn, "SELECT * FROM kategori_berita");
                            while($k = mysqli_fetch_assoc($kategori)){
                                $selected = ($d['id_kategori_berita'] == $k['id_kategori_berita']) ? 'selected' : '';
                                echo "<option value='".$k['id_kategori_berita']."' $selected>".$k['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col">
                        <label>Tanggal Publish</label>
                        <input type="datetime-local" name="tanggal_publish" value="<?= date('Y-m-d\TH:i', strtotime($d['tanggal_publish'])); ?>" required>
                    </div>
                </div>

                <label>Status Publikasi</label>
                <select name="status">
                    <option value="aktif" <?= $d['status']=='aktif'?'selected':''; ?>>Aktif (Tampilkan)</option>
                    <option value="arsip" <?= $d['status']=='arsip'?'selected':''; ?>>Arsip (Sembunyikan)</option>
                </select>

                <button type="submit" name="submit" class="btn-update">
                    <i class="fa-solid fa-floppy-disk"></i> Perbarui Data Berita
                </button>
            </form>
        </div>
    </main>

</body>
</html>
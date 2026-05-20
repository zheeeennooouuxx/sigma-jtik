<?php
session_start();
include '../../koneksi.php';

// Proteksi admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

$id_admin = $_SESSION['id_admin'];

// Query JOIN ke link_sistem DAN dokumen
$query_pesan = "
    SELECT p.*, l.nama_sistem, l.url as url_sistem, p.id_link, d.nama_dokumen, d.id_dokumen
    FROM pesan_kaprodi p
    LEFT JOIN link_sistem l ON p.id_link = l.id_link
    LEFT JOIN dokumen d ON p.id_dokumen = d.id_dokumen
    WHERE p.id_admin='$id_admin'
    ORDER BY p.waktu DESC
";
$data = mysqli_query($conn, $query_pesan);

// Hitung pesan baru
$jumlah_baru = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total 
    FROM pesan_kaprodi 
    WHERE id_admin='$id_admin' AND status='terkirim'
"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Kaprodi - SIGMA Admin</title>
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
            --danger: #ef4444;
            --success: #10b981;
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

        .header-title { margin-bottom: 30px; }
        .header-title h2 { font-size: 24px; font-weight: 700; color: #0f172a; }

        .notif-banner {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #fecaca;
        }

        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            border: 1px solid var(--border);
            position: relative;
            transition: 0.3s;
        }

        .card.unread { border-left: 5px solid var(--danger); }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .target-box { background: #f8fafc; padding: 10px 15px; border-radius: 10px; border: 1px solid #f1f5f9; }
        .target-box b { color: var(--primary); font-size: 14px; }
        .type-tag { font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }

        .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-new { background: var(--danger); color: white; }
        .badge-read { background: #f1f5f9; color: #94a3b8; }

        .pesan-text {
            font-size: 15px;
            line-height: 1.7;
            color: #334155;
            background: #fdfdfd;
            padding: 20px;
            border-radius: 12px;
            border: 1px dashed #e2e8f0;
            margin: 20px 0;
        }

        .footer-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .waktu { font-size: 12px; color: #94a3b8; }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-action:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); }

        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: white;
            border-radius: 20px;
            color: #94a3b8;
            border: 1px solid var(--border);
        }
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
            <a href="/sigma_jtik/admin/link/index.php ">
                <i class="fa-solid fa-link"></i> Link Sistem
            </a>
            <a href="/sigma_jtik/admin/laporan/index.php">
                <i class="fa-solid fa-chart-line"></i> Laporan
            </a>
            <a href="/sigma_jtik/admin/pesan/pesan.php" class="active">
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
        <div class="header-title">
            <h2><i class="fa-solid fa-envelope-open-text" style="color: var(--primary)"></i> Instruksi Kaprodi</h2>
        </div>

        <?php if($jumlah_baru > 0){ ?>
            <div class="notif-banner">
                <i class="fa-solid fa-circle-exclamation"></i>
                Kamu memiliki <?= $jumlah_baru ?> instruksi baru yang memerlukan tindakan segera.
            </div>
        <?php } ?>

        <?php if(mysqli_num_rows($data) == 0){ ?>
            <div class="empty-state">
                <i class="fa-solid fa-face-smile" style="font-size: 60px; margin-bottom: 20px; display: block; color: #e2e8f0;"></i>
                <p style="font-weight: 500;">Bagus! Belum ada instruksi atau koreksi dari Kaprodi.</p>
            </div>
        <?php } ?>

        <?php while($row = mysqli_fetch_assoc($data)) { ?>

        <div class="card <?= ($row['status'] == 'terkirim') ? 'unread' : '' ?>">
            <div class="card-header">
                <div class="target-box">
                    <span class="type-tag"><?= $row['id_link'] ? 'Target Sistem' : 'Target Dokumen' ?></span><br>
                    <b><i class="fa-solid <?= $row['id_link'] ? 'fa-link' : 'fa-file-lines' ?>"></i> <?= htmlspecialchars($row['nama_sistem'] ?? $row['nama_dokumen']) ?></b>
                </div>
                
                <?php if($row['status'] == 'terkirim'){ ?>
                    <span class="badge badge-new">Baru</span>
                <?php } else { ?>
                    <span class="badge badge-read">Sudah Dibaca</span>
                <?php } ?>
            </div>

            <div class="pesan-text">
                <i class="fa-solid fa-quote-left" style="color: #cbd5e1; margin-right: 10px;"></i>
                <?= nl2br(htmlspecialchars($row['pesan'])) ?>
            </div>

            <div class="footer-card">
                <div class="waktu">
                    <i class="fa-regular fa-calendar" style="margin-right: 5px;"></i> <?= date('d M Y', strtotime($row['waktu'])) ?> 
                    <i class="fa-regular fa-clock" style="margin-left: 10px; margin-right: 5px;"></i> <?= date('H:i', strtotime($row['waktu'])) ?> WITA
                </div>

                <?php 
                    if ($row['id_link']) {
                        $target_url = "../link/edit.php?id=" . $row['id_link'];
                    } else {
                        $target_url = "../dokumen/edit.php?id=" . $row['id_dokumen'];
                    }
                ?>
                <a href="<?= $target_url ?>" class="btn-action">
                    <i class="fa-solid fa-wrench"></i> Tindak Lanjuti
                </a>
            </div>
        </div>

        <?php } ?>
    </main>

</body>
</html>

<?php
// AUTO UPDATE JADI DIBACA setalah halaman dimuat
mysqli_query($conn, "
    UPDATE pesan_kaprodi 
    SET status='dibaca' 
    WHERE id_admin='$id_admin' AND status='terkirim'
");
?>
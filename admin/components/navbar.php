<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #6366f1;
        --primary-soft: rgba(99, 102, 241, 0.1);
        --dark-bg: #1e293b;
        --text-main: #334155;
        --text-muted: #64748b;
        --danger: #ef4444;
        --white: #ffffff;
        --nav-height: 70px;
    }

    .admin-navbar {
        background: var(--white);
        height: var(--nav-height);
        display: flex;
        align-items: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid #f1f5f9;
        font-family: 'Inter', sans-serif;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .nav-container {
        width: 95%;
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Kiri: Logo */
    .nav-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo-badge {
        background: var(--primary);
        color: white;
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        font-size: 15px;
        box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.2);
    }

    .panel-text {
        font-weight: 700;
        color: var(--text-muted);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Tengah: Navigasi */
    .nav-center {
        display: flex;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        gap: 2px;
    }

    .nav-center a {
        text-decoration: none;
        color: var(--text-muted);
        padding: 8px 18px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
        font-size: 13px;
    }

    .nav-center a:hover {
        color: var(--primary);
        background: var(--white);
    }

    .nav-center a.active {
        background: var(--primary);
        color: var(--white);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    /* Kanan: Info User */
    .nav-right {
        display: flex;
        align-items: center;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-info span {
        font-size: 13px;
        color: var(--text-muted);
    }

    .btn-logout {
        text-decoration: none;
        background: #fee2e2;
        color: var(--danger);
        padding: 8px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        transition: all 0.2s ease;
    }

    .btn-logout:hover {
        background: var(--danger);
        color: var(--white);
        box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.2);
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .panel-text { display: none; }
    }

    @media (max-width: 950px) {
        .nav-center a { padding: 8px 12px; font-size: 12px; }
        .user-info span { display: none; }
    }
</style>

<nav class="admin-navbar">
    <div class="nav-container">
        <div class="nav-left">
            <div class="logo-badge">SIGMA</div>
            <span class="panel-text">ADMIN PANEL</span>
        </div>

        <div class="nav-center">
            <a href="/sigma_jtik/admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="/sigma_jtik/admin/berita/index.php" class="<?= strpos($_SERVER['PHP_SELF'], 'berita') !== false ? 'active' : '' ?>">Berita</a>
            <a href="/sigma_jtik/admin/dokumen/index.php" class="<?= strpos($_SERVER['PHP_SELF'], 'dokumen') !== false ? 'active' : '' ?>">Dokumen</a>
            <a href="/sigma_jtik/admin/link/index.php" class="<?= strpos($_SERVER['PHP_SELF'], 'link') !== false ? 'active' : '' ?>">Link Sistem</a>
            <a href="/sigma_jtik/admin/laporan/index.php" class="<?= strpos($_SERVER['PHP_SELF'], 'laporan') !== false ? 'active' : '' ?>">Laporan</a>
            <a href="/sigma_jtik/admin/pengumuman/index.php" class="<?= strpos($_SERVER['PHP_SELF'], 'pengumuman') !== false ? 'active' : '' ?>">Pengumuman</a>
            <a href="/sigma_jtik/admin/pesan/pesan.php" class="<?= strpos($_SERVER['PHP_SELF'], 'pesan') !== false ? 'active' : '' ?>">Instruksi</a>
        </div>

        <div class="nav-right">
            <div class="user-info">
                <span>Halo, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></span>
                <a href="/sigma_jtik/logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="fa-solid fa-right-from-bracket"></i>Logout</a>
            </div>
        </div>
    </div>
</nav>
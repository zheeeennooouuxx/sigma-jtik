<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="/sigma_jtik/kaprodi/components/navbar.css">

<nav class="admin-navbar">
    <div class="nav-wrapper">
        <div class="nav-left">
            <div class="logo-badge">SIGMA</div>
            <div class="logo-text">
                <span class="app-name">Sistem Informasi Gerbang Manajemen Akademik</span>
                <span class="panel-tag">KAPRODI PANEL</span>
            </div>
        </div>

        <div class="nav-right">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div class="user-details">
                    <span class="user-name"><?= $_SESSION['nama'] ?? 'User'; ?></span>
                    <span class="user-role">Kepala Program Studi</span>
                </div>
                <div class="nav-divider"></div>
                <a href="/sigma_jtik/logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="nav-spacer"></div>
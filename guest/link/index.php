<?php
include '../../koneksi.php';

$q_sistem = mysqli_query($conn, "
    SELECT * FROM link_sistem 
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi - JTIK UNM</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #121f2d;
            --accent: #e67e22;
            --bg: #f8fafc;
            --white: #ffffff;
            --sidebar-w: 280px;
            --success: #10b981;
            --danger: #ef4444;
        }

        /* ... CSS sebelumnya tetap dipertahankan ... */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: #1e293b; line-height: 1.6; }

        .sidebar-nav { position: fixed; top: 0; left: calc(-1 * var(--sidebar-w)); width: var(--sidebar-w); height: 100%; background: var(--primary); color: white; z-index: 2000; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1); padding: 30px 20px; }
        .sidebar-nav.active { left: 0; }
        .sidebar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; color: rgba(255,255,255,0.8); text-decoration: none; padding: 12px 15px; border-radius: 10px; transition: 0.3s; font-size: 14px; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active-menu { background: rgba(255,255,255,0.1); color: white; transform: translateX(5px); }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); display: none; z-index: 1500; }
        .overlay.active { display: block; }

        header { background: linear-gradient(135deg, var(--primary) 0%, #1a2a3a 100%); color: white; padding: 60px 5%; text-align: center; position: relative; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .burger-btn { position: absolute; top: 25px; left: 5%; background: rgba(255,255,255,0.1); border: none; color: white; padding: 12px; border-radius: 10px; cursor: pointer; font-size: 18px; }
        header h2 { font-size: 28px; font-weight: 800; margin-bottom: 8px; }

        .container { max-width: 1200px; margin: 40px auto; padding: 0 5% 60px; display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; }
        .card { background: var(--white); border-radius: 20px; padding: 30px; border: 1px solid rgba(0,0,0,0.03); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: 0.3s; display: flex; flex-direction: column; position: relative; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }

        .sys-icon { width: 50px; height: 50px; background: #f1f5f9; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--primary); margin-bottom: 20px; }
        .status-pill { position: absolute; top: 30px; right: 30px; font-size: 10px; font-weight: 800; text-transform: uppercase; padding: 4px 12px; border-radius: 20px; }
        .status-pill.aktif { background: #dcfce7; color: #166534; }
        .status-pill.nonaktif { background: #fee2e2; color: #991b1b; }

        .card h3 { font-size: 18px; font-weight: 700; margin-bottom: 12px; color: var(--primary); }
        .card p { font-size: 14px; color: #64748b; margin-bottom: 25px; flex-grow: 1; }

        /* --- STYLING BARU UNTUK TOMBOL AKSI --- */
        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .btn-link {
            flex-grow: 1;
            background: var(--primary); color: white;
            text-decoration: none; padding: 14px; border-radius: 12px;
            text-align: center; font-size: 14px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: 0.3s;
        }
        .btn-link:hover { background: var(--accent); transform: scale(1.02); }
        
        .btn-link.disabled { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; pointer-events: none; }

        .btn-report {
            background: #fff1f2;
            color: var(--danger);
            text-decoration: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            border: 1px solid #ffe4e6;
        }
        .btn-report:hover {
            background: var(--danger);
            color: white;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            header h2 { font-size: 24px; }
            .container { grid-template-columns: 1fr; gap: 20px; }
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<aside class="sidebar-nav" id="sidebarMenu">
    <div class="sidebar-header">
        <h3 style="font-weight: 800; color: white;">SIGMA JTIK</h3>
        <button id="closeSidebar" style="background:none; border:none; color:white; font-size:24px; cursor:pointer;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../../index.php"><i class="fa-solid fa-house"></i> Beranda</a></li>
        <li><a href="../berita/index.php"><i class="fa-solid fa-newspaper"></i> Berita Jurusan</a></li>
        <li><a href="../dokumen/index.php"><i class="fa-solid fa-file-pdf"></i> Dokumen Akademik</a></li>
        <li><a href="index.php" class="active-menu"><i class="fa-solid fa-network-wired"></i> Sistem Informasi</a></li>
        <li><a href="../pengumuman/index.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
        
        <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../login.php"><i class="fa-solid fa-right-to-bracket"></i> Login Admin</a>
        </li>
    </ul>
</aside>

<header>
    <button class="burger-btn" id="openSidebar"><i class="fa-solid fa-bars"></i></button>
    <h2>Sistem Informasi</h2>
    <p>Portal Layanan & Aplikasi Digital JTIK UNM</p>
</header>

<div class="container">

<?php if(mysqli_num_rows($q_sistem) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($q_sistem)){ 
        $isAktif = ($row['status'] == 'aktif');
    ?>
        <div class="card">
            <div class="sys-icon">
                <i class="fa-solid fa-window-restore"></i>
            </div>
            
            <span class="status-pill <?= $isAktif ? 'aktif' : 'nonaktif' ?>">
                <?= $isAktif ? 'Online' : 'Offline' ?>
            </span>

            <h3><?= htmlspecialchars($row['nama_sistem']) ?></h3>

            <p>
                <?= htmlspecialchars($row['deskripsi'] ?: 'Tidak ada deskripsi untuk sistem ini.') ?>
            </p>

            <div class="card-actions">
                <a class="btn-link <?= $isAktif ? '' : 'disabled' ?>" 
                   href="<?= htmlspecialchars($row['url']) ?>" 
                   target="_blank">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> 
                    <?= $isAktif ? 'Buka Layanan' : 'Layanan Maintenance' ?>
                </a>

                <a href="lapor_error.php?id_link=<?= $row['id_link']; ?>&tipe=sistem" 
                   class="btn-report" 
                   title="Laporkan Kendala Akses">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </a>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <div style="grid-column: 1/-1; text-align: center; padding: 100px; color: #94a3b8;">
        <i class="fa-solid fa-server" style="font-size: 50px; margin-bottom: 20px; display: block; opacity: 0.2;"></i>
        <p>Belum ada sistem informasi yang terdaftar.</p>
    </div>
<?php } ?>

</div>

<script>
    const sidebar = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('overlay');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    function toggleSidebar() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }

    openBtn.onclick = toggleSidebar;
    closeBtn.onclick = toggleSidebar;
    overlay.onclick = toggleSidebar;
</script>

</body>
</html>
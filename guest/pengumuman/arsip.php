<?php
include '../../koneksi.php';

// Query Pengumuman
$q_pengumuman = mysqli_query($conn, "
    SELECT * FROM pengumuman
    WHERE status = 'nonaktif'
    ORDER BY tanggal_publish DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - JTIK UNM</title>
    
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

        * {
            box-sizing: border-box;
            margin: 0; padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: #1e293b;
            line-height: 1.6;
        }

        /* --- SIDEBAR --- */
        .sidebar-nav {
            position: fixed;
            top: 0; left: calc(-1 * var(--sidebar-w));
            width: var(--sidebar-w); height: 100%;
            background: var(--primary); color: white;
            z-index: 2000; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 30px 20px;
        }
        .sidebar-nav.active { left: 0; }

        .sidebar-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu li a {
            display: flex; align-items: center; gap: 15px;
            color: rgba(255,255,255,0.8); text-decoration: none;
            padding: 12px 15px; border-radius: 10px; transition: 0.3s;
        }
        .sidebar-menu li a:hover { background: rgba(255,255,255,0.1); color: white; transform: translateX(5px); }

        .overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);
            display: none; z-index: 1500;
        }
        .overlay.active { display: block; }

        /* --- HEADER --- */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #1a2a3a 100%);
            color: white; padding: 60px 5%; text-align: center;
            position: relative; box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .burger-btn {
            position: absolute; top: 25px; left: 5%;
            background: rgba(255,255,255,0.1); border: none;
            color: white; padding: 12px; border-radius: 10px;
            cursor: pointer; font-size: 18px;
        }

        header h2 { font-size: 28px; font-weight: 800; margin-bottom: 8px; }

        /* --- CONTENT --- */
        .container {
            max-width: 1000px; margin: 40px auto;
            padding: 0 5% 60px;
            display: grid; grid-template-columns: 1fr;
            gap: 20px;
        }

        .card {
            background: var(--white); border-radius: 16px;
            padding: 25px; border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: 0.3s; cursor: pointer;
            position: relative;
        }
        .card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }

        .date { font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }

        .badge {
            font-size: 10px; font-weight: 800; text-transform: uppercase;
            padding: 4px 12px; border-radius: 20px; margin-bottom: 15px; display: inline-block;
        }
        .badge.aktif { background: #dcfce7; color: #166534; }
        .badge.nonaktif { background: #fee2e2; color: #991b1b; }

        .card h3 { font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 10px; }
        .card p.preview { font-size: 14px; color: #475569; }

        /* EXPAND LOGIC */
        .detail {
            max-height: 0; overflow: hidden; opacity: 0;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-top: 0px solid #f1f5f9;
        }

        .card.active .detail {
            max-height: 1000px; opacity: 1;
            margin-top: 20px; padding-top: 20px;
            border-top-width: 1px;
        }

        .card.active .preview { display: none; }

        .card-footer {
            margin-top: 20px; display: flex; justify-content: space-between; align-items: center;
        }
        
        .expiry-info { font-size: 12px; color: #94a3b8; font-style: italic; }

        .expand-icon { color: var(--primary); transition: 0.3s; }
        .card.active .expand-icon { transform: rotate(180deg); }

        .empty { text-align: center; padding: 100px; color: #94a3b8; }

        @media (max-width: 768px) {
            header h2 { font-size: 24px; }
            .container { padding: 0 20px 60px; }
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>
<aside class="sidebar-nav" id="sidebarMenu">
    <div class="sidebar-header">
        <h3 style="font-weight: 800;">SIGMA JTIK</h3>
        <button id="closeSidebar" style="background:none; border:none; color:white; font-size:24px; cursor:pointer;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../../index.php"><i class="fa-solid fa-house"></i> Beranda</a></li>
        <li><a href="../berita/index.php"><i class="fa-solid fa-newspaper"></i> Berita Jurusan</a></li>
        <li><a href="../dokumen/index.php"><i class="fa-solid fa-file-pdf"></i> Dokumen Akademik</a></li>
        <li><a href="../link/index.php"><i class="fa-solid fa-network-wired"></i> Sistem Informasi</a></li>
        <li><a href="index.php" style="background: rgba(255,255,255,0.1); color: white;"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
        <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../login.php"><i class="fa-solid fa-right-to-bracket"></i> Login Admin</a>
        </li>
    </ul>
</aside>

<header>
    <button class="burger-btn" id="openSidebar"><i class="fa-solid fa-bars"></i></button>
    <h2>Pusat Arsip Pengumuman</h2>
    <p>Informasi kegiatan dan kebijakan JTIK UNM</p>
</header>

<div class="container">

<?php if(mysqli_num_rows($q_pengumuman) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($q_pengumuman)){ ?>
        <div class="card" onclick="toggleCard(this)">
            <div class="date">
                <i class="fa-regular fa-calendar-check"></i> 
                <?= date('d F Y', strtotime($row['tanggal_publish'])) ?>
            </div>

            <span class="badge <?= ($row['status'] == 'aktif') ? 'aktif' : 'nonaktif' ?>">
                <?= ($row['status'] == 'aktif') ? 'Aktif' : 'Selesai' ?>
            </span>

            <h3><?= htmlspecialchars($row['judul']) ?></h3>

            <p class="preview">
                <?= htmlspecialchars(substr($row['isi'], 0, 120)) ?>...
                <span style="color:var(--accent); font-weight:600; font-size:12px; margin-left:5px;">Baca Selengkapnya</span>
            </p>

            <div class="detail">
                <p style="color: #334155; font-size: 15px;"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                
                <div class="card-footer">
                    <span class="expiry-info">
                        <i class="fa-regular fa-clock"></i> Berlaku hingga: <?= date('d M Y', strtotime($row['tanggal_berakhir'])) ?>
                    </span>
                    <div class="expand-icon"><i class="fa-solid fa-chevron-down"></i></div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="empty">
        <i class="fa-solid fa- megaphone" style="font-size: 50px; margin-bottom: 20px; display: block; opacity: 0.2;"></i>
        <p>Belum ada pengumuman untuk saat ini.</p>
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

    function toggleCard(el) {
        el.classList.toggle('active');
    }

    openBtn.onclick = toggleSidebar;
    closeBtn.onclick = toggleSidebar;
    overlay.onclick = toggleSidebar;
</script>

</body>
</html>
<?php
include '../../koneksi.php';

// Query Dokumen dengan JOIN Kategori agar nama kategori muncul (bukan ID-nya saja)
$q_dokumen = mysqli_query($conn, "
    SELECT d.*, k.nama_kategori 
    FROM dokumen d
    LEFT JOIN kategori_dokumen k ON d.id_kategori = k.id_kategori
    ORDER BY d.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen Akademik - JTIK UNM</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #121f2d;
            --accent: #e67e22;
            --bg: #f8fafc;
            --white: #ffffff;
            --sidebar-w: 280px;
            --danger: #e11d48;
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

        /* --- SIDEBAR STYLE --- */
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
            font-size: 14px;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active-menu { 
            background: rgba(255,255,255,0.1); 
            color: white; 
            transform: translateX(5px); 
        }

        .overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);
            display: none; z-index: 1500;
        }
        .overlay.active { display: block; }

        /* --- HEADER --- */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #001a33 100%);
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
            max-width: 1200px; margin: 40px auto;
            padding: 0 5% 60px;
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .card {
            background: var(--white); border-radius: 16px;
            padding: 25px; border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: 0.3s; display: flex; flex-direction: column;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 15px 25px -5px rgba(0,0,0,0.1); }

        .file-icon { font-size: 40px; color: #ef4444; margin-bottom: 20px; }

        .tag {
            display: inline-block; background: #f1f5f9;
            color: #64748b; padding: 4px 10px; border-radius: 6px;
            font-size: 11px; font-weight: 700; margin-bottom: 12px;
            text-transform: uppercase;
        }

        .card h3 { font-size: 17px; font-weight: 700; margin-bottom: 12px; color: var(--primary); }
        .card p { font-size: 14px; color: #64748b; margin-bottom: 20px; flex-grow: 1; }

        /* Layout Tombol Aksi */
        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .btn-download {
            flex-grow: 1;
            background: var(--primary); color: white;
            text-decoration: none; padding: 12px; border-radius: 10px;
            text-align: center; font-size: 14px; font-weight: 600;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: 0.3s;
        }
        .btn-download:hover { background: var(--accent); }

        .btn-report {
            background: #fff1f2;
            color: var(--danger);
            text-decoration: none; padding: 12px; border-radius: 10px;
            font-size: 14px; display: flex; align-items: center;
            justify-content: center; transition: 0.3s;
            border: 1px solid #ffe4e6;
        }
        .btn-report:hover {
            background: var(--danger);
            color: white;
        }

        .empty { grid-column: 1/-1; text-align: center; padding: 80px; color: #94a3b8; }

        @media (max-width: 768px) {
            header h2 { font-size: 22px; }
            .container { grid-template-columns: 1fr; }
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
        <li><a href="index.php" class="active-menu"><i class="fa-solid fa-file-pdf"></i> Dokumen Akademik</a></li>
        <li><a href="../link/index.php"><i class="fa-solid fa-network-wired"></i> Sistem Informasi</a></li>
        <li><a href="../pengumuman/index.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
        
        <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../login.php"><i class="fa-solid fa-right-to-bracket"></i> Login Admin</a>
        </li>
    </ul>
</aside>

<header>
    <button class="burger-btn" id="openSidebar"><i class="fa-solid fa-bars"></i></button>
    <h2>Repositori Dokumen</h2>
    <p>Akses berkas administrasi dan akademik JTIK UNM</p>
</header>

<div class="container">

<?php if(mysqli_num_rows($q_dokumen) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($q_dokumen)){ ?>
        <div class="card">
            <div class="file-icon"><i class="fa-solid fa-file-pdf"></i></div>
            
            <span class="tag">
                <i class="fa-solid fa-folder-open"></i> <?= htmlspecialchars($row['nama_kategori'] ?? 'Umum') ?>
            </span>

            <h3><?= htmlspecialchars($row['nama_dokumen']) ?></h3>

            <p>
                <?= htmlspecialchars(substr($row['deskripsi'], 0, 100)) ?>...
            </p>

            <div class="card-actions">
                <a class="btn-download" href="<?= htmlspecialchars($row['link_drive']) ?>" target="_blank">
                    <i class="fa-solid fa-cloud-arrow-down"></i> Lihat
                </a>
                
                <a href="lapor_error.php?id_link=<?= $row['id_dokumen']; ?>" class="btn-report" title="Lapor Link Error">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </a>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="empty">
        <i class="fa-solid fa-file-circle-xmark" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
        <p>Belum ada dokumen yang diunggah.</p>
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
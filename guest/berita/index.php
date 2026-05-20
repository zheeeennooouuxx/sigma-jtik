<?php
include '../../koneksi.php';

// Query Berita
$q_berita = mysqli_query($conn, "
    SELECT * FROM berita 
    WHERE status = 'aktif'
    ORDER BY tanggal_publish DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita JTIK UNM</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #121f2d;
            --accent: #e67e22;
            --bg: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --sidebar-w: 280px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            line-height: 1.6;
            transition: 0.3s;
        }

        /* --- Sidebar Styles --- */
        .sidebar {
            position: fixed;
            top: 0;
            left: calc(-1 * var(--sidebar-w));
            width: var(--sidebar-w);
            height: 100%;
            background: var(--primary);
            color: white;
            z-index: 2000;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 30px 20px;
            box-shadow: 10px 0 30px rgba(0,0,0,0.2);
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h3 { font-size: 20px; font-weight: 800; }

        .close-sidebar {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        .sidebar-menu { list-style: none; }

        .sidebar-menu li { margin-bottom: 10px; }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 10px;
            font-weight: 500;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Highlight menu aktif */
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            z-index: 1500;
            backdrop-filter: blur(4px);
        }

        .overlay.active { display: block; }

        /* --- Header & Burger --- */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #001a33 100%);
            color: var(--white);
            padding: 80px 5% 60px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .burger-menu {
            position: absolute;
            top: 30px;
            left: 5%;
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 20px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .burger-menu:hover { background: rgba(255,255,255,0.2); }

        header h2 { font-size: 32px; font-weight: 800; margin-bottom: 10px; }

        /* --- Container & Cards --- */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 5% 60px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        .card-img { height: 200px; position: relative; overflow: hidden; background: #eee; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .card:hover .card-img img { transform: scale(1.1); }

        .category-badge {
            position: absolute; top: 15px; left: 15px;
            background: var(--accent); color: white;
            padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
        }

        .card-content { padding: 24px; flex-grow: 1; }
        .date { font-size: 12px; color: var(--text-muted); margin-bottom: 12px; display: flex; align-items: center; gap: 6px; }
        .card h3 { font-size: 18px; font-weight: 700; margin-bottom: 12px; line-height: 1.4; height: 50px; overflow: hidden; }
        .card p { font-size: 14px; color: var(--text-muted); margin-bottom: 20px; }

        .readmore {
            display: flex; align-items: center; gap: 8px;
            color: var(--primary); text-decoration: none; font-weight: 700; font-size: 14px;
        }

        .readmore:hover { color: var(--accent); }

        @media (max-width: 768px) {
            header h2 { font-size: 24px; }
            .burger-menu span { display: none; }
        }

        .card-img img {
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .empty-state {
            grid-column:1/-1;
            text-align:center;
            padding:100px;
            color:#94a3b8;
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3 style="color: white;">SIGMA JTIK</h3>
        <button class="close-sidebar" id="closeSidebar"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../../index.php"><i class="fa-solid fa-house"></i> Beranda</a></li>
        <li><a href="index.php" class="active"><i class="fa-solid fa-newspaper"></i> Berita Jurusan</a></li>
        <li><a href="../dokumen/index.php"><i class="fa-solid fa-file-pdf"></i> Dokumen Akademik</a></li>
        <li><a href="../link/index.php"><i class="fa-solid fa-network-wired"></i> Sistem Informasi</a></li>
        <li><a href="../pengumuman/index.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
        
        <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../login.php"><i class="fa-solid fa-right-to-bracket"></i> Login Admin</a>
        </li>
    </ul>
</aside>

<header>
    <button class="burger-menu" id="openSidebar">
        <i class="fa-solid fa-bars"></i>
    </button>
    <h2>Warta Kampus JTIK</h2>
    <p>Informasi Resmi & Seputar Kegiatan Akademik</p>
</header>

<div class="container">

<?php if(mysqli_num_rows($q_berita) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($q_berita)){ 
        $kategori = isset($row['kategori']) ? $row['kategori'] : "Berita Utama";
        $gambar = !empty($row['gambar']) ? "../../assets/img/berita/".$row['gambar'] : "https://via.placeholder.com/400x250";
    ?>
        <article class="card">
            <div class="card-img">
                <span class="category-badge"><?= $kategori ?></span>
                <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
            </div>
            <div class="card-content">
                <div class="date"><i class="fa-regular fa-calendar"></i> <?= date('d F Y', strtotime($row['tanggal_publish'])) ?></div>
                <h3><?= htmlspecialchars($row['judul']) ?></h3>
                <p><?= htmlspecialchars(substr($row['isi'], 0, 120)) ?>...</p>
                <div style="margin-top:auto; padding-top:15px; border-top:1px solid #eee;">
                    <a class="readmore" href="detail_berita.php?id=<?= $row['id_berita'] ?>">
                        Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </article>
    <?php } ?>
<?php } else { ?>
    <div class="empty" style="grid-column: 1/-1; text-align: center; padding: 100px; color: #94a3b8;">
        <i class="fa-solid fa-newspaper" style="font-size: 50px; margin-bottom: 20px; display: block; opacity: 0.2;"></i>
        <p>Belum ada berita terbaru.</p>
    </div>
<?php } ?>

</div>

<script>
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }

    openBtn.addEventListener('click', toggleSidebar);
    closeBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>

</body>
</html>
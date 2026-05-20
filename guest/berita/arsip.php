<?php
include '../../koneksi.php';

// Ambil data yang berstatus arsip
$q_arsip = mysqli_query($conn, "
    SELECT * FROM berita 
    WHERE status = 'arsip'
    ORDER BY tanggal_publish DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Berita - SIGMA</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #121f2d;
            --accent: #e67e22;
            --bg: #f8fafc;
            --white: #ffffff;
            --sidebar-w: 280px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: #1e293b; }

        /* --- SIDEBAR LAMA (Sesuai kode awalmu) --- */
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
        }

        .sidebar.active { left: 0; }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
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
            transition: 0.3s;
        }

        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            z-index: 1500;
            backdrop-filter: blur(4px);
        }
        .overlay.active { display: block; }

        /* --- HEADER --- */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #001a33 100%);
            color: white;
            padding: 80px 5% 60px;
            text-align: center;
            position: relative;
        }

        .burger-menu {
            position: absolute; top: 30px; left: 5%;
            background: rgba(255,255,255,0.1);
            border: none; color: white; padding: 12px;
            border-radius: 12px; cursor: pointer;
        }

        /* --- CONTENT CARDS --- */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 5% 60px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: 0.3s;
            opacity: 0.9;
        }

        .card:hover { transform: translateY(-5px); opacity: 1; }
        .card-img { height: 200px; background: #eee; filter: grayscale(40%); }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }

        .card-content { padding: 20px; flex-grow: 1; }
        .date { font-size: 12px; color: #64748b; margin-bottom: 10px; }
        .card h3 { font-size: 18px; font-weight: 700; margin-bottom: 10px; }
        .readmore { color: var(--primary); text-decoration: none; font-weight: 700; font-size: 14px; }
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<!-- Sidebar Lama Kamu -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3 style="color: white;">SIGMA JTIK</h3>
        <button class="close-sidebar" id="closeSidebar" style="background:none; border:none; color:white; font-size:20px; cursor:pointer;">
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
    <button class="burger-menu" id="openSidebar"><i class="fa-solid fa-bars"></i></button>
    <h2>Arsip Berita</h2>
    <p>Kumpulan informasi yang telah diarsipkan</p>
</header>

<div class="container">
    <?php if(mysqli_num_rows($q_arsip) > 0){ ?>
        <?php while($row = mysqli_fetch_assoc($q_arsip)){ 
            $gambar = !empty($row['gambar']) ? "../../assets/img/berita/".$row['gambar'] : "https://via.placeholder.com/400x250";
        ?>
            <article class="card">
                <div class="card-img"><img src="<?= $gambar ?>"></div>
                <div class="card-content">
                    <div class="date"><?= date('d F Y', strtotime($row['tanggal_publish'])) ?></div>
                    <h3><?= htmlspecialchars($row['judul']) ?></h3>
                    <a class="readmore" href="detail_arsip.php?id=<?= $row['id_berita'] ?>">Detail Arsip →</a>
                </div>
            </article>
        <?php } ?>
    <?php } else { ?>
        <p style="grid-column: 1/-1; text-align: center; padding: 50px; color: #94a3b8;">Belum ada berita yang diarsipkan.</p>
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
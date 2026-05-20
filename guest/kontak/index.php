<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - SIGMA JTIK</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #121f2d;
            --accent: #e67e22;
            --bg: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --sidebar-w: 280px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: var(--text-main); line-height: 1.6; }

        /* --- SIDEBAR STYLE --- */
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
            padding: 30px 25px;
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
            border-radius: 12px;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        /* Burger Button */
        .burger-menu {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            z-index: 1500;
            backdrop-filter: blur(4px);
        }
        .overlay.active { display: block; }

        /* --- MAIN CONTENT LAYOUT --- */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #001a33 100%);
            color: white;
            padding: 100px 5% 80px;
            text-align: center;
        }

        .container {
            max-width: 1100px;
            margin: -60px auto 60px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 30px;
        }

        .contact-card, .map-card {
            background: var(--white);
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .contact-card { padding: 40px; }

        .info-item { display: flex; gap: 20px; margin-bottom: 30px; }
        .info-icon {
            width: 52px; height: 52px; background: #f1f5f9; color: var(--primary);
            border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;
        }

        .info-text h3 { font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); margin-bottom: 5px; }
        .info-text p { font-size: 16px; font-weight: 600; color: var(--text-main); }
        .info-text a { color: var(--primary); text-decoration: none; }

        iframe { width: 100%; height: 100%; border: none; min-height: 450px; }

        @media (max-width: 992px) {
            .container { grid-template-columns: 1fr; margin-top: 20px; }
        }
    </style>
</head>
<body>

<!-- Overlay & Sidebar -->
<div class="overlay" id="overlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3 style="color: white; font-weight: 800;">SIGMA JTIK</h3>
        <button id="closeSidebar" style="background:none; border:none; color:white; font-size:24px; cursor:pointer;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../../index.php"><i class="fa-solid fa-house"></i> Beranda</a></li>
        <li><a href="../berita/index.php"><i class="fa-solid fa-newspaper"></i> Berita Jurusan</a></li>
        <li><a href="../dokumen/index.php"><i class="fa-solid fa-file-pdf"></i> Dokumen Akademik</a></li>
        <li><a href="../pengumuman/index.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
        <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../login.php"><i class="fa-solid fa-right-to-bracket"></i> Login Admin</a>
        </li>
    </ul>
</aside>

<!-- Burger Menu Button -->
<button class="burger-menu" id="openSidebar">
    <i class="fa-solid fa-bars"></i>
</button>

<header>
    <h1>Hubungi Kami</h1>
    <p>Informasi Lokasi dan Kontak Resmi Jurusan</p>
</header>
<br><br><br>
<div class="container">
    <div class="contact-card">
        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 22px; color: var(--primary); margin-bottom: 5px;">Jurusan Teknik Informatika dan Komputer</h2>
            <p style="color: var(--accent); font-weight: 700;">Universitas Negeri Makassar</p>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div class="info-text">
                <h3>Alamat Kampus</h3>
                <p>Kampus Parang Tambung Makassar<br>Jl. Daeng Tata Raya, Kode Pos: 90224</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
            <div class="info-text">
                <h3>Telepon & Fax</h3>
                <p>Telp: <a href="tel:+6281283200063">+62 812-8320-0063</a></p>
                <p>Fax: (0411) 861507</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
            <div class="info-text">
                <h3>Email Resmi</h3>
                <p><a href="mailto:tik@unm.ac.id">tik@unm.ac.id</a></p>
            </div>
        </div>
    </div>

    <div class="map-card">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3973.5414594635!2d119.421111!3d-5.185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbee293f0b2f3d1%3A0x6a2c38d388301548!2sFakultas%20Teknik%20UNM%20Parang%20Tambung!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>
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
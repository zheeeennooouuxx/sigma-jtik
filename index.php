<?php
session_start(); // Wajib di baris pertama
include 'koneksi.php';

// --- 1. LOGIKA PROSES VERIFIKASI ---
if (isset($_POST['verifikasi_google'])) {
    $captcha = $_POST['g-recaptcha-response'];
    $secretKey = "6LfVANksAAAAAHe3rjcdRoluBWqJXwGYJ3MEbnIg";
    
    // Kirim data ke API Google
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$captcha");
    $responseKeys = json_decode($response, true);

    if ($responseKeys["success"]) {
        $_SESSION['user_verified'] = true;
        header("Location: index.php"); // Refresh ke halaman utama setelah sukses
        exit;
    } else {
        $error = "Silakan centang reCAPTCHA dengan benar.";
    }
}

// --- 2. CEK STATUS: TAMPILKAN GERBANG JIKA BELUM VERIFIKASI ---
if (!isset($_SESSION['user_verified'])) {
?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Verifikasi Keamanan - SIGMA</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <style>
            body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .gate-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; }
            h1 { color: #121f2d; margin-bottom: 10px; }
            p { color: #64748b; font-size: 14px; margin-bottom: 25px; }
            .captcha-container { display: flex; justify-content: center; margin-bottom: 20px; }
            button { width: 100%; padding: 12px; background: #121f2d; color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; }
            button:hover { background: #e67e22; }
        </style>
    </head>
    <body>
        <div class="gate-card">
            <h1>SIGMA JTIK</h1>
            <p>Selesaikan verifikasi untuk mengakses portal.</p>
            <?php if(isset($error)) echo "<p style='color:#ef4444; font-size:12px; margin-bottom:10px;'>$error</p>"; ?>
            <form method="POST">
                <div class="captcha-container">
                    <div class="g-recaptcha" data-sitekey="6LfVANksAAAAAF39TdnY7HP2pJLi4EaB_OItERUR"></div>
                </div>
                <button type="submit" name="verifikasi_google">Lanjutkan ke Website</button>
            </form>
        </div>
    </body>
    </html>
<?php
    exit; // Berhenti di sini, kode website di bawah tidak akan dieksekusi bot
}

// --- 3. KODE WEBSITE ASLI (HANYA JALAN JIKA SUDAH VERIFIKASI) ---
$q_dokumen = mysqli_query($conn, "SELECT * FROM dokumen ORDER BY created_at DESC");
$dokumen_list = [];
while($row = mysqli_fetch_assoc($q_dokumen)){ $dokumen_list[] = $row; }

$q_sistem = mysqli_query($conn, "SELECT * FROM link_sistem ORDER BY created_at DESC");
$sistem_list = [];
while($row = mysqli_fetch_assoc($q_sistem)){ $sistem_list[] = $row; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGMA - JTIK UNM</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="sidebar-overlay" id="overlay"></div>
    <header>
        <div class="top-bar">
            <div class="logo-section">
                <img src="assets/logo.jpg" alt="SIGMA Logo" class="logo">
                <div class="logo-text">
                    <h1>SIGMA</h1>
                    <p>Sistem Informasi Gerbang Manajemen Akademik</p>
                </div>
            </div>
            <a href="login.php" style="text-decoration: none;">
                <button class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> LOGIN</button>
            </a>
        </div>
        <nav>
    <div class="menu-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>

    <ul id="nav-list">
        <li class="sidebar-brand" style="display:none; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);">
            <h2 style="color: white; font-size: 20px; font-weight: 800;">SIGMA JTIK</h2>
            <p style="color: rgba(255,255,255,0.5); font-size: 10px;">Menu Navigasi</p>
        </li>

        <li><a href="index.php" class="active"><i class="fa-solid fa-house"></i> Beranda</a></li>
        <li><a href="guest/berita/index.php"><i class="fa-solid fa-newspaper"></i> Berita Jurusan</a></li>
        
        <li class="dropdown">
            <a href="guest/dokumen/index.php"><i class="fa-solid fa-file-pdf"></i> Dokumen Akademik ▾</a>
            <div class="dropdown-menu">
                <?php if(count($dokumen_list) > 0): foreach($dokumen_list as $doc): ?>
                    <a href="<?= htmlspecialchars($doc['link_drive']) ?>" target="_blank">📄 <?= htmlspecialchars($doc['nama_dokumen']) ?></a>
                <?php endforeach; else: ?>
                    <a href="#">Tidak ada dokumen</a>
                <?php endif; ?>
            </div>
        </li>

        <li class="dropdown">
            <a href="guest/link/index.php"><i class="fa-solid fa-network-wired"></i> Sistem Informasi ▾</a>
            <div class="dropdown-menu">
                <?php if(count($sistem_list) > 0): foreach($sistem_list as $sys): ?>
                    <a href="<?= htmlspecialchars($sys['url']) ?>" target="_blank">⚙️ <?= htmlspecialchars($sys['nama_sistem']) ?></a>
                <?php endforeach; else: ?>
                    <a href="#">Tidak ada sistem</a>
                <?php endif; ?>
            </div>
        </li>

        <li><a href="guest/pengumuman/index.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
    </ul>

    <div class="search-box">
        <input type="text" id="globalSearch" placeholder="Cari informasi...">
    </div>
</nav>
    </header>

    <main class="container">
        <aside class="sidebar">
            <div class="search-item">
            <h3>Agenda Jurusan</h3>
            <?php
            $q_agenda = mysqli_query($conn, "SELECT * FROM pengumuman WHERE tipe = 'agenda_jurusan' ORDER BY id_pengumuman DESC LIMIT 2");
            if(mysqli_num_rows($q_agenda) > 0): while($row = mysqli_fetch_assoc($q_agenda)): ?>
                <div class="card" onclick="toggleCard(this)">
                    <span class="card-date"><i class="fa-regular fa-calendar-days"></i> <?= date('d M Y', strtotime($row['tanggal_publish'])) ?></span>
                    <h4><?= htmlspecialchars($row['judul']) ?></h4>
                    <p class="preview"><?= htmlspecialchars(substr($row['isi'], 0, 80)) ?>...</p>
                    <div class="detail">
                        <hr style="margin:10px 0; border:0.5px solid #eee;">
                        <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                        <small style="color:#888;">Status: <?= $row['status'] ?> | Berakhir: <?= date('d M Y', strtotime($row['tanggal_berakhir'])) ?></small>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <p style="font-size:13px; color:#999; padding-left:10px;">Belum ada agenda.</p>
            <?php endif; ?>
            </div>
        </aside>

        <section class="hero">
            <div class="hero-overlay">
                <img src="assets/unm.png" alt="UNM" style="width: 200px; margin-bottom: 20px;">
                <h2>Selamat Datang di <br> Jurusan Teknik Informatika dan Komputer <br> Universitas Negeri Makassar</h2>
            </div>
        </section>

        <aside class="sidebar">
            <div class="search-item">
            <h3>Prestasi Jurusan</h3>
            <?php
            $q_prestasi = mysqli_query($conn, "SELECT * FROM berita WHERE id_kategori_berita = 5 ORDER BY id_berita DESC LIMIT 2");
            if(mysqli_num_rows($q_prestasi) > 0): while($row = mysqli_fetch_assoc($q_prestasi)): ?>
                <div class="card" onclick="toggleCard(this)">
                    <span class="card-date"><i class="fa-solid fa-trophy" style="color:#ecc94b;"></i> <?= date('d M Y', strtotime($row['tanggal_publish'])) ?></span>
                    <h4><?= htmlspecialchars($row['judul']) ?></h4>
                    <p class="preview"><?= htmlspecialchars(substr($row['isi'], 0, 80)) ?>...</p>
                    <div class="detail">
                        <hr style="margin:10px 0; border:0.5px solid #eee;">
                        <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                        <small style="color:#888;">Dipublish: <?= date('d M Y', strtotime($row['tanggal_publish'])) ?></small>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <p style="font-size:13px; color:#999; padding-left:10px;">Belum ada data prestasi.</p>
            <?php endif; ?>
            </div>
        </aside>
    </main>

    <section class="bottom-nav">
        <div>
            <a href="guest/berita/arsip.php" style="text-decoration: none; color: #ffffff;">Berita Lainnya</a>
        </div>
        <div>
            <a href="guest/pengumuman/arsip.php" style="text-decoration: none; color: #ffffff;">Pengumuman</a>
        </div>
    </section>

    <footer>
        <div class="footer-left"><span><a href="https://unm.ac.id/" style="margin-left: 15px; color: #bdc3c7; text-decoration:none;"target="_blank">Universitas Negeri Makassar</a></span><a href="guest/kontak/index.php" style="margin-left: 15px; color: #bdc3c7; text-decoration:none;">Kontak</a></div>
        <div class="footer-right">Copyright &copy; NexaSystem | 2026</div>
    </footer>

    <script>
        const menuToggle = document.getElementById('mobile-menu');
        const navList = document.getElementById('nav-list');
        const overlay = document.getElementById('overlay');
        function toggleSidebar() {
            navList.classList.toggle('showing');
            menuToggle.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
        function toggleCard(el) { el.classList.toggle('active'); }
        document.getElementById('globalSearch').addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const items = document.querySelectorAll('.search-item');
            items.forEach(item => {
                item.style.display = item.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
<?php
include '../../koneksi.php';

// Ambil ID dan proteksi SQL Injection sederhana
$id = mysqli_real_escape_string($conn, $_GET['id'] ?? 0);

$q = mysqli_query($conn, "
    SELECT * FROM berita 
    WHERE id_berita = '$id' AND status = 'arsip'
");

$data = mysqli_fetch_assoc($q);

// Jika berita tidak ditemukan atau tidak aktif
if(!$data){
    echo "<script>alert('Berita tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['judul']) ?> - JTIK UNM</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #003366;
            --accent: #e67e22;
            --bg: #f8fafc;
            --white: #ffffff;
            --text-title: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-body);
            line-height: 1.8;
            padding-bottom: 60px;
        }

        /* --- Navbar Minimalis --- */
        .navbar {
            background: var(--white);
            padding: 15px 5%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .btn-back {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--accent);
            transform: translateX(-5px);
        }

        /* --- Article Container --- */
        .article-container {
            max-width: 900px;
            margin: 40px auto;
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        /* Hero Image */
        .featured-image {
            width: 100%;
            height: 450px;
            overflow: hidden;
            background: #e2e8f0;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Content Area */
        .content-padding {
            padding: 50px 60px;
        }

        .category-badge {
            background: rgba(230, 126, 34, 0.1);
            color: var(--accent);
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-title);
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .meta-info {
            display: flex;
            align-items: center;
            gap: 20px;
            color: var(--text-muted);
            font-size: 14px;
            padding-bottom: 30px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 30px;
        }

        .meta-info span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Article Text */
        .article-body {
            font-size: 17px;
            color: var(--text-body);
            white-space: pre-line; /* Menghargai baris baru dari database */
        }

        .article-body p {
            margin-bottom: 25px;
        }

        /* Share Section */
        .share-section {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .share-section span {
            font-weight: 700;
            font-size: 14px;
            color: var(--text-title);
        }

        .share-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: 0.3s;
            font-size: 18px;
        }

        .fb { background: #1877f2; }
        .wa { background: #25d366; }
        .tw { background: #1da1f2; }

        .share-btn:hover {
            transform: scale(1.1);
            filter: brightness(1.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .article-container { margin: 0; border-radius: 0; }
            .featured-image { height: 250px; }
            .content-padding { padding: 30px 20px; }
            h1 { font-size: 26px; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="arsip.php" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Arsip Berita
    </a>
</div>

<div class="article-container">
    <div class="featured-image">
        <?php 
            $gambar = !empty($data['gambar']) ? "../../assets/img/berita/".$data['gambar'] : "https://via.placeholder.com/900x500";
        ?>
        <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($data['judul']) ?>">
    </div>

    <div class="content-padding">
        <span class="category-badge">Informasi Kampus</span>
        
        <h1><?= htmlspecialchars($data['judul']) ?></h1>

        <div class="meta-info">
            <span><i class="fa-regular fa-calendar"></i> <?= date('d F Y', strtotime($data['tanggal_publish'])) ?></span>
            <span><i class="fa-regular fa-user"></i> Admin JTIK</span>
            <span><i class="fa-regular fa-eye"></i> Dibaca <?= rand(50, 500) ?> kali</span>
        </div>

        <article class="article-body">
            <?= nl2br(htmlspecialchars($data['isi'])) ?>
        </article>

        <div class="share-section">
            <span>Bagikan Berita:</span>
            <a href="#" id="shareWA" class="share-btn wa"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="#" id="shareFB" class="share-btn fb"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" id="shareTW" class="share-btn tw"><i class="fa-brands fa-twitter"></i></a>
        </div>
    </div>
</div>
</body>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ambil URL dan Judul halaman saat ini
        const postUrl = encodeURIComponent(window.location.href);
        const postTitle = encodeURIComponent(document.title);

        // Link WhatsApp
        document.getElementById('shareWA').href = `https://api.whatsapp.com/send?text=${postTitle}%20${postUrl}`;

        // Link Facebook
        document.getElementById('shareFB').href = `https://www.facebook.com/sharer/sharer.php?u=${postUrl}`;

        // Link Twitter (X)
        document.getElementById('shareTW').href = `https://twitter.com/intent/tweet?text=${postTitle}&url=${postUrl}`;
    });
</script>
</html>
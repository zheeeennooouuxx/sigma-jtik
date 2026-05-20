<?php
session_start();
include '../koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id_admin_log = $_SESSION['id_admin'];

include 'components/navbar.php';
include 'helpers/cek_link.php';

if(isset($_POST['cek_link'])){
    
    updateStatusLink($conn, 'link_sistem', 'id_link', 'url', 'status', 'last_checked');

    updateStatusLink($conn, 'dokumen', 'id_dokumen', 'link_drive', 'status_link', 'last_checked');

    echo "<script>alert('Cek link selesai!');</script>";
}

/** 1. QUERY RINGKASAN DATA */
$jml_dokumen = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM dokumen"))['total'] ?? 0;
$jml_berita  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita"))['total'] ?? 0;
$jml_laporan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_link_error"))['total'] ?? 0;
$jml_belum   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_link_error WHERE status IN ('menunggu', 'diproses')"))['total'] ?? 0;
$jml_link    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM link_sistem"))['total'] ?? 0;

/** 2. QUERY PESAN TERBARU (NOTIFIKASI QUICK VIEW) */
$query_pesan_quick = mysqli_query($conn, "
    SELECT p.*, a.nama as pengirim 
    FROM pesan_kaprodi p 
    JOIN admin a ON p.id_kaprodi = a.id_admin 
    WHERE p.id_admin = '$id_admin_log' AND p.status = 'terkirim' 
    ORDER BY p.waktu DESC LIMIT 1
");
$pesan_notif = mysqli_fetch_assoc($query_pesan_quick);

/** 3. QUERY TREN LAPORAN */
$query_tren = "SELECT DATE_FORMAT(tanggal_lapor, '%M') as bulan, COUNT(*) as jumlah 
               FROM laporan_link_error GROUP BY MONTH(tanggal_lapor) 
               ORDER BY tanggal_lapor ASC LIMIT 6";
$result_tren = mysqli_query($conn, $query_tren);
$labels_bulan = []; $data_jumlah = [];
while($row = mysqli_fetch_assoc($result_tren)) {
    $labels_bulan[] = $row['bulan'];
    $data_jumlah[] = $row['jumlah'];
}
if(empty($labels_bulan)) {
    $labels_bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
    $data_jumlah = [0, 0, 0, 0, 0, 0];
}
$labels_json = json_encode($labels_bulan);
$data_json = json_encode($data_jumlah);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SIGMA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; position: relative; }
        .header-title { padding: 30px 30px 10px; color: #2c3e50; }
        .dashboard { padding: 0 30px 30px; }
        
        /* 🔥 QUICK NOTIF AREA (Kanan Atas) */
        .quick-notif-area {
            position: absolute;
            top: 85px; 
            right: 30px;
            width: 340px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-end;
        }

        /* Tombol Riwayat Permanen */
        .history-shortcut {
            background: #6366f1;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
            margin-top: 0px;
        }
        .history-shortcut:hover { background: #4f46e5; transform: translateY(-2px); }
        
        .history-badge {
            background: #ef4444;
            color: white;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 10px;
            margin-left: 2px;
        }

        /* Pop-up Alert Pesan */
        .msg-alert {
            width: 100%;
            background: white; border-radius: 12px; padding: 15px; display: flex; gap: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-left: 4px solid #e67e22;
            position: relative; animation: slideIn 0.5s ease;
        }
        .msg-icon { font-size: 20px; color: #e67e22; position: relative; }
        .dot-pulse { position: absolute; top: -2px; right: -2px; height: 8px; width: 8px; background: #e74c3c; border-radius: 50%; border: 2px solid white; }
        .msg-from { font-size: 11px; font-weight: 800; text-transform: uppercase; color: #64748b; display: block; }
        .msg-text { margin: 4px 0; font-size: 13px; color: #2c3e50; line-height: 1.4; font-style: italic; }
        .msg-link { font-size: 11px; font-weight: bold; color: #3498db; text-decoration: none; }
        .close-notif { position: absolute; top: 5px; right: 10px; background: none; border: none; font-size: 18px; color: #cbd5e1; cursor: pointer; }

        /* Card Grid */
        .card-container { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px; margin-bottom: 30px; 
        }
        .card {
            background: white; padding: 25px; border-radius: 15px;
            text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .card:hover { transform: translateY(-5px); }
        .card h3 { color: #888; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .card h2 { margin: 0; font-size: 32px; color: #2c3e50; }
        .btn-manage { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; font-size: 12px; font-weight: bold; }

        .charts-main-container { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        .chart-box { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .btn-cek {
            background: #10b981;
            color: white;
            padding: 8px 15px; /* Sesuaikan dengan padding .history-shortcut */
            border-radius: 8px;
            border: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
            transition: 0.3s;
        }

        .btn-cek:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
        @media (max-width: 992px) { 
            .charts-main-container { grid-template-columns: 1fr; } 
            .quick-notif-area { position: static; width: auto; margin: 20px 30px; align-items: flex-start; } 
        }
    </style>
</head>
<body>

<div class="quick-notif-area">
    <div style="display: flex; gap: 10px; align-items: center; margin-top: 40px;">
        
        <form method="POST" style="margin: 0;">
            <button type="submit" name="cek_link" class="btn-cek">
                <i class="fa-solid fa-magnifying-glass"></i> Cek Status Link
            </button>
        </form>

        <a href="pesan/pesan.php" class="history-shortcut">
            <i class="fa-solid fa-clock-rotate-left"></i> 
            Riwayat Instruksi 
            <?php 
            $q_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesan_kaprodi WHERE id_admin = '$id_admin_log' AND status = 'terkirim'");
            $count_notif = mysqli_fetch_assoc($q_count)['total'] ?? 0;
            if($count_notif > 0) echo "<span class='history-badge'>$count_notif</span>";
            ?>
        </a>
    </div>

    <?php if($pesan_notif): ?>
        <div class="msg-alert" id="popupPesan">
            <div class="msg-icon">
                <i class="fa-solid fa-envelope-open-text"></i>
                <span class="dot-pulse"></span>
            </div>
            <div class="msg-content">
                <span class="msg-from">Instruksi Kaprodi (Baru):</span>
                <p class="msg-text">"<?= (strlen($pesan_notif['pesan']) > 50) ? substr($pesan_notif['pesan'], 0, 50).'...' : $pesan_notif['pesan']; ?>"</p>
                <a href="pesan/pesan.php" class="msg-link">Lihat Detail Pesan →</a>
            </div>
            <button class="close-notif" onclick="document.getElementById('popupPesan').style.display='none'">&times;</button>
        </div>
    <?php endif; ?>
</div>

<h2 class="header-title">Statistik Sistem SIGMA</h2>

<div class="dashboard">
    <div class="card-container">
        <div class="card" style="border-top: 4px solid #3498db;">
            <h3>Total Dokumen</h3>
            <h2><?= $jml_dokumen; ?></h2>
            <a href="dokumen/index.php" class="btn-manage">Kelola Dokumen →</a>
        </div>
        <div class="card" style="border-top: 4px solid #2ecc71;">
            <h3>Total Berita</h3>
            <h2><?= $jml_berita; ?></h2>
            <a href="berita/index.php" class="btn-manage">Kelola Berita →</a>
        </div>
        <div class="card" style="border-top: 4px solid #9b59b6;">
            <h3>Link Sistem</h3>
            <h2><?= $jml_link; ?></h2>
            <a href="link/index.php" class="btn-manage">Kelola Link Utama →</a>
        </div>
        <div class="card" style="border-top: 4px solid #e74c3c;">
            <h3>Laporan Error</h3>
            <h2><?= $jml_laporan; ?></h2>
            <a href="laporan/index.php?filter=selesai" class="btn-manage">Riwayat Laporan →</a>
        </div>
        <div class="card" style="border-top: 4px solid #f1c40f;">
            <h3>Belum Diproses</h3>
            <h2><?= $jml_belum; ?></h2>
            <a href="laporan/index.php?filter=menunggu" class="btn-manage">Tinjau Laporan →</a>
        </div>
    </div>

    <div class="charts-main-container">
        <div class="chart-box">
            <h4 style="margin-bottom:20px; color:#555;">Perbandingan Data</h4>
            <canvas id="barChart"></canvas>
        </div>
        <div class="chart-box">
            <h4 style="margin-bottom:20px; color:#555;">Tren Laporan Masuk</h4>
            <div style="height: 300px;"><canvas id="lineChart"></canvas></div>
        </div>
    </div>
</div>

<script>
    // 1. Inisialisasi Grafik Batang
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Dokumen', 'Berita', 'Link'],
            datasets: [{
                data: [<?= $jml_dokumen; ?>, <?= $jml_berita; ?>, <?= $jml_link; ?>],
                backgroundColor: ['#3498db', '#2ecc71', '#9b59b6'],
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: { 
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // 2. Inisialisasi Grafik Garis
    const ctxLine = document.getElementById('lineChart').getContext('2d');
    const lineGradient = ctxLine.createLinearGradient(0, 0, 0, 300);
    lineGradient.addColorStop(0, 'rgba(52, 152, 219, 0.5)');
    lineGradient.addColorStop(1, 'rgba(52, 152, 219, 0.05)');

    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: <?= $labels_json; ?>,
            datasets: [{
                label: 'Laporan Masuk',
                data: <?= $data_json; ?>,
                borderColor: '#3498db',
                borderWidth: 3,
                backgroundColor: lineGradient,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#fff', 
                pointBorderColor: '#3498db'
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>
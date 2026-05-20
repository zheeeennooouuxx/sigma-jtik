<?php
session_start();
include '../koneksi.php';

// Proteksi Kaprodi
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'kaprodi'){
    header("Location: ../login.php");
    exit;
}

$id_kaprodi = $_SESSION['id_admin'];

// ======================
// 1. DATA RINGKASAN
// ======================
$total_link = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM link_sistem"))['total'];
$link_rusak_sistem = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total 
    FROM link_sistem 
    WHERE status='nonaktif'
"))['total'];

$link_rusak_dokumen = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total 
    FROM dokumen 
    WHERE status_link='nonaktif'
"))['total'];

// TOTAL GABUNGAN
$link_rusak = $link_rusak_sistem + $link_rusak_dokumen;
$total_dokumen = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM dokumen"))['total'];
$total_log = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM log_aktivitas_admin"))['total'];
$total_error = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_link_error"))['total'];

// ======================
// 2. DATA GRAFIK
// ======================
$grafik_laporan = mysqli_query($conn, "SELECT DATE(tanggal_lapor) as tgl, COUNT(*) as jml FROM laporan_link_error WHERE tanggal_lapor >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(tanggal_lapor) ASC");
$labels_lap = []; $data_lap = [];
while($r = mysqli_fetch_assoc($grafik_laporan)) { $labels_lap[] = date('d/m', strtotime($r['tgl'])); $data_lap[] = $r['jml']; }

$query_status = mysqli_query($conn, "SELECT status, COUNT(*) as jumlah FROM laporan_link_error GROUP BY status");
$status_labels = []; $status_data = [];
while($rs = mysqli_fetch_assoc($query_status)) { $status_labels[] = ucfirst($rs['status']); $status_data[] = $rs['jumlah']; }

$uptime_labels = []; 
$uptime_data = [];

$query_uptime_real = mysqli_query($conn, "
    SELECT 
        tanggal, 
        ((link_aktif + dokumen_aktif) / NULLIF((total_link + total_dokumen), 0) * 100) as uptime_pct
    FROM log_status_harian 
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
    ORDER BY tanggal ASC
");

while($u = mysqli_fetch_assoc($query_uptime_real)) {
    $uptime_labels[] = date('d M', strtotime($u['tanggal']));
    $uptime_data[] = round($u['uptime_pct'], 2);
}

// Fallback jika data log harian masih kosong
if(empty($uptime_labels)) {
    $uptime_labels = [date('d M')];
    $uptime_data = [0];
}

// ======================
// 3. DATA TABEL
// ======================
$alert_error = mysqli_query($conn, "SELECT * FROM laporan_link_error WHERE status IN ('menunggu','diproses') ORDER BY tanggal_lapor DESC LIMIT 10");
$aktivitas = mysqli_query($conn, "SELECT l.*, u.nama FROM log_aktivitas_admin l JOIN admin u ON l.id_admin = u.id_admin ORDER BY l.waktu DESC LIMIT 10");
$link = mysqli_query($conn, "SELECT * FROM link_sistem ORDER BY id_link DESC LIMIT 20");
$dokumen = mysqli_query($conn, "SELECT dokumen.*, kategori_dokumen.nama_kategori FROM dokumen JOIN kategori_dokumen ON dokumen.id_kategori = kategori_dokumen.id_kategori ORDER BY id_dokumen DESC LIMIT 20");

// DATA RIWAYAT PESAN (TAB BARU)
$pesan_query = "SELECT p.*, a.nama as nama_admin, 
                       l.nama_sistem, l.status as status_sistem_realtime,
                       d.nama_dokumen, d.status_link as status_dokumen_realtime
                FROM pesan_kaprodi p 
                JOIN admin a ON p.id_admin = a.id_admin 
                LEFT JOIN link_sistem l ON p.id_link = l.id_link 
                LEFT JOIN dokumen d ON p.id_dokumen = d.id_dokumen 
                WHERE p.id_kaprodi = '$id_kaprodi' 
                ORDER BY p.waktu DESC LIMIT 20";
$data_pesan = mysqli_query($conn, $pesan_query);

include 'components/navbar.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kaprodi - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root { --primary: #6366f1; --secondary: #1e293b; --bg: #f8fafc; --white: #ffffff; --danger: #ef4444; --success: #22c55e; --warning: #f59e0b; --teal: #0d9488; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); padding: 20px; color: var(--secondary); overflow-x: hidden; }

        .header-main { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; margin-top: 20px; }
        .tabs { display: flex; gap: 5px; background: #e2e8f0; padding: 4px; border-radius: 8px; }
        .tab-btn { padding: 6px 15px; border: none; background: transparent; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px; }
        .tab-btn.active { background: var(--white); color: var(--primary); box-shadow: 0 2px 4px rgba(0,0,0,0.05); }

        .stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-bottom: 20px; }
        .stat-card { background: var(--white); padding: 15px; border-radius: 12px; text-align: left; transition: 0.3s; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .stat-card span { font-size: 11px; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 5px; }
        .stat-card h3 { font-size: 22px; font-weight: 800; }

        .card-blue { background: #eef2ff; color: #4338ca; border-bottom: 4px solid #6366f1; }
        .card-red { background: #fef2f2; color: #b91c1c; border-bottom: 4px solid #ef4444; }
        .card-green { background: #ecfdf5; color: #065f46; border-bottom: 4px solid #10b981; }
        .card-orange { background: #fffbeb; color: #92400e; border-bottom: 4px solid #f59e0b; }
        .card-purple { background: #f5f3ff; color: #5b21b6; border-bottom: 4px solid #8b5cf6; }

        .chart-row { display: grid; grid-template-columns: 1fr 0.8fr 1fr; gap: 15px; margin-bottom: 20px; }
        .chart-card { background: var(--white); padding: 15px; border-radius: 12px; border: 1px solid #f1f5f9; height: 250px; }
        .chart-card h4 { font-size: 12px; margin-bottom: 10px; color: #64748b; display: flex; align-items: center; gap: 6px; }

        .dashboard-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-col { grid-column: span 2; }
        .section-box { background: var(--white); border-radius: 12px; padding: 15px; border: 1px solid #f1f5f9; height: 320px; display: flex; flex-direction: column; }
        .scroll-area { flex-grow: 1; overflow-y: auto; font-size: 12px; margin-top: 10px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; color: #94a3b8; padding: 10px; border-bottom: 1px solid #f1f5f9; position: sticky; top: 0; background: white; z-index: 5; }
        td { padding: 10px; border-bottom: 1px solid #f8fafc; }

        .badge { padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: 700; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #e0e7ff; color: #4338ca; }

        .btn-kirim { display: inline-flex; align-items: center; justify-content: center; padding: 4px 8px; background: #6366f1; color: white; border-radius: 6px; font-size: 10px; text-decoration: none; transition: 0.2s; gap: 4px; font-weight: 600; }
        .btn-kirim:hover { background: #4f46e5; transform: scale(1.05); }

        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s; }
        .btn-analisis {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-analisis:hover { background: #6366f1; color: white; border-color: #6366f1; }
        .fa-spin-custom { animation: spin 1s infinite linear; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

    <div class="header-main">
        <div>
            <h2 style="font-size: 18px;">Pusat Analitik & Instruksi Kaprodi</h2>
            <p style="font-size: 11px; color: #64748b;">SIGMA - Sistem Monitoring & Evaluasi Jurusan</p>
        </div>
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab(event, 'main-tab')">Monitoring</button>
            <button class="tab-btn" onclick="switchTab(event, 'msg-tab')">Riwayat Instruksi</button>
            <button class="tab-btn" onclick="switchTab(event, 'log-tab')">Riwayat Aktivitas Admin</button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card card-blue"><span>Total Link</span><h3><?= $total_link ?></h3></div>
        <div class="stat-card card-red"><span>Link Rusak</span><h3><?= $link_rusak ?></h3></div>
        <div class="stat-card card-green"><span>Dokumen</span><h3><?= $total_dokumen ?></h3></div>
        <div class="stat-card card-orange"><span>Pending Error</span><h3><?= $total_error ?></h3></div>
        <div class="stat-card card-purple"><span>Total Log</span><h3><?= $total_log ?></h3></div>
    </div>

    <div id="main-tab" class="tab-content active">
        <div class="chart-row">
            <div class="chart-card">
                <h4><i class="fa fa-wave-square" style="color:#ef4444"></i> Tren Masalah (30 Hari)</h4>
                <canvas id="chartLaporan"></canvas>
            </div>
            <div class="chart-card">
                <h4><i class="fa fa-pie-chart" style="color:#6366f1"></i> Status SLA Penanganan</h4>
                <canvas id="chartEvaluasi"></canvas>
            </div>
            <div class="chart-card" style="position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h4 style="margin-bottom: 0;"><i class="fa fa-heartbeat" style="color:#22c55e"></i> Health Score Mingguan (%)</h4>
                    <button onclick="jalankanAnalisis()" class="btn-analisis" id="btnAnalisis">
                        <i class="fa fa-sync-alt"></i> Update Status
                    </button>
                </div>
                <canvas id="chartUptime"></canvas>
            </div>
        </div>

        <div class="dashboard-layout">
            <div class="section-box full-col" style="height: 240px;">
                <h4 style="font-size: 13px;"><i class="fa fa-exclamation-triangle" style="color:#f59e0b"></i> Laporan Kendala Pengguna</h4>
                <div class="scroll-area">
                    <table>
                        <thead>
                            <tr><th>ID Link</th><th>Pesan Masalah</th><th>Status</th><th>Instruksi</th></tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($alert_error)) : ?>
                            <tr>
                                <td><b>#<?= $row['id_link'] ?></b></td>
                                <td><?= htmlspecialchars($row['pesan']) ?></td>
                                <td><span class="badge <?= $row['status'] == 'menunggu' ? 'badge-danger' : 'badge-warning' ?>"><?= ucfirst($row['status']) ?></span></td>
                                <td><a href="pesan/kirim_pesan.php?id_link=<?= $row['id_link'] ?>" class="btn-kirim"><i class="fa fa-paper-plane"></i> Kirim</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-box">
                <h4 style="font-size: 13px;"><i class="fa fa-server" style="color:#6366f1"></i> Monitoring Sistem</h4>
                <div class="scroll-area">
                    <table>
                        <thead><tr><th>Nama Sistem</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($link)) : ?>
                            <tr>
                                <td><?= $row['nama_sistem'] ?></td>
                                <td><span class="badge <?= $row['status']=='aktif'?'badge-success':'badge-danger' ?>"><?= $row['status'] ?></span></td>
                                <td>
                                    <?php if($row['status'] != 'aktif'): ?>
                                        <a href="pesan/kirim_pesan.php?id_link=<?= $row['id_link'] ?>" class="btn-kirim" style="background:#ef4444;"><i class="fa fa-bullhorn"></i> Lapor</a>
                                    <?php else: ?> - <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-box">
                <h4 style="font-size: 13px;"><i class="fa fa-file-pdf" style="color:#0d9488"></i> Monitoring Dokumen</h4>
                <div class="scroll-area">
                    <table>
                        <thead><tr><th>Nama Dokumen</th><th>Kondisi</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($dokumen)) : ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama_dokumen']) ?></td>
                                <td><span class="badge <?= $row['status_link']=='aktif'?'badge-success':'badge-danger' ?>"><?= $row['status_link'] ?></span></td>
                                <td>
                                    <?php if($row['status_link'] != 'aktif'): ?>
                                        <a href="pesan/kirim_pesan.php?id_dokumen=<?= $row['id_dokumen'] ?>" class="btn-kirim" style="background:#ef4444;"><i class="fa fa-bullhorn"></i> Lapor</a>
                                    <?php else: ?> - <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="msg-tab" class="tab-content">
        <div class="section-box full-col" style="height: 520px;">
            <h4 style="font-size: 13px;"><i class="fa fa-envelope-open-text" style="color:var(--primary)"></i> Daftar Instruksi Kaprodi ke Admin</h4>
            <div class="scroll-area">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Penerima (Admin)</th>
                            <th>Item Terkait</th>
                            <th>Isi Pesan Instruksi</th>
                            <th>Status Baca</th>
                            <th style="text-align: center;">Kondisi Sistem</th> </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data_pesan) > 0): ?>
                            <?php while($p = mysqli_fetch_assoc($data_pesan)): ?>
                            <tr>
                                <td style="font-size: 11px; color: #94a3b8;"><?= date('d/m/Y H:i', strtotime($p['waktu'])) ?></td>
                                <td><strong><?= htmlspecialchars($p['nama_admin']) ?></strong></td>
                                <td>
                                    <?php if($p['nama_sistem']): ?>
                                        <span class="badge badge-info">SISTEM</span> <?= htmlspecialchars($p['nama_sistem']) ?>
                                    <?php else: ?>
                                        <span class="badge badge-info" style="background:#ccfbf1; color:#0f766e;">DOKUMEN</span> <?= htmlspecialchars($p['nama_dokumen']) ?>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width: 250px;"><?= htmlspecialchars($p['pesan']) ?></td>
                                <td>
                                    <?php if($p['status'] == 'dibaca'): ?>
                                        <span class="badge badge-success"><i class="fa fa-check-double"></i> Dibaca</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><i class="fa fa-paper-plane"></i> Dikirim</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center;">
                                    <?php 
                                        // Cek status berdasarkan tipe (sistem atau dokumen)
                                        $isFixed = ($p['nama_sistem']) ? ($p['status_sistem_realtime'] == 'aktif') : ($p['status_dokumen_realtime'] == 'aktif');
                                        
                                        if($isFixed): 
                                    ?>
                                        <span class="badge" style="background:#dcfce7; color:#15803d; border: 1px solid #16a34a;">
                                            <i class="fa fa-check-circle"></i> Berhasil Diperbaiki
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background:#fee2e2; color:#991b1b; border: 1px solid #ef4444;">
                                            <i class="fa fa-clock"></i> Belum Beres
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:50px;">Belum ada riwayat pesan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="log-tab" class="tab-content">
        <div class="section-box full-col" style="height: 520px;">
            <h4 style="font-size: 13px;"><i class="fa fa-user-shield"></i> Riwayat Operasional Admin</h4>
            <div class="scroll-area">
                <table>
                    <thead><tr><th>Admin</th><th>Aksi</th><th>Waktu</th></tr></thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($aktivitas)) : ?>
                        <tr><td><b><?= $row['nama'] ?></b></td><td><?= $row['aktivitas'] ?></td><td style="color:#94a3b8;"><?= date('H:i, d M Y', strtotime($row['waktu'])) ?></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function switchTab(evt, tabName) {
            var i, tc, tb;
            tc = document.getElementsByClassName("tab-content");
            for (i = 0; i < tc.length; i++) tc[i].style.display = "none";
            tb = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tb.length; i++) tb[i].className = tb[i].className.replace(" active", "");
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Charts
        new Chart(document.getElementById('chartLaporan'), {
            type: 'line',
            data: { 
                labels: <?= json_encode($labels_lap) ?>, 
                datasets: [{ 
                    data: <?= json_encode($data_lap) ?>, 
                    borderColor: '#ef4444', 
                    fill: true, 
                    tension: 0.4 
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { 
                    legend: { display: false } 
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                if (value % 1 === 0) { return value; }
                            }
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('chartEvaluasi'), {
            type: 'doughnut',
            data: { 
                labels: <?= json_encode($status_labels) ?>, 
                datasets: [{ 
                    data: <?= json_encode($status_data) ?>, 
                    // Mengatur warna berdasarkan label status
                    backgroundColor: <?= json_encode($status_labels) ?>.map(label => {
                        const status = label.toLowerCase();
                        if (status === 'menunggu') return '#ef4444'; // Merah
                        if (status === 'diproses' || status === 'maintenance') return '#f59e0b'; // Oranye
                        if (status === 'selesai') return '#22c55e'; // Hijau
                        return '#cbd5e1'; // Warna default jika tidak cocok
                    }),
                    borderWidth: 0
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '75%', 
                plugins: { 
                    legend: { 
                        position: 'bottom', 
                        labels: { 
                            boxWidth: 10, 
                            padding: 15,
                            font: { size: 10, weight: '600' } 
                        } 
                    } 
                } 
            }
        });

        // Script Chart Uptime (Pastikan menggunakan variabel PHP yang baru)
        new Chart(document.getElementById('chartUptime'), {
            type: 'bar',
            data: { 
                labels: <?= json_encode($uptime_labels) ?>, 
                datasets: [{ 
                    label: 'Uptime %', 
                    data: <?= json_encode($uptime_data) ?>, 
                    backgroundColor: '#22c55e', 
                    borderRadius: 4 
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } }, 
                scales: { y: { min: 0, max: 100 } } 
            }
        });

        async function jalankanAnalisis() {
            const btn = document.getElementById('btnAnalisis');
            btn.innerHTML = '<i class="fa fa-sync-alt fa-spin-custom"></i> Memproses...';
            btn.disabled = true;

            try {
                // Ganti path sesuai letak file simpan_status.php Anda
                const response = await fetch('components/simpan_status.php'); 
                if(response.ok) {
                    alert("Analisis Berhasil! Data status harian telah diperbarui.");
                    window.location.reload(); // Refresh untuk melihat grafik terbaru
                }
            } catch (error) {
                alert("Gagal menghubungkan ke server analisis.");
                btn.innerHTML = '<i class="fa fa-sync-alt"></i> Update Status';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
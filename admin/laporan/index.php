<?php
session_start();
include '../../koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

include '../helpers/cek_link.php'; 

// 1. LOGIKA TRIGGER VALIDASI OTOMATIS
if(isset($_POST['trigger_cek'])){
    // Jalankan pengecekan massal via helper
    updateStatusLink($conn, 'link_sistem', 'id_link', 'url', 'status', 'last_checked');
    updateStatusLink($conn, 'dokumen', 'id_dokumen', 'link_drive', 'status_link', 'last_checked');

    // Sinkronisasi status laporan berdasarkan status link terbaru
    // Jika link sudah 'aktif', maka laporan ditandai 'selesai'
    mysqli_query($conn, "UPDATE laporan_link_error l 
        JOIN link_sistem s ON l.id_link = s.id_link AND l.tipe_link = 'sistem'
        SET l.status = 'selesai', l.tanggal_selesai = NOW() 
        WHERE s.status = 'aktif' AND l.status != 'selesai'");

    mysqli_query($conn, "UPDATE laporan_link_error l 
        JOIN dokumen d ON l.id_link = d.id_dokumen AND l.tipe_link = 'dokumen'
        SET l.status = 'selesai', l.tanggal_selesai = NOW() 
        WHERE d.status_link = 'aktif' AND l.status != 'selesai'");

    echo "<script>alert('Validasi selesai! Laporan yang link-nya sudah aktif otomatis ditandai Selesai.'); window.location.href='index.php';</script>";
    exit;
}

// 2. FILTER LOGIC
$filter = $_GET['filter'] ?? 'semua';
$where_clause = "";
if($filter == 'menunggu') $where_clause = "WHERE l.status IN ('menunggu','diproses')";
elseif($filter == 'selesai') $where_clause = "WHERE l.status = 'selesai'";

// 3. QUERY UNIVERSAL (JOIN ke Dokumen & Link Sistem)
$query = "SELECT l.*, 
          CASE 
            WHEN l.tipe_link = 'dokumen' THEN d.nama_dokumen 
            WHEN l.tipe_link = 'sistem' THEN s.nama_sistem 
          END AS nama_item,
          CASE 
            WHEN l.tipe_link = 'dokumen' THEN d.link_drive 
            WHEN l.tipe_link = 'sistem' THEN s.url 
          END AS url_item
          FROM laporan_link_error l
          LEFT JOIN dokumen d ON l.id_link = d.id_dokumen AND l.tipe_link = 'dokumen'
          LEFT JOIN link_sistem s ON l.id_link = s.id_link AND l.tipe_link = 'sistem'
          $where_clause
          ORDER BY l.tanggal_lapor DESC";

$data = mysqli_query($conn, $query);

include '../components/navbar.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Laporan Link Error - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Tetap Sama Seperti Kode Anda Sebelumnya */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f7f6; color: #333; padding-bottom: 50px; }
        .container { padding: 20px; max-width: 1400px; margin: 0 auto; }
        .header-section h2 { font-size: 26px; color: #1a2e3b; font-weight: 700; }
        .filter-container { display: flex; gap: 10px; margin-top: 15px; }
        .filter-btn { text-decoration: none; padding: 8px 18px; background: #fff; color: #64748b; border-radius: 8px; font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; }
        .filter-btn.active { background: #e11d48; color: #fff; border-color: #e11d48; }
        .btn-trigger { background: #6366f1; color: white; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow-x: auto; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #64748b; font-size: 11px; text-transform: uppercase; padding: 18px 15px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 13.5px; }
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; }
        .bg-red { background: #fee2e2; color: #b91c1c; }
        .bg-orange { background: #ffedd5; color: #9a3412; }
        .bg-green { background: #dcfce7; color: #15803d; }
        .type-tag { font-size: 10px; padding: 2px 6px; border-radius: 4px; background: #f1f5f9; color: #475569; font-weight: bold; margin-bottom: 4px; display: inline-block; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <div style="display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <br>
                <h2>Laporan Kerusakan Link</h2>
                <div class="filter-container">
                    <a href="?filter=semua" class="filter-btn <?= $filter == 'semua' ? 'active' : '' ?>">Semua</a>
                    <a href="?filter=menunggu" class="filter-btn <?= $filter == 'menunggu' ? 'active' : '' ?>">Perlu Tindakan</a>
                    <a href="?filter=selesai" class="filter-btn <?= $filter == 'selesai' ? 'active' : '' ?>">Selesai</a>
                </div>
            </div>
            
            <form method="POST">
                <button type="submit" name="trigger_cek" class="btn-trigger" onclick="this.innerHTML='<i class=\'fa-solid fa-arrows-rotate fa-spin\'></i> Memproses...';">
                    <i class="fa-solid fa-arrows-rotate"></i> Validasi Semua Link
                </button>
            </form>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Item / Sumber</th>
                    <th>Pelapor</th>
                    <th width="250">Pesan Kerusakan</th>
                    <th>Status</th>
                    <th>Waktu Lapor</th>
                    <th>Waktu Selesai</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <span class="type-tag"><?= strtoupper($row['tipe_link']); ?></span><br>
                        <strong><?= htmlspecialchars($row['nama_item'] ?? 'Item Terhapus'); ?></strong><br>
                        <a href="<?= htmlspecialchars($row['url_item']); ?>" target="_blank" style="color: #3498db; font-size: 12px; text-decoration: none;">Cek Link ↗</a>
                    </td>
                    <td><?= htmlspecialchars($row['nama_pelapor']); ?></td>
                    <td><em style="color: #64748b;"><?= htmlspecialchars($row['pesan']); ?></em></td>
                    <td>
                        <?php if($row['status']=='menunggu'): ?>
                            <span class="badge bg-red">Menunggu</span>
                        <?php elseif($row['status']=='diproses'): ?>
                            <span class="badge bg-orange">Maintenance</span>
                        <?php else: ?>
                            <span class="badge bg-green">Selesai</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size: 12px;">
                        <?= date('d/m/Y H:i', strtotime($row['tanggal_lapor'])); ?>
                    </td>
                    <td style="font-size: 12px;">
                        <?= $row['tanggal_selesai'] ? date('d/m/Y H:i', strtotime($row['tanggal_selesai'])) : '-'; ?>
                    </td>
                    <td>
                        <?php if($row['status'] == 'menunggu'): ?>
                            <a href="proses.php?id=<?= $row['id_laporan']; ?>&aksi=diproses" class="btn-process" 
                               style="display:inline-block; padding: 6px 10px; background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 600;">
                                Tandai Proses
                            </a>
                        <?php elseif($row['status'] == 'diproses'): ?>
                            <span style="color: #94a3b8; font-style: italic; font-size: 11px;">🛠 Sedang Diperbaiki</span>
                        <?php else: ?>
                            <span style="color: #16a34a; font-weight: bold; font-size: 12px;">✅ Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
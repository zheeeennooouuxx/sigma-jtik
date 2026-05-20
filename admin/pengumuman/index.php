<?php 
session_start();
include '../../koneksi.php';

// Proteksi halaman admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

include '../components/navbar.php'; 

// 1. AUTO NONAKTIF (Jika melewati tanggal_berakhir)
// Logika: Jika tanggal sekarang sudah melewati tanggal_berakhir, otomatis status jadi 'arsip' atau 'nonaktif'
mysqli_query($conn, "UPDATE pengumuman SET status = 'nonaktif' WHERE status = 'aktif' AND tanggal_berakhir < NOW()");

// 2. AMBIL DATA PENGUMUMAN
$query = "SELECT * FROM pengumuman 
          ORDER BY CASE WHEN status = 'aktif' THEN 1 ELSE 2 END, 
          tanggal_publish DESC";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengumuman - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; color: #333; }
        .container { padding: 40px; max-width: 1300px; margin: 0 auto; }
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-section h2 { font-size: 26px; color: #2c3e50; font-weight: 600; }
        .btn-group { display: flex; gap: 10px; }
        .btn-tambah { background: #27ae60; color: white; padding: 12px 22px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2); }
        
        .table-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; padding: 20px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }
        
        .status-badge { padding: 5px 12px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .aktif { background: #dcfce7; color: #15803d; }
        .nonaktif { background: #f1f5f9; color: #64748b; }
        
        .type-badge { background: #e0e7ff; color: #4338ca; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }

        .action-container { display: flex; gap: 12px; }
        .btn-edit { color: #3498db; text-decoration: none; font-weight: 600; transition: 0.2s; }
        .btn-hapus { color: #e74c3c; text-decoration: none; font-weight: 600; transition: 0.2s; }
        .text-muted { color: #94a3b8; font-size: 12px; }

        @media (max-width: 768px) {
            .container { padding: 20px; }
            .header-section { flex-direction: column; align-items: flex-start; gap: 15px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-section">
            <h2>Manajemen Pengumuman</h2>
            <div class="btn-group">
                <a href="tambah.php" class="btn-tambah">+ Buat Pengumuman Baru</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Judul Pengumuman</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Jadwal Tampil</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td class="text-muted"><?= $no++; ?></td>
                        <td>
                            <strong style="color: #1e293b;"><?= htmlspecialchars($row['judul']); ?></strong>
                        </td>
                        <td>
                            <span class="type-badge"><?= strtoupper($row['tipe']); ?></span>
                        </td>
                        <td>
                            <span class="status-badge <?= $row['status']; ?>">
                                <?= ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-size: 12px; color: #64748b;">
                                <i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($row['tanggal_publish'])); ?>
                                <br>
                                <i class="far fa-clock"></i> s/d <?= date('d M Y', strtotime($row['tanggal_berakhir'])); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-container">
                                <a href="edit.php?id=<?= $row['id_pengumuman']; ?>" class="btn-edit">Edit</a>
                                <a href="hapus.php?id=<?= $row['id_pengumuman']; ?>" 
                                   class="btn-hapus" 
                                   onclick="return confirm('Hapus pengumuman ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
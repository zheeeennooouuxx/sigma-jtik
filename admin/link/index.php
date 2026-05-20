<?php
session_start();
include '../../koneksi.php';

// 🔐 PROTEKSI ADMIN
if(!isset($_SESSION['id_admin']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

// 🔥 QUERY + ERROR HANDLING (Pastikan last_checked ikut terpanggil)
$data = mysqli_query($conn, "SELECT * FROM link_sistem ORDER BY id_link DESC")
        or die("Query Error: " . mysqli_error($conn));

include '../components/navbar.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Link Sistem - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* (CSS tetap sama seperti sebelumnya) */
        * { box-sizing:border-box; margin:0; padding:0; font-family:'Inter', sans-serif; }
        body { background:#f4f7f6; color:#333; padding-bottom:50px; }
        .container { padding:40px; max-width:1400px; margin:auto; } /* Lebar container ditambah sedikit */
        .header-section { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .btn-tambah { background:#9b59b6; color:white; padding:12px 22px; border-radius:10px; text-decoration:none; font-weight:600; }
        .table-card { background:white; border-radius:15px; box-shadow:0 4px 20px rgba(0,0,0,0.05); overflow:hidden; }
        table { width:100%; border-collapse:collapse; text-align:left; }
        th { background:#f8fafc; padding:20px; font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#64748b; border-bottom:2px solid #f1f5f9; }
        td { padding:18px 20px; border-bottom:1px solid #f1f5f9; font-size:14px; vertical-align:middle; }
        .badge { padding:5px 12px; border-radius:6px; font-size:11px; font-weight:700; display:inline-block; }
        .badge-aktif { background:#dcfce7; color:#15803d; }
        .badge-nonaktif { background:#fee2e2; color:#b91c1c; }
        .url-link { color:#3498db; text-decoration:none; font-weight:600; transition:0.2s; font-size:13px; }
        .text-muted { color:#94a3b8; font-size:12px; }
        /* Style baru untuk teks kecil di status */
        .text-xs { font-size: 10px; color: #94a3b8; display: block; margin-top: 4px; }
        .badge-warning { background:#fef3c7; color:#92400e; }
        .badge-error { background:#fee2e2; color:#b91c1c; }
        .badge-timeout { background:#e0f2fe; color:#0369a1; }
        .badge-server { background:#fde68a; color:#78350f; }
    </style>
</head>

<body>

<div class="container">
    <div class="header-section">
        <h2>Manajemen Link Sistem Utama</h2>
        <a href="tambah.php" class="btn-tambah">+ Tambah Link Baru</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Sistem</th>
                    <th>URL</th>
                    <th>Status & Validasi</th> <th>Deskripsi</th>
                    <th>Tgl Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php if(mysqli_num_rows($data) > 0): ?>
                <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td class="text-muted"><?= $no++ ?></td>

                    <td><strong><?= htmlspecialchars($d['nama_sistem']) ?></strong></td>

                    <td>
                        <a href="<?= htmlspecialchars($d['url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="url-link">
                            Buka Link ↗
                        </a>
                    </td>

                    <td>
                        <?php 
                            $status = $d['status'];

                            switch($status){
                                case 'aktif':
                                    echo "<span class='badge badge-aktif'>Aktif</span>";
                                    echo "<span class='text-xs'>✔ Berfungsi normal</span>";
                                    break;

                                case 'dibatasi':
                                    echo "<span class='badge badge-warning'>Dibatasi</span>";
                                    echo "<span class='text-xs'>⚠ Akses dibatasi server</span>";
                                    break;

                                case 'rusak':
                                    echo "<span class='badge badge-error'>Rusak</span>";
                                    echo "<span class='text-xs'>❌ Link tidak ditemukan</span>";
                                    break;

                                case 'timeout':
                                    echo "<span class='badge badge-timeout'>Timeout</span>";
                                    echo "<span class='text-xs'>⏳ Tidak merespon</span>";
                                    break;

                                case 'server_error':
                                    echo "<span class='badge badge-server'>Server Error</span>";
                                    echo "<span class='text-xs'>🔥 Server bermasalah</span>";
                                    break;

                                default:
                                    echo "<span class='badge badge-nonaktif'>Nonaktif</span>";
                                    echo "<span class='text-xs'>❓ Tidak diketahui</span>";
                            }
                            ?>
                        
                        <span class="text-xs">
                            🔍 Terakhir dicek:<br>
                            <?= $d['last_checked'] ? date('d/m/y H:i', strtotime($d['last_checked'])) : 'Belum dicek' ?>
                        </span>
                    </td>

                    <td>
                        <span class="text-muted">
                            <?= $d['deskripsi'] ? htmlspecialchars($d['deskripsi']) : '-' ?>
                        </span>
                    </td>

                    <td>
                        <span class="text-muted">
                            <?= $d['created_at'] ? date('d/m/y', strtotime($d['created_at'])) : '-' ?>
                        </span>
                    </td>

                    <td>
                        <div style="display:flex; gap:10px; font-weight: 600;">
                            <a href="edit.php?id=<?= (int)$d['id_link'] ?>" style="color:#3498db; text-decoration:none;">Edit</a>
                            <a href="hapus.php?id=<?= (int)$d['id_link'] ?>" 
                               style="color:#e74c3c; text-decoration:none;"
                               onclick="return confirm('Yakin hapus link ini?')">
                               Hapus
                            </a>
                        </div>
                    </td>

                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding:50px; color:#94a3b8;">
                        Belum ada link sistem yang terdaftar.
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>
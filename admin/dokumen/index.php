<?php
session_start();
include '../../koneksi.php';

// 🔐 PROTEKSI ADMIN
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

// 🔥 QUERY DENGAN JOIN (PASTIKAN last_checked TERPILIH)
$query = "SELECT dokumen.*, kategori_dokumen.nama_kategori 
          FROM dokumen 
          JOIN kategori_dokumen ON dokumen.id_kategori = kategori_dokumen.id_kategori 
          ORDER BY dokumen.created_at DESC";

$data = mysqli_query($conn, $query) or die("Query Error: " . mysqli_error($conn));

include '../components/navbar.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Dokumen - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f7f6; color: #333; padding-bottom: 50px; }
        .container { padding: 40px; max-width: 1400px; margin: 0 auto; }
        
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-section h2 { font-size: 24px; color: #2c3e50; font-weight: 600; }

        /* Container untuk Button Group agar sejajar */
        .btn-group { display: flex; gap: 10px; }

        .btn-tambah { 
            background: #9b59b6; 
            color: white; 
            padding: 12px 22px; 
            border-radius: 10px; 
            text-decoration: none; 
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-tambah:hover { background: #8e44ad; transform: translateY(-2px); }

        /* Tombol Kategori (Warna Biru agar kontras) */
        .btn-kategori { 
            background: #3498db; 
            color: white; 
            padding: 12px 22px; 
            border-radius: 10px; 
            text-decoration: none; 
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-kategori:hover { background: #2980b9; transform: translateY(-2px); }

        .table-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        
        th { 
            background: #f8fafc; 
            color: #64748b; 
            padding: 20px; 
            font-size: 11px; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        td { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }
        
        /* Badge Styles */
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-block; margin-bottom: 4px; }
        .badge-kategori { background: #f1f5f9; color: #475569; }
        .badge-aktif { background: #dcfce7; color: #15803d; }
        .badge-nonaktif { background: #fee2e2; color: #b91c1c; }

        /* Link Styles */
        .url-link { text-decoration: none; font-weight: 600; transition: 0.2s; font-size: 13px; }
        .link-aktif { color: #3498db; }
        .link-nonaktif { color: #e74c3c; opacity: 0.7; }
        .url-link:hover { text-decoration: underline; opacity: 1; }

        .text-muted { color: #94a3b8; font-size: 12px; }
        .text-xs { font-size: 10px; color: #94a3b8; display: block; }
        .badge-warning { background:#fef3c7; color:#92400e; }
        .badge-error { background:#fee2e2; color:#b91c1c; }
        .badge-timeout { background:#e0f2fe; color:#0369a1; }
        .badge-server { background:#fde68a; color:#78350f; }   

        @media (max-width: 768px) {
            .container { padding: 20px; }
            .header-section { flex-direction: column; align-items: flex-start; gap: 15px; }
            .btn-group { width: 100%; flex-direction: column; }
            .btn-tambah, .btn-kategori { text-align: center; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Data Arsip Dokumen</h2>
        <div class="btn-group">
            <a href="kategori/index.php" class="btn-kategori">📁 Kategori Dokumen</a>
            <a href="tambah.php" class="btn-tambah">+ Tambah Dokumen Baru</a>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>Nama Dokumen</th>
                    <th>Kategori</th>
                    <th width="180">Status & Validasi</th>
                    <th>File / Link</th>
                    <th width="150">Tanggal Upload</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($data) > 0): ?>
                    <?php $no=1; while($row = mysqli_fetch_assoc($data)): 
                        $status = $row['status_link'];
                    ?>
                    <tr>
                        <td class="text-muted"><?= $no++ ?></td>

                        <td>
                            <strong style="color: #1e293b;"><?= htmlspecialchars($row['nama_dokumen']) ?></strong>
                        </td>

                        <td><span class="badge badge-kategori"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>

                        <td>
                            <?php 
                                switch($status){
                                    case 'aktif':
                                        echo "<span class='badge badge-aktif'>Aktif</span>";
                                        echo "<span class='text-xs'>✔ Dokumen dapat diakses</span>";
                                        break;

                                    case 'dibatasi':
                                        echo "<span class='badge badge-warning'>Dibatasi</span>";
                                        echo "<span class='text-xs'>⚠ Akses dibatasi server</span>";
                                        break;

                                    case 'rusak':
                                        echo "<span class='badge badge-error'>Rusak</span>";
                                        echo "<span class='text-xs'>❌ File tidak ditemukan</span>";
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
                                        echo "<span class='text-xs'>❓ Status tidak diketahui</span>";
                                }
                                ?>
                            <span class="text-xs">
                                🔍 Terakhir dicek:<br>
                                <?= $row['last_checked'] ? date('d/m/y H:i', strtotime($row['last_checked'])) : 'Belum dicek' ?>
                            </span>
                        </td>

                        <td>
                            <a href="<?= htmlspecialchars($row['link_drive']) ?>" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="url-link <?php
                                 $link_class = ($status == 'aktif') ? 'link-aktif' : 'link-nonaktif';?><?= $link_class ?>">
                                <?php
                                    switch($status){
                                        case 'aktif':
                                            $label = 'Buka Dokumen ↗';
                                            break;

                                        case 'dibatasi':
                                            $label = 'Buka (Dibatasi) ↗';
                                            break;

                                        case 'rusak':
                                            $label = 'Link Rusak';
                                            break;

                                        case 'timeout':
                                            $label = 'Timeout';
                                            break;

                                        case 'server_error':
                                            $label = 'Server Error';
                                            break;

                                        default:
                                            $label = 'Buka Dokumen';
                                    }
                                ?>
                                <?= $label ?>
                            </a>
                        </td>

                        <td>
                            <span class="text-muted">
                                <?= $row['created_at'] ? date('d M Y', strtotime($row['created_at'])) : '-' ?><br>
                                <span style="font-size: 11px;"><?= $row['created_at'] ? date('H:i', strtotime($row['created_at'])) : '' ?> WITA</span>
                            </span>
                        </td>

                        <td>
                            <div style="display:flex; gap:12px; font-weight:600; font-size: 13px;">
                                <a href="edit.php?id=<?= (int)$row['id_dokumen'] ?>" style="color:#3498db; text-decoration:none;">Edit</a>
                                <a href="hapus.php?id=<?= (int)$row['id_dokumen'] ?>" 
                                   style="color:#e74c3c; text-decoration:none;"
                                   onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center; padding:50px; color:#94a3b8;">Belum ada data tersedia.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
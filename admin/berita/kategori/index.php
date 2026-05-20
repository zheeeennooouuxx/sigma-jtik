<?php 
session_start();
include '../../../koneksi.php';

// 🔐 PROTEKSI ADMIN
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

include '../../components/navbar.php'; 

// AMBIL DATA KATEGORI
$query = "SELECT kategori_berita.*, 
          (SELECT COUNT(*) FROM berita WHERE berita.id_kategori_berita = kategori_berita.id_kategori_berita) as total_berita
          FROM kategori_berita 
          ORDER BY nama_kategori ASC";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Berita - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f7f6; color: #1e293b; padding-bottom: 50px; }
        .container { padding: 40px; max-width: 1000px; margin: 0 auto; }

        /* Header */
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-section h2 { font-size: 24px; font-weight: 700; color: #1a2e3b; }
        
        .btn-tambah {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-tambah:hover { background: #2980b9; transform: translateY(-2px); }

        /* Table Card */
        .table-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; color: #64748b; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 20px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }
        
        /* Stats Badge */
        .count-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Action Buttons */
        .btn-edit { color: #3498db; text-decoration: none; font-weight: 600; margin-right: 15px; }
        .btn-hapus { color: #e74c3c; text-decoration: none; font-weight: 600; }
        .btn-edit:hover, .btn-hapus:hover { text-decoration: underline; }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 15px;
            transition: 0.2s;
        }
        .btn-back:hover { color: #1a2e3b; }
    </style>
</head>
<body>

<div class="container">
    <a href="../index.php" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali ke Berita</a>
    
    <div class="header-section">
        <h2>📁 Kategori Berita</h2>
        <a href="tambah.php" class="btn-tambah">
            <i class="fa fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="80">No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Berita Terkait</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($data) > 0): ?>
                    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td style="color: #94a3b8;"><?= $no++; ?></td>
                        <td>
                            <strong style="color: #1e293b; font-size: 15px;"><?= htmlspecialchars($row['nama_kategori']); ?></strong>
                        </td>
                        <td>
                            <span class="count-badge">
                                <?= $row['total_berita']; ?> Berita
                            </span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_kategori_berita']; ?>" class="btn-edit">Edit</a>
                            <?php if($row['total_berita'] == 0): ?>
                                <a href="hapus.php?id=<?= $row['id_kategori_berita']; ?>" 
                                   class="btn-hapus" 
                                   onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                            <?php else: ?>
                                <span style="color: #cbd5e1; font-size: 12px; font-weight: 600; cursor: not-allowed;" title="Kategori masih digunakan">Hapus</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:50px; color:#94a3b8;">
                            Belum ada kategori berita.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
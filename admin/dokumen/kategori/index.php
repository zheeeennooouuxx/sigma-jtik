<?php 
session_start();
include '../../../koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../../login.php");
    exit;
}

include '../../components/navbar.php'; 

// AMBIL DATA KATEGORI + HITUNG JUMLAH DOKUMEN
$query = "SELECT kategori_dokumen.*, 
          (SELECT COUNT(*) FROM dokumen WHERE dokumen.id_kategori = kategori_dokumen.id_kategori) as total_dokumen
          FROM kategori_dokumen 
          ORDER BY nama_kategori ASC";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori Dokumen - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f7f6; padding-bottom: 50px; }
        .container { padding: 40px; max-width: 1000px; margin: 0 auto; }
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-tambah { background: #9b59b6; color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-tambah:hover { background: #8e44ad; transform: translateY(-2px); }
        .table-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; color: #64748b; font-size: 11px; text-transform: uppercase; padding: 20px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .count-badge { background: #f3e8ff; color: #7e22ce; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .btn-edit { color: #3498db; text-decoration: none; font-weight: 600; margin-right: 15px; }
        .btn-hapus { color: #e74c3c; text-decoration: none; font-weight: 600; }
        .btn-back { display: inline-flex; align-items: center; gap: 5px; color: #64748b; text-decoration: none; font-size: 14px; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <a href="../index.php" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali ke Dokumen</a>
    <div class="header-section">
        <h2>📁 Kategori Dokumen</h2>
        <a href="tambah.php" class="btn-tambah"><i class="fa fa-plus"></i> Tambah Kategori</a>
    </div>
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="80">No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah File</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_kategori']); ?></strong></td>
                    <td><span class="count-badge"><?= $row['total_dokumen']; ?> File</span></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_kategori']; ?>" class="btn-edit">Edit</a>
                        <?php if($row['total_dokumen'] == 0): ?>
                            <a href="hapus.php?id=<?= $row['id_kategori']; ?>" class="btn-hapus" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                        <?php else: ?>
                            <span style="color: #cbd5e1; font-size: 12px;">Locked</span>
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
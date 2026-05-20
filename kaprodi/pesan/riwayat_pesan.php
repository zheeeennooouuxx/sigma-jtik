<?php
session_start();
include '../../koneksi.php';

// Proteksi Kaprodi
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'kaprodi'){
    header("Location: ../../login.php");
    exit;
}

$id_kaprodi = $_SESSION['id_admin'];

// Query diperbarui untuk menangani pesan dari link_sistem DAN dokumen (LEFT JOIN)
$data = mysqli_query($conn, "
    SELECT p.*, u.nama as nama_admin, l.nama_sistem, d.nama_dokumen
    FROM pesan_kaprodi p
    JOIN admin u ON p.id_admin = u.id_admin
    LEFT JOIN link_sistem l ON p.id_link = l.id_link
    LEFT JOIN dokumen d ON p.id_dokumen = d.id_dokumen
    WHERE p.id_kaprodi='$id_kaprodi'
    ORDER BY p.waktu DESC
") or die(mysqli_error($conn));

include '../components/navbar.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Instruksi - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --bg: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: #0f172a;
        }

        /* Tombol Kembali */
        .btn-back {
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #f1f5f9;
            color: var(--primary);
            border-color: var(--primary);
        }

        /* Card Tabel */
        .table-card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f8fafc;
            padding: 18px 20px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }

        tr:hover { background-color: #fbfcfe; }

        /* Badge Status */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }

        .badge-read { background: #dcfce7; color: #15803d; } /* Dibaca */
        .badge-unread { background: #fffbeb; color: #92400e; } /* Dikirim */

        .text-muted { color: #94a3b8; font-size: 12px; }
        .target-item { font-weight: 600; color: var(--primary); }
        .tipe-label { 
            font-size: 10px; 
            background: #f1f5f9; 
            padding: 2px 6px; 
            border-radius: 4px; 
            color: #475569;
            margin-right: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <div>
            <h2><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary); margin-right: 10px;"></i> Riwayat Instruksi</h2>
            <p class="text-muted" style="margin-top: 5px;">Pantau status instruksi yang telah Anda kirimkan ke Admin.</p>
        </div>
        <a href="../dashboard.php" class="btn-back">
            <i class="fa-solid fa-house"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Penerima (Admin)</th>
                    <th>Item Bermasalah</th>
                    <th>Pesan Instruksi</th>
                    <th width="120">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($data) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td>
                            <span style="font-weight: 600; display: block;"><?= date('d M Y', strtotime($row['waktu'])) ?></span>
                            <span class="text-muted"><?= date('H:i', strtotime($row['waktu'])) ?> WITA</span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 30px; height: 30px; background: #e0e7ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 12px;">
                                    <i class="fa-solid fa-user-gear"></i>
                                </div>
                                <strong><?= htmlspecialchars($row['nama_admin']) ?></strong>
                            </div>
                        </td>
                        <td>
                            <?php if($row['nama_sistem']): ?>
                                <span class="tipe-label">SISTEM</span>
                                <span class="target-item"><?= htmlspecialchars($row['nama_sistem']) ?></span>
                            <?php else: ?>
                                <span class="tipe-label">DOKUMEN</span>
                                <span class="target-item"><?= htmlspecialchars($row['nama_dokumen']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width: 300px; line-height: 1.5;">
                            <?= htmlspecialchars($row['pesan']) ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 'dibaca'): ?>
                                <span class="badge badge-read"><i class="fa-solid fa-check-double"></i> Dibaca</span>
                            <?php else: ?>
                                <span class="badge badge-unread"><i class="fa-solid fa-paper-plane"></i> Dikirim</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 50px; color: #94a3b8;">
                            <i class="fa-solid fa-inbox" style="font-size: 40px; margin-bottom: 15px; display: block;"></i>
                            Belum ada riwayat pesan yang dikirim.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
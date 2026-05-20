<?php
include '../koneksi.php';

date_default_timezone_set('Asia/Makassar');
$token = mysqli_real_escape_string($conn, $_GET['token']);

// Cek validitas token
$user = mysqli_query($conn, "
    SELECT * FROM admin 
    WHERE reset_token='$token' 
    AND token_expired > NOW()
");

$data = mysqli_fetch_assoc($user);

// Jika token tidak valid, tampilkan pesan error dengan gaya SIGMA
if(!$data){
    echo "
    <link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap' rel='stylesheet'>
    <div style='height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; font-family:Inter, sans-serif; background:#f4f7f6;'>
        <h2 style='color:#ef4444;'>Token Kadaluarsa!</h2>
        <p style='color:#64748b;'>Maaf, token tidak valid atau sudah melewati batas 15 menit.</p>
        <a href='lupa_password.php' style='margin-top:20px; text-decoration:none; color:#1a2e3b; font-weight:bold;'>← Minta Link Baru</a>
    </div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #1a2e3b;
            --primary-hover: #2c3e50;
            --text-main: #2c3e50;
            --text-muted: #7f8c8d;
            --bg-light: #f4f7f6;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-light);
            overflow: hidden;
        }

        .login-wrapper {
            display: flex;
            flex-direction: row-reverse; /* Form Kiri, Gambar Kanan */
            width: 100%;
            height: 100%;
            background: var(--white);
        }

        /* --- SISI KANAN: VISUAL --- */
        .brand-section {
            flex: 1.2;
            position: relative;
            background: var(--primary-dark) url('../assets/kampus.jpg') center/cover;
            display: flex;
            align-items: flex-end;
            padding: 60px;
            color: var(--white);
            animation: slideFromRight 1s ease-out;
        }

        .brand-section::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(26,46,59,0.3) 0%, rgba(26,46,59,0.9) 100%);
            z-index: 1;
        }

        .brand-content { position: relative; z-index: 2; max-width: 500px; }
        .brand-content h1 { font-size: 36px; font-weight: 800; margin-bottom: 15px; }

        /* --- SISI KIRI: FORM --- */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            animation: slideFromLeft 1s ease-out;
        }

        .login-container { width: 100%; max-width: 360px; text-align: center; }
        .brand-logo-img { max-width: 90px; margin: 0 auto 20px auto; display: block; }
        
        .login-container h3 { color: var(--text-main); font-size: 24px; margin-bottom: 8px; font-weight: 700; }
        .login-container p.subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 40px; }

        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 8px; }

        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: all 0.2s ease;
            font-size: 14px;
            background-color: #fbfcfe;
            margin-bottom: 5px;
        }

        input[type="password"]:focus {
            border-color: var(--primary-dark);
            background-color: var(--white);
            box-shadow: 0 0 0 4px rgba(26, 46, 59, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary-dark);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 15px;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 7px 14px rgba(26,46,59,0.2);
        }

        /* --- ANIMASI --- */
        @keyframes slideFromLeft {
            0% { transform: translateX(-100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideFromRight {
            0% { transform: translateX(100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        @media (max-width: 900px) {
            .brand-section { display: none; }
            .form-section { padding: 40px 20px; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        
        <div class="brand-section">
            <div class="brand-content">
                <h1>Keamanan Akun</h1>
                <p>Silakan buat password baru yang kuat untuk melindungi akses panel admin SIGMA Anda.</p>
            </div>
        </div>

        <div class="form-section">
            <div class="login-container">
                <img src="../assets/logo.jpg" alt="Logo SIGMA" class="brand-logo-img">
                <h3>Setel Ulang Password</h3>
                <p class="subtitle">Satu langkah lagi untuk kembali masuk.</p>

                <form action="proses_reset.php" method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="confirm" placeholder="••••••••" required>
                    </div>

                    <button type="submit">Update Password</button>
                </form>
            </div>
        </div>

    </div>

</body>
</html>
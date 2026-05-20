<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIGMA JTIK UNM</title>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-light);
            overflow: hidden;
        }

        /* --- KONTENER UTAMA DENGAN POSISI TERBALIK --- */
        .login-wrapper {
            display: flex;
            flex-direction: row-reverse; /* 🔥 Form di Kiri, Gambar di Kanan */
            width: 100%;
            height: 100%;
            background: var(--white);
        }

        /* --- SISI KANAN: GAMBAR KAMPUS DENGAN ANIMASI MASUK --- */
        .brand-section {
            flex: 1.2;
            position: relative;
            background-color: var(--primary-dark);
            background-image: url('../assets/kampus.jpg'); 
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            padding: 60px;
            color: var(--white);
            animation: slideFromRight 1s ease-out; /* 🔥 Animasi Masuk */
        }

        .brand-section::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(26,46,59,0.3) 0%, rgba(26,46,59,0.9) 100%);
            z-index: 1;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 500px;
            animation: fadeIn 1.5s ease-in;
        }

        .brand-content h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        /* --- SISI KIRI: FORM LOGIN DENGAN ANIMASI MASUK --- */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            background-color: var(--white);
            animation: slideFromLeft 1s ease-out; /* 🔥 Animasi Masuk */
        }

        .login-container {
            width: 100%;
            max-width: 360px;
            text-align: center;
        }

        .brand-logo-img {
            max-width: 90px;
            margin: 0 auto 20px auto;
            display: block;
        }

        .login-container h3 {
            color: var(--text-main);
            font-size: 24px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .login-container p.subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 40px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        input[type="email"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: all 0.2s ease;
            font-size: 14px;
            background-color: #fbfcfe;
        }

        input[type="email"]:focus {
            border-color: var(--primary-dark);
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

        .footer-link {
            margin-top: 30px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .footer-link a {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 600;
        }

        /* --- DEFINISI ANIMASI --- */
        @keyframes slideFromLeft {
            0% { transform: translateX(-100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideFromRight {
            0% { transform: translateX(100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        /* Responsive Mobile */
        @media (max-width: 900px) {
            .login-wrapper { flex-direction: column; }
            .brand-section { display: none; }
            .form-section { padding: 40px 20px; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        
        <div class="brand-section">
            <div class="brand-content">
                <h1>Pemulihan Akun</h1>
                <p>Masukkan email Anda untuk mendapatkan instruksi pengaturan ulang password SIGMA JTIK.</p>
            </div>
        </div>

        <div class="form-section">
            <div class="login-container">
                <img src="../assets/logo.jpg" alt="Logo SIGMA" class="brand-logo-img">
                <h3>Lupa Password?</h3>
                <p class="subtitle">Kami akan membantu Anda masuk kembali.</p>

                <form action="proses_lupa.php" method="POST">
                    <div class="form-group">
                        <label>Alamat Email Resmi</label>
                        <input type="email" name="email" placeholder="nama@unm.ac.id" required>
                    </div>
                    <button type="submit">Kirim Link Reset</button>
                </form>

                <div class="footer-link">
                    Ingat password? <a href="../login.php">Kembali ke Login</a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
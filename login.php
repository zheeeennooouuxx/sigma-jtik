<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem - SIGMA JTIK UNM</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #1a2e3b;
            --primary-hover: #2c3e50;
            --text-main: #2c3e50;
            --text-muted: #7f8c8d;
            --bg-light: #f4f7f6;
            --white: #ffffff;
            --border: #eeeeee;
        }

        /* --- ANIMASI KEYFRAMES --- */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes slideRight {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes imageZoom {
            from { transform: scale(1.1); }
            to { transform: scale(1); }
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
            animation: fadeIn 1s ease-in-out;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            height: 100%;
            background: var(--white);
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        }

        /* --- SISI KIRI: BRANDING --- */
        .brand-section {
            flex: 1.2;
            position: relative;
            background-color: var(--primary-dark);
            background-image: url('assets/kampus.jpg'); 
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            padding: 60px;
            color: var(--white);
            overflow: hidden;
        }

        /* Efek Zoom out pada gambar saat load */
        .brand-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: inherit;
            z-index: 0;
            animation: imageZoom 2s ease-out forwards;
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
            animation: slideRight 1s ease-out 0.5s both; /* Delay agar sinkron */
        }

        .brand-content h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1.2;
            letter-spacing: -1px;
        }

        /* --- SISI KANAN: FORM --- */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            background-color: var(--white);
            z-index: 2;
        }

        .login-container {
            width: 100%;
            max-width: 360px;
            text-align: center;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.8s both;
        }

        .brand-logo-img {
            max-width: 90px;
            height: auto;
            margin: 0 auto 20px auto;
            display: block;
            transition: transform 0.3s ease;
        }

        .brand-logo-img:hover {
            transform: scale(1.1) rotate(5deg);
        }

        .login-container h3 {
            color: var(--text-main);
            font-size: 26px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        /* Styling Input Field */
        input[type="email"], 
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
            font-size: 14px;
            background-color: #fbfcfe;
        }

        input:focus {
            border-color: var(--primary-dark);
            background-color: var(--white);
            box-shadow: 0 10px 20px rgba(26, 46, 59, 0.05);
            transform: translateY(-2px);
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
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 20px rgba(26,46,59,0.2);
        }

        button:active {
            transform: translateY(0);
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 900px) {
            .brand-section { display: none; }
            .form-section { padding: 40px 20px; }
            .login-container { animation-delay: 0.2s; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="brand-section">
            <div class="brand-content">
                <h1>SIGMA JTIK</h1>
                <p>Sistem Informasi Gerbang Manajemen Akademik. Selamat datang di Panel Admin Jurusan Teknik Informatika dan Komputer UNM.</p>
            </div>
        </div>

        <div class="form-section">
            <div class="login-container">
                <img src="assets/logo.jpg" alt="Logo SIGMA" class="brand-logo-img">
                <h3>Login Sistem</h3>
                <p class="subtitle" style="color: var(--text-muted); font-size: 14px; margin-bottom: 40px;">Silakan masuk menggunakan akun resmi Anda.</p>

                <form method="POST" action="proses_login.php">
                    <div class="form-group" style="margin-bottom: 20px; text-align: left;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 8px;">Alamat Email</label>
                        <input type="email" name="email" placeholder="nama@unm.ac.id" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px; text-align: left;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 8px;">Password</label>
                        <input type="password" name="password" placeholder="••••••••••••" required>
                    </div>

                    <button type="submit">Masuk Sekarang</button>
                </form>

                <div class="footer-link" style="margin-top: 30px; font-size: 13px;">
                    Lupa password? <a href="password/lupa_password.php" style="color: var(--primary-dark); text-decoration: none; font-weight: 600;">Hubungi Admin</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
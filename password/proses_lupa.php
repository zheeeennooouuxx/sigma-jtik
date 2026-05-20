<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require '../PHPMailer/PHPMailer/src/PHPMailer.php';
require '../PHPMailer/PHPMailer/src/SMTP.php';
require '../PHPMailer/PHPMailer/src/Exception.php';

include '../koneksi.php';

$email = mysqli_real_escape_string($conn, $_POST['email']);

// Cek user
$user = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");
$data = mysqli_fetch_assoc($user);

date_default_timezone_set('Asia/Makassar');
$expired = date("Y-m-d H:i:s", strtotime("+15 minutes"));

// Variabel penampung respon untuk UI
$status = "";
$pesan = "";
$icon = "";

if($data){
    $token = bin2hex(random_bytes(32));
    mysqli_query($conn, "UPDATE admin SET reset_token='$token', token_expired='$expired' WHERE email='$email'");

    $link = "http://localhost/sigma_jtik/password/reset_password.php?token=$token";
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'muhammad.ikram.ino.79@gmail.com';
        $mail->Password = 'bqfa cgkx nwtj qkva'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('muhammad.ikram.ino.79@gmail.com', 'SIGMA System');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Reset Password SIGMA';
        $mail->Body = "
            <div style='font-family:sans-serif; padding:20px; border:1px solid #eee; border-radius:10px;'>
                <h2 style='color:#1a2e3b;'>SIGMA - Reset Password</h2>
                <p>Halo,</p>
                <p>Kami menerima permintaan reset password untuk akun SIGMA Anda.</p>
                <div style='margin: 25px 0;'>
                    <a href='$link' style='background:#6366f1;color:white;padding:12px 20px;border-radius:8px;text-decoration:none;font-weight:bold;'>
                        Reset Password Sekarang
                    </a>
                </div>
                <p style='color:#7f8c8d; font-size:12px;'>Link ini akan berlaku selama 15 menit.</p>
            </div>
        ";

        $mail->send();
        $status = "success";
        $pesan = "Link reset password telah dikirim ke email <b>" . htmlspecialchars($email) . "</b>. Silakan periksa kotak masuk atau spam.";
        $icon = "fa-paper-plane";
    } catch (Exception $e) {
        $status = "error";
        $pesan = "Gagal mengirim email. Error: {$mail->ErrorInfo}";
        $icon = "fa-circle-xmark";
    }
} else {
    $status = "warning";
    $pesan = "Maaf, alamat email tidak ditemukan dalam sistem kami.";
    $icon = "fa-circle-exclamation";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pengiriman - SIGMA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-dark: #1a2e3b; --white: #ffffff; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { height: 100vh; display: flex; background-color: #f4f7f6; overflow: hidden; }
        
        .login-wrapper { display: flex; flex-direction: row-reverse; width: 100%; height: 100%; background: var(--white); }
        
        .brand-section { 
            flex: 1.2; position: relative; background: var(--primary-dark) url('../assets/kampus.jpg') center/cover;
            display: flex; align-items: flex-end; padding: 60px; color: var(--white);
            animation: slideInR 1s ease-out;
        }
        .brand-section::after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(26,46,59,0.3) 0%, rgba(26,46,59,0.9) 100%); z-index: 1; }
        
        .form-section { flex: 1; display: flex; align-items: center; justify-content: center; padding: 60px; animation: slideInL 1s ease-out; }
        
        .status-container { text-align: center; max-width: 400px; }
        .status-icon { font-size: 60px; margin-bottom: 20px; }
        .icon-success { color: #10b981; }
        .icon-error { color: #ef4444; }
        .icon-warning { color: #f59e0b; }
        
        h3 { color: var(--primary-dark); font-size: 24px; margin-bottom: 15px; }
        p { color: #7f8c8d; line-height: 1.6; margin-bottom: 30px; }
        
        .btn-back { 
            display: inline-block; padding: 14px 25px; background: var(--primary-dark); 
            color: white; text-decoration: none; border-radius: 10px; font-weight: 600; transition: 0.3s;
        }
        .btn-back:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        @keyframes slideInR { from { transform: translateX(100%); } to { transform: translateX(0); } }
        @keyframes slideInL { from { transform: translateX(-100%); } to { transform: translateX(0); } }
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
        <div class="brand-section"><div style="position:relative; z-index:2;"><h1>Sistem Monitoring</h1><p>SIGMA JTIK Universitas Negeri Makassar</p></div></div>
        <div class="form-section">
            <div class="status-container">
                <div class="status-icon icon-<?= $status ?>"><i class="fa-solid <?= $icon ?>"></i></div>
                <h3><?= ($status == 'success') ? 'Email Terkirim!' : 'Pemberitahuan' ?></h3>
                <p><?= $pesan ?></p>
                <a href="lupa_password.php" class="btn-back">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
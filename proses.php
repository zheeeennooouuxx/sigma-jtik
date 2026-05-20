<?php
include 'koneksi.php';

$secretKey = "6LfB_JssAAAAAK-znwyqatW8EY8TnQuTDoaERYLs";

$responseKey = $_POST['g-recaptcha-response'];

$url = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$responseKey";

$response = file_get_contents($url);
$response = json_decode($response);

// cek hasil
if($response->success){

    echo "Captcha valid ✅";

}else{
    echo "Captcha gagal ❌";
}
?>
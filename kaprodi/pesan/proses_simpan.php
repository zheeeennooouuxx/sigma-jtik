<?php
if(isset($_POST['kirim'])){
    $id_admin = $_POST['id_admin'];
    $id_link = $_POST['id_link'];
    $pesan = $_POST['pesan'];

    mysqli_query($conn, "
        INSERT INTO pesan_kaprodi (id_admin, id_link, pesan)
        VALUES ('$id_admin', '$id_link', '$pesan')
    ");

    echo "Pesan berhasil dikirim!";
}
?>
<?php
include '../../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM dokumen WHERE id_dokumen=$id");

header("Location: index.php");
?>
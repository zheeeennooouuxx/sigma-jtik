<?php
include '../../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM berita WHERE id_berita=$id");

header("Location: index.php");
?>
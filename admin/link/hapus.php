<?php
include '../../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM link_sistem WHERE id_link=$id");

header("Location: index.php");
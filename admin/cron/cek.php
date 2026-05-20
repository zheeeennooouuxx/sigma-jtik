<?php
include '../../koneksi.php';
require_once '../helpers/cek_link.php';

// CEK TABEL DOKUMEN
updateStatusLink(
    $conn,
    'dokumen',
    'id_dokumen',
    'link_drive',
    'status_link',
    'last_checked'
);

// CEK TABEL LINK SISTEM
updateStatusLink(
    $conn,
    'link_sistem',
    'id_link',
    'url',
    'status',
    null // kalau tidak pakai last_checked
);

echo "Semua link berhasil dicek!";
?>
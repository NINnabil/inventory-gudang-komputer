<?php

require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';

include "../config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_barang, kode_barang FROM barang WHERE id_barang='$id'"));
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");
    if ($info) {
        activity_log($conn, 'hapus', 'barang', "Menghapus barang: {$info['nama_barang']} ({$info['kode_barang']})");
    }
}

header("Location: index.php");
exit;

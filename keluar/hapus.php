<?php

require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';

include "../config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $row = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT bk.*, b.nama_barang
         FROM barang_keluar bk
         JOIN barang b ON bk.id_barang = b.id_barang
         WHERE bk.id_keluar='$id'"));

    if ($row) {
        $jumlah = (int) $row['jumlah'];
        $id_barang = (int) $row['id_barang'];

        mysqli_query($conn,
            "UPDATE barang SET stok = stok + $jumlah WHERE id_barang='$id_barang'");
        mysqli_query($conn, "DELETE FROM barang_keluar WHERE id_keluar='$id'");

        activity_log($conn, 'hapus', 'keluar', "Menghapus barang keluar: {$row['nama_barang']} (jumlah $jumlah)");
    }
}

header('Location: index.php');
exit;

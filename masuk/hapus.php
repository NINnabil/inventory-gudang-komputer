<?php

require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';

include "../config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $row = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT bm.*, b.nama_barang
         FROM barang_masuk bm
         JOIN barang b ON bm.id_barang = b.id_barang
         WHERE bm.id_masuk='$id'"));

    if ($row) {
        $jumlah = (int) $row['jumlah'];
        $id_barang = (int) $row['id_barang'];

        mysqli_query($conn,
            "UPDATE barang SET stok = stok - $jumlah WHERE id_barang='$id_barang'");
        mysqli_query($conn, "DELETE FROM barang_masuk WHERE id_masuk='$id'");

        activity_log($conn, 'hapus', 'masuk', "Menghapus barang masuk: {$row['nama_barang']} (jumlah $jumlah)");
    }
}

header('Location: index.php');
exit;

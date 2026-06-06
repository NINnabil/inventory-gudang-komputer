<?php

require_once '../config/auth.php';
require_login();

include "../config/koneksi.php";

$data = mysqli_query($conn,

"SELECT bk.*, b.nama_barang

FROM barang_keluar bk

JOIN barang b
ON bk.id_barang = b.id_barang

ORDER BY bk.id_keluar DESC");

$active = 'keluar';
$page_title = 'Barang Keluar';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Data Barang Keluar</h1>
        <p class="breadcrumb-text">Riwayat barang keluar dari gudang</p>
    </div>

    <div class="app-toolbar">
        <a href="tambah.php" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah Barang Keluar
        </a>
    </div>

    <?php
    $export_jenis = 'keluar';
    include '../includes/export_toolbar.php';
    ?>

    <div class="app-card mt-3">
        <div class="app-card__body app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                while($row = mysqli_fetch_assoc($data)){
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td><span class="badge bg-danger"><?= $row['jumlah']; ?></span></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_keluar']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php if (auth_is_admin()) { ?>
                            <a href="hapus.php?id=<?= $row['id_keluar']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus transaksi ini? Stok akan disesuaikan.')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

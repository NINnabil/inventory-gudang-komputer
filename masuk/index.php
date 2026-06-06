<?php

require_once '../config/auth.php';
require_login();

include "../config/koneksi.php";

$data = mysqli_query($conn,

"SELECT bm.*, b.nama_barang
FROM barang_masuk bm
JOIN barang b
ON bm.id_barang = b.id_barang

ORDER BY bm.id_masuk DESC");

$active = 'masuk';
$page_title = 'Barang Masuk';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Data Barang Masuk</h1>
        <p class="breadcrumb-text">Riwayat barang masuk ke gudang</p>
    </div>

    <div class="app-toolbar">
        <a href="tambah.php" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Tambah Barang Masuk
        </a>
    </div>

    <?php
    $export_jenis = 'masuk';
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
                        <td><span class="badge bg-success"><?= $row['jumlah']; ?></span></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_masuk']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php if (auth_is_admin()) { ?>
                            <a href="hapus.php?id=<?= $row['id_masuk']; ?>" class="btn btn-danger btn-sm"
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

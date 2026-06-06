<?php

require_once '../config/auth.php';
require_login();

include "../config/koneksi.php";

if(isset($_GET['keyword'])){

    $keyword = $_GET['keyword'];

    $data = mysqli_query($conn,

    "SELECT * FROM barang

    WHERE nama_barang LIKE '%$keyword%'

    OR kategori LIKE '%$keyword%'

    OR kode_barang LIKE '%$keyword%'");

}else{

    $data = mysqli_query($conn,

    "SELECT * FROM barang");
}

$active = 'barang';
$page_title = 'Data Barang';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Data Barang</h1>
        <p class="breadcrumb-text">Kelola inventori barang gudang komputer</p>
    </div>

    <div class="app-toolbar">
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
        <a href="cetak.php" class="btn btn-success" target="_blank">
            <i class="bi bi-printer"></i> Cetak Data Barang
        </a>
    </div>

    <div class="app-search">
        <form method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="keyword" class="form-control"
                           placeholder="Cari nama barang, kategori, atau kode barang"
                           value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="app-card">
        <div class="app-card__body app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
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
                        <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td>
                            <?php if($row['stok'] <= 20){ ?>
                                <span class="badge bg-danger"><?= $row['stok']; ?></span>
                            <?php } else { ?>
                                <span class="badge bg-success"><?= $row['stok']; ?></span>
                            <?php } ?>
                        </td>
                        <td><?= htmlspecialchars($row['satuan']); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php if (auth_is_admin()) { ?>
                            <a href="hapus.php?id=<?= $row['id_barang']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data?')">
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

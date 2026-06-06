<?php

require_once '../config/auth.php';
require_login();
require_once '../config/activity.php';

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM barang WHERE id_barang='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];

    mysqli_query($conn,

    "UPDATE barang SET

    kode_barang='$kode_barang',
    nama_barang='$nama_barang',
    kategori='$kategori',
    stok='$stok',
    satuan='$satuan'

    WHERE id_barang='$id'
    ");

    activity_log($conn, 'edit', 'barang', "Mengedit barang: $nama_barang ($kode_barang)");

    header("Location: index.php");
}

$active = 'barang';
$page_title = 'Edit Barang';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Edit Barang</h1>
        <p class="breadcrumb-text">Perbarui data barang inventori</p>
    </div>

    <div class="app-form-card">
        <form method="POST">
            <div class="mb-3">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control"
                       value="<?= htmlspecialchars($row['kode_barang']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="<?= htmlspecialchars($row['nama_barang']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <?php
                    $kats = mysqli_query($conn, "SELECT nama_kategori FROM kategori ORDER BY nama_kategori ASC");
                    while ($kat = mysqli_fetch_assoc($kats)) {
                        $selected = ($kat['nama_kategori'] === $row['kategori']) ? 'selected' : '';
                        ?>
                        <option value="<?= htmlspecialchars($kat['nama_kategori']); ?>" <?= $selected; ?>>
                            <?= htmlspecialchars($kat['nama_kategori']); ?>
                        </option>
                    <?php } ?>
                </select>
                <div class="form-text text-muted" style="font-size: 0.8rem;">
                    Kategori tidak ada? Kelola di menu <a href="../kategori/index.php">Kelola Kategori</a>.
                </div>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="<?= $row['stok']; ?>" required>
            </div>
            <div class="mb-4">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control"
                       value="<?= htmlspecialchars($row['satuan']); ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Update
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

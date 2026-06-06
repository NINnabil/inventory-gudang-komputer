<?php

require_once '../config/auth.php';
require_login();
require_once '../config/activity.php';

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];

    mysqli_query($conn,"INSERT INTO barang
    (kode_barang,nama_barang,kategori,stok,satuan)

    VALUES

    ('$kode_barang',
     '$nama_barang',
     '$kategori',
     '$stok',
     '$satuan')");

    activity_log($conn, 'tambah', 'barang', "Menambah barang: $nama_barang ($kode_barang)");

    header("Location: index.php");
}

$active = 'barang';
$page_title = 'Tambah Barang';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Tambah Barang</h1>
        <p class="breadcrumb-text">Tambah data barang baru ke inventori</p>
    </div>

    <div class="app-form-card">
        <form method="POST">
            <div class="mb-3">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <?php
                    $kats = mysqli_query($conn, "SELECT nama_kategori FROM kategori ORDER BY nama_kategori ASC");
                    while ($kat = mysqli_fetch_assoc($kats)) {
                        ?>
                        <option value="<?= htmlspecialchars($kat['nama_kategori']); ?>">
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
                <input type="number" name="stok" class="form-control" required>
            </div>
            <div class="mb-4">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Simpan
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

<?php

require_once '../config/auth.php';
require_login();
require_once '../config/activity.php';

include "../config/koneksi.php";

$data_barang = mysqli_query($conn,
"SELECT * FROM barang");

if(isset($_POST['simpan'])){

    $id_barang = $_POST['id_barang'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    mysqli_query($conn,

    "INSERT INTO barang_masuk
    (id_barang,tanggal,jumlah)

    VALUES

    ('$id_barang',
     '$tanggal',
     '$jumlah')
    ");

    mysqli_query($conn,

    "UPDATE barang

    SET stok = stok + '$jumlah'

    WHERE id_barang='$id_barang'
    ");

    $nama = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT nama_barang FROM barang WHERE id_barang='$id_barang'"));
    activity_log($conn, 'tambah', 'masuk', 'Barang masuk: ' . ($nama['nama_barang'] ?? '') . " (jumlah $jumlah)");

    header("Location: index.php");
    exit;
}

$active = 'masuk';
$page_title = 'Tambah Barang Masuk';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Tambah Barang Masuk</h1>
        <p class="breadcrumb-text">Catat barang masuk ke gudang</p>
    </div>

    <div class="app-form-card">
        <form method="POST">
            <div class="mb-3">
                <label>Barang</label>
                <select name="id_barang" class="form-select" required>
                    <option value="">Pilih Barang</option>
                    <?php while($barang = mysqli_fetch_assoc($data_barang)){ ?>
                    <option value="<?= $barang['id_barang']; ?>">
                        <?= htmlspecialchars($barang['nama_barang']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="mb-4">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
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

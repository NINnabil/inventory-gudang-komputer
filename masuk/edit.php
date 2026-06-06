<?php

require_once '../config/auth.php';
require_login();
require_once '../config/activity.php';

include "../config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

$data = mysqli_query($conn,
    "SELECT bm.*, b.nama_barang
     FROM barang_masuk bm
     JOIN barang b ON bm.id_barang = b.id_barang
     WHERE bm.id_masuk='$id'");

$row = mysqli_fetch_assoc($data);

if (!$row) {
    header('Location: index.php');
    exit;
}

$data_barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");

if (isset($_POST['update'])) {
    $id_barang = (int) $_POST['id_barang'];
    $tanggal = $_POST['tanggal'];
    $jumlah = (int) $_POST['jumlah'];

    $old_id_barang = (int) $row['id_barang'];
    $old_jumlah = (int) $row['jumlah'];

    if ($old_id_barang === $id_barang) {
        $selisih = $jumlah - $old_jumlah;
        mysqli_query($conn,
            "UPDATE barang SET stok = stok + $selisih WHERE id_barang='$id_barang'");
    } else {
        mysqli_query($conn,
            "UPDATE barang SET stok = stok - $old_jumlah WHERE id_barang='$old_id_barang'");
        mysqli_query($conn,
            "UPDATE barang SET stok = stok + $jumlah WHERE id_barang='$id_barang'");
    }

    mysqli_query($conn,
        "UPDATE barang_masuk SET
         id_barang='$id_barang',
         tanggal='$tanggal',
         jumlah='$jumlah'
         WHERE id_masuk='$id'");

    activity_log($conn, 'edit', 'masuk', "Mengedit barang masuk: {$row['nama_barang']} → jumlah $jumlah");

    header('Location: index.php');
    exit;
}

$active = 'masuk';
$page_title = 'Edit Barang Masuk';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Edit Barang Masuk</h1>
        <p class="breadcrumb-text">Perbarui transaksi barang masuk</p>
    </div>

    <div class="app-form-card">
        <form method="POST">
            <div class="mb-3">
                <label>Barang</label>
                <select name="id_barang" class="form-select" required>
                    <?php while ($barang = mysqli_fetch_assoc($data_barang)) { ?>
                    <option value="<?= $barang['id_barang']; ?>"
                        <?= (int) $barang['id_barang'] === (int) $row['id_barang'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($barang['nama_barang']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="<?= htmlspecialchars($row['tanggal']); ?>" required>
            </div>
            <div class="mb-4">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control"
                       value="<?= (int) $row['jumlah']; ?>" min="1" required>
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

<?php

require_once '../config/auth.php';
require_login();
require_once '../config/activity.php';

include "../config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

$data = mysqli_query($conn,
    "SELECT bk.*, b.nama_barang, b.stok
     FROM barang_keluar bk
     JOIN barang b ON bk.id_barang = b.id_barang
     WHERE bk.id_keluar='$id'");

$row = mysqli_fetch_assoc($data);

if (!$row) {
    header('Location: index.php');
    exit;
}

$data_barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");

$error = '';

if (isset($_POST['update'])) {
    $id_barang = (int) $_POST['id_barang'];
    $tanggal = $_POST['tanggal'];
    $jumlah = (int) $_POST['jumlah'];

    $old_id_barang = (int) $row['id_barang'];
    $old_jumlah = (int) $row['jumlah'];

    $stok_efektif = (int) mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT stok FROM barang WHERE id_barang='$id_barang'"))['stok'];

    if ($old_id_barang === $id_barang) {
        $stok_efektif += $old_jumlah;
    }

    if ($jumlah > $stok_efektif) {
        $error = 'Stok tidak mencukupi untuk jumlah keluar yang diminta.';
    } else {
        if ($old_id_barang === $id_barang) {
            $selisih = $jumlah - $old_jumlah;
            mysqli_query($conn,
                "UPDATE barang SET stok = stok - $selisih WHERE id_barang='$id_barang'");
        } else {
            mysqli_query($conn,
                "UPDATE barang SET stok = stok + $old_jumlah WHERE id_barang='$old_id_barang'");
            mysqli_query($conn,
                "UPDATE barang SET stok = stok - $jumlah WHERE id_barang='$id_barang'");
        }

        mysqli_query($conn,
            "UPDATE barang_keluar SET
             id_barang='$id_barang',
             tanggal='$tanggal',
             jumlah='$jumlah'
             WHERE id_keluar='$id'");

        activity_log($conn, 'edit', 'keluar', "Mengedit barang keluar: {$row['nama_barang']} → jumlah $jumlah");

        header('Location: index.php');
        exit;
    }
}

$active = 'keluar';
$page_title = 'Edit Barang Keluar';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Edit Barang Keluar</h1>
        <p class="breadcrumb-text">Perbarui transaksi barang keluar</p>
    </div>

    <?php if ($error) { ?>
        <div class="app-flash app-flash--error"><?= htmlspecialchars($error); ?></div>
    <?php } ?>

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
            <button type="submit" name="update" class="btn btn-danger">
                <i class="bi bi-check-lg"></i> Update
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/laporan.php';

require_login();

$jenis = $_GET['jenis'] ?? 'semua';
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? '';

if (!laporan_jenis_valid($jenis)) {
    $jenis = 'semua';
}

$rows = laporan_build_query($conn, $jenis, $dari, $sampai, $kategori, $bulan, $tahun);

$active = 'laporan';
$page_title = 'Laporan Transaksi';
require_once __DIR__ . '/../config/app.php';
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/sidebar.php';

$export_jenis = $jenis;
$export_dari = $dari;
$export_sampai = $sampai;
$export_kategori = $kategori;
$export_bulan = $bulan;
$export_tahun = $tahun;
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Laporan Transaksi</h1>
        <p class="breadcrumb-text">Unduh atau cetak riwayat barang masuk & keluar</p>
    </div>

    <div class="app-card mb-3">
        <div class="app-card__body">
            <form method="GET" class="row g-3 align-items-end">
                <!-- Row 1 -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenis Laporan</label>
                    <select name="jenis" class="form-select">
                        <option value="semua" <?= $jenis === 'semua' ? 'selected' : ''; ?>>Semua transaksi</option>
                        <option value="masuk" <?= $jenis === 'masuk' ? 'selected' : ''; ?>>Barang masuk</option>
                        <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : ''; ?>>Barang keluar</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= htmlspecialchars($dari); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= htmlspecialchars($sampai); ?>">
                </div>

                <!-- Row 2 -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori Barang</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php
                        $kats = mysqli_query($conn, "SELECT nama_kategori FROM kategori ORDER BY nama_kategori ASC");
                        while ($kat = mysqli_fetch_assoc($kats)) {
                            $selected = ($kategori === $kat['nama_kategori']) ? 'selected' : '';
                            ?>
                            <option value="<?= htmlspecialchars($kat['nama_kategori']); ?>" <?= $selected; ?>>
                                <?= htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        <?php
                        $months = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                        foreach ($months as $num => $name) {
                            $selected = ($bulan != '' && (int)$bulan === $num) ? 'selected' : '';
                            ?>
                            <option value="<?= $num; ?>" <?= $selected; ?>><?= $name; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        <?php
                        $current_year = (int)date('Y');
                        for ($y = $current_year + 1; $y >= 2020; $y--) {
                            $selected = ($tahun != '' && (int)$tahun === $y) ? 'selected' : '';
                            ?>
                            <option value="<?= $y; ?>" <?= $selected; ?>><?= $y; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/export_toolbar.php'; ?>

    <div class="app-card mt-3">
        <div class="app-card__header">
            <h5><?= htmlspecialchars(laporan_judul($jenis)); ?></h5>
        </div>
        <div class="app-card__body app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if ($rows && mysqli_num_rows($rows) > 0) {
                    while ($row = mysqli_fetch_assoc($rows)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <?php if ($row['tipe'] === 'Masuk') { ?>
                                    <span class="badge bg-success">Masuk</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark">Keluar</span>
                                <?php } ?>
                            </td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($row['tanggal']))); ?></td>
                            <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td><strong><?= (int) $row['jumlah']; ?></strong></td>
                            <td><?= htmlspecialchars($row['satuan']); ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

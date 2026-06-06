<?php

require_once 'config/auth.php';
require_login();

include 'config/koneksi.php';
require_once 'config/app.php';

$flash_error = flash_take('flash_error');

// --- Statistik utama ---
$total_barang = mysqli_fetch_assoc(mysqli_query($conn,
    'SELECT COUNT(*) AS total FROM barang'));

$total_stok = mysqli_fetch_assoc(mysqli_query($conn,
    'SELECT COALESCE(SUM(stok), 0) AS total FROM barang'));

$masuk_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COALESCE(SUM(jumlah), 0) AS total FROM barang_masuk
     WHERE MONTH(tanggal) = MONTH(CURDATE())
       AND YEAR(tanggal) = YEAR(CURDATE())"));

$keluar_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COALESCE(SUM(jumlah), 0) AS total FROM barang_keluar
     WHERE MONTH(tanggal) = MONTH(CURDATE())
       AND YEAR(tanggal) = YEAR(CURDATE())"));

$stok_minim = mysqli_fetch_assoc(mysqli_query($conn,
    'SELECT COUNT(*) AS total FROM barang WHERE stok <= 20'));

// --- Grafik 12 bulan ---
$chart_labels = [];
$chart_keys = [];
$bulan_pendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

for ($i = 11; $i >= 0; $i--) {
    $ts = strtotime("-$i months");
    $key = date('Y-m', $ts);
    $chart_keys[] = $key;
    $chart_labels[] = $bulan_pendek[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

$masuk_map = [];
$q_masuk_chart = mysqli_query($conn,
    "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, COALESCE(SUM(jumlah), 0) AS total
     FROM barang_masuk
     WHERE tanggal >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
     GROUP BY DATE_FORMAT(tanggal, '%Y-%m')");
while ($r = mysqli_fetch_assoc($q_masuk_chart)) {
    $masuk_map[$r['bulan']] = (int) $r['total'];
}

$keluar_map = [];
$q_keluar_chart = mysqli_query($conn,
    "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, COALESCE(SUM(jumlah), 0) AS total
     FROM barang_keluar
     WHERE tanggal >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
     GROUP BY DATE_FORMAT(tanggal, '%Y-%m')");
while ($r = mysqli_fetch_assoc($q_keluar_chart)) {
    $keluar_map[$r['bulan']] = (int) $r['total'];
}

$chart_masuk = [];
$chart_keluar = [];
foreach ($chart_keys as $key) {
    $chart_masuk[] = $masuk_map[$key] ?? 0;
    $chart_keluar[] = $keluar_map[$key] ?? 0;
}

$chart_json = json_encode([
    'labels' => $chart_labels,
    'masuk' => $chart_masuk,
    'keluar' => $chart_keluar,
]);

// --- Daftar & ringkasan ---
$barang_habis = mysqli_query($conn,
    'SELECT kode_barang, nama_barang, kategori, stok, satuan
     FROM barang WHERE stok <= 20
     ORDER BY stok ASC, nama_barang ASC LIMIT 5');

$top_stok = mysqli_query($conn,
    'SELECT kode_barang, nama_barang, kategori, stok, satuan
     FROM barang ORDER BY stok DESC, nama_barang ASC LIMIT 5');

$kondisi = mysqli_fetch_assoc(mysqli_query($conn,
    'SELECT
        SUM(CASE WHEN stok > 20 THEN 1 ELSE 0 END) AS stok_aman,
        SUM(CASE WHEN stok BETWEEN 1 AND 20 THEN 1 ELSE 0 END) AS stok_minim,
        SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) AS stok_habis
     FROM barang'));

$stat_kategori = mysqli_query($conn,
    'SELECT kategori, COUNT(*) AS jumlah FROM barang
     GROUP BY kategori ORDER BY jumlah DESC');

$aktivitas = mysqli_query($conn,
    'SELECT * FROM (
        SELECT "masuk" AS tipe, bm.tanggal, b.nama_barang, bm.jumlah, bm.id_masuk AS urut_id
        FROM barang_masuk bm
        INNER JOIN barang b ON bm.id_barang = b.id_barang
        UNION ALL
        SELECT "keluar" AS tipe, bk.tanggal, b.nama_barang, bk.jumlah, bk.id_keluar AS urut_id
        FROM barang_keluar bk
        INNER JOIN barang b ON bk.id_barang = b.id_barang
    ) AS aktivitas
    ORDER BY tanggal DESC, urut_id DESC
    LIMIT 10');

// --- Tabel lama: 5 barang terbaru ---
$barang_terbaru = mysqli_query($conn,
    'SELECT * FROM barang ORDER BY id_barang DESC LIMIT 5');

$active = 'dashboard';
$page_title = auth_is_admin() ? 'Dashboard Administrator' : 'Dashboard Petugas';
include 'includes/head.php';
include 'includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1><?= auth_is_admin() ? 'Dashboard Administrator' : 'Dashboard Petugas'; ?></h1>
        <p class="breadcrumb-text">Ringkasan persediaan gudang komputer</p>
    </div>

    <?php if ($flash_error) { ?>
        <div class="app-flash app-flash--error"><?= htmlspecialchars($flash_error); ?></div>
    <?php } ?>

    <div class="app-welcome">
        Selamat datang, <strong><?= htmlspecialchars(auth_username()); ?></strong>
        <span class="badge <?= auth_is_admin() ? 'bg-primary' : 'bg-success'; ?> ms-1"><?= htmlspecialchars(auth_role_label()); ?></span>
        <div class="app-welcome__time">
            <i class="bi bi-clock"></i> <span id="live-datetime">—</span>
        </div>
    </div>

    <!-- 1. Card statistik -->
    <div class="stat-grid">
        <div class="stat-card stat-card--primary">
            <div class="stat-card__label">Total Barang</div>
            <div class="stat-card__value"><?= (int) $total_barang['total']; ?></div>
        </div>
        <div class="stat-card stat-card--info">
            <div class="stat-card__label">Total Stok</div>
            <div class="stat-card__value"><?= (int) ($total_stok['total'] ?? 0); ?></div>
        </div>
        <div class="stat-card stat-card--success">
            <div class="stat-card__label">Masuk Bulan Ini</div>
            <div class="stat-card__value"><?= (int) $masuk_bulan_ini['total']; ?></div>
        </div>
        <div class="stat-card stat-card--warning">
            <div class="stat-card__label">Keluar Bulan Ini</div>
            <div class="stat-card__value"><?= (int) $keluar_bulan_ini['total']; ?></div>
        </div>
        <div class="stat-card stat-card--danger">
            <div class="stat-card__label">Stok Minim</div>
            <div class="stat-card__value text-danger"><?= (int) $stok_minim['total']; ?></div>
        </div>
    </div>

    <!-- 2. Quick action -->
    <div class="dash-quick">
        <a href="<?= app_url('barang/tambah.php'); ?>" class="dash-quick__btn">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </a>
        <a href="<?= app_url('masuk/tambah.php'); ?>" class="dash-quick__btn">
            <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
        </a>
        <a href="<?= app_url('keluar/tambah.php'); ?>" class="dash-quick__btn">
            <i class="bi bi-box-arrow-up"></i> Barang Keluar
        </a>
        <a href="<?= app_url('laporan/index.php'); ?>" class="dash-quick__btn">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        </a>
    </div>

    <?php
    $export_jenis = 'semua';
    include 'includes/export_toolbar.php';
    ?>

    <!-- 3. Grafik + ringkasan & kategori -->
    <div class="dash-grid-2">
        <div class="app-card">
            <div class="app-card__header">
                <h5><i class="bi bi-bar-chart me-2"></i>Masuk vs Keluar (12 Bulan)</h5>
            </div>
            <div class="app-card__body">
                <div class="dash-chart-wrap">
                    <canvas id="chartMasukKeluar" data-chart="<?= htmlspecialchars($chart_json, ENT_QUOTES); ?>"></canvas>
                </div>
            </div>
        </div>

        <div>
            <div class="app-card mb-3">
                <div class="app-card__header">
                    <h5><i class="bi bi-clipboard-data me-2"></i>Kondisi Gudang</h5>
                </div>
                <div class="app-card__body">
                    <div class="dash-kondisi">
                        <div class="dash-kondisi__item dash-kondisi__item--aman">
                            <span>Stok Aman (&gt;20)</span>
                            <strong><?= (int) ($kondisi['stok_aman'] ?? 0); ?></strong>
                        </div>
                        <div class="dash-kondisi__item dash-kondisi__item--minim">
                            <span>Stok Minim (1–20)</span>
                            <strong><?= (int) ($kondisi['stok_minim'] ?? 0); ?></strong>
                        </div>
                        <div class="dash-kondisi__item dash-kondisi__item--habis">
                            <span>Stok Habis (=0)</span>
                            <strong><?= (int) ($kondisi['stok_habis'] ?? 0); ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-card">
                <div class="app-card__header">
                    <h5><i class="bi bi-tags me-2"></i>Per Kategori</h5>
                </div>
                <div class="app-card__body">
                    <?php if (mysqli_num_rows($stat_kategori) > 0) { ?>
                        <div class="dash-kategori">
                            <?php while ($kat = mysqli_fetch_assoc($stat_kategori)) { ?>
                                <span class="dash-kategori__tag">
                                    <?= htmlspecialchars($kat['kategori']); ?>
                                    <span>(<?= (int) $kat['jumlah']; ?>)</span>
                                </span>
                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <p class="dash-empty">Belum ada data kategori.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 & 5. Hampir habis + top stok -->
    <div class="dash-grid-half">
        <div class="app-card">
            <div class="app-card__header">
                <h5><i class="bi bi-exclamation-triangle me-2"></i>Hampir Habis</h5>
            </div>
            <div class="app-card__body">
                <?php if (mysqli_num_rows($barang_habis) > 0) { ?>
                    <ul class="dash-mini-list">
                        <?php while ($row = mysqli_fetch_assoc($barang_habis)) { ?>
                            <li>
                                <span class="dash-mini-list__name" title="<?= htmlspecialchars($row['nama_barang']); ?>">
                                    <?= htmlspecialchars($row['nama_barang']); ?>
                                </span>
                                <span class="badge bg-danger"><?= (int) $row['stok']; ?> <?= htmlspecialchars($row['satuan']); ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="dash-empty">Tidak ada barang dengan stok &le; 20.</p>
                <?php } ?>
            </div>
        </div>

        <div class="app-card">
            <div class="app-card__header">
                <h5><i class="bi bi-trophy me-2"></i>Top Stok Gudang</h5>
            </div>
            <div class="app-card__body">
                <?php if (mysqli_num_rows($top_stok) > 0) { ?>
                    <ul class="dash-mini-list">
                        <?php while ($row = mysqli_fetch_assoc($top_stok)) { ?>
                            <li>
                                <span class="dash-mini-list__name" title="<?= htmlspecialchars($row['nama_barang']); ?>">
                                    <?= htmlspecialchars($row['nama_barang']); ?>
                                </span>
                                <span class="badge bg-success"><?= (int) $row['stok']; ?> <?= htmlspecialchars($row['satuan']); ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="dash-empty">Belum ada data barang.</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- 8. Aktivitas terbaru -->
    <div class="app-card mb-3">
        <div class="app-card__header">
            <h5><i class="bi bi-activity me-2"></i>Aktivitas Terbaru</h5>
        </div>
        <div class="app-card__body app-table-wrap dash-aktivitas">
            <?php if (mysqli_num_rows($aktivitas) > 0) { ?>
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($act = mysqli_fetch_assoc($aktivitas)) { ?>
                        <tr>
                            <td>
                                <?php if ($act['tipe'] === 'masuk') { ?>
                                    <span class="badge bg-success">Masuk</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark">Keluar</span>
                                <?php } ?>
                            </td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($act['tanggal']))); ?></td>
                            <td><?= htmlspecialchars($act['nama_barang']); ?></td>
                            <td><strong><?= (int) $act['jumlah']; ?></strong></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <p class="dash-empty">Belum ada aktivitas masuk/keluar.</p>
            <?php } ?>
        </div>
    </div>

    <!-- 10. Tabel barang terbaru (tetap) -->
    <div class="app-card">
        <div class="app-card__header">
            <h5><i class="bi bi-clock-history me-2"></i>5 Barang Terbaru</h5>
        </div>
        <div class="app-card__body app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($barang_terbaru)) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td>
                            <?php if ($row['stok'] <= 20) { ?>
                                <span class="badge bg-danger"><?= (int) $row['stok']; ?></span>
                            <?php } else { ?>
                                <span class="badge bg-success"><?= (int) $row['stok']; ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= app_asset('assets/js/dashboard.js'); ?>"></script>

<?php include 'includes/footer.php'; ?>

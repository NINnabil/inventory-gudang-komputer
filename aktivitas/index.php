<?php

require_once '../config/auth.php';
require_once '../config/app.php';
require_admin();
require_once '../config/activity.php';

include '../config/koneksi.php';

if (isset($_GET['uji_log']) && $_GET['uji_log'] === '1') {
    if (activity_log($conn, 'tambah', 'auth', 'Log uji — pencatatan aktivitas berhasil')) {
        $_SESSION['flash_success'] = 'Log uji berhasil dicatat. Refresh tabel di bawah.';
    } else {
        $_SESSION['flash_error'] = 'Log uji gagal. Jalankan sql/create_activity_log.sql di database db_gudang_komputer.';
    }
    header('Location: ' . app_url('aktivitas/index.php'));
    exit;
}

$keyword = trim($_GET['keyword'] ?? '');
$where = '';

if ($keyword !== '') {
    $kw = mysqli_real_escape_string($conn, $keyword);
    $where = "WHERE username LIKE '%$kw%' OR module LIKE '%$kw%' OR description LIKE '%$kw%'";
}

$data = mysqli_query($conn,
    "SELECT * FROM activity_log $where ORDER BY created_at DESC LIMIT 200");
$db_error = ($data === false) ? mysqli_error($conn) : '';
$table_exists = activity_table_exists($conn);
$log_total = activity_log_count($conn);
$flash_success = flash_take('flash_success');
$flash_error = flash_take('flash_error');

$active = 'aktivitas';
$page_title = 'Log Aktivitas';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Log Aktivitas Sistem</h1>
        <p class="breadcrumb-text">Riwayat tindakan pengguna — hanya Administrator</p>
    </div>

    <?php if ($flash_success) { ?>
        <div class="app-flash app-flash--success"><?= htmlspecialchars($flash_success); ?></div>
    <?php } ?>
    <?php if ($flash_error) { ?>
        <div class="app-flash app-flash--error"><?= htmlspecialchars($flash_error); ?></div>
    <?php } ?>

    <?php if ($db_error !== '') { ?>
        <div class="app-flash app-flash--error">
            <strong>Tabel log belum siap.</strong> Pastikan SQL dijalankan di database <code>db_gudang_komputer</code>
            (bukan database lain), lalu refresh halaman ini.<br>
            <small class="text-muted">Detail: <?= htmlspecialchars($db_error); ?></small>
        </div>
    <?php } elseif (!$table_exists) { ?>
        <div class="app-flash app-flash--error">
            <strong>Tabel <code>activity_log</code> tidak ditemukan.</strong>
            Di phpMyAdmin, pilih database <code>db_gudang_komputer</code>, lalu jalankan file
            <code>sql/create_activity_log.sql</code>.
        </div>
    <?php } elseif ($log_total === 0) { ?>
        <div class="app-flash" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;padding:12px 16px;border-radius:8px;margin-bottom:1rem;">
            <strong>Belum ada data log.</strong> Log hanya tercatat untuk tindakan <em>setelah</em> tabel dibuat
            (login, tambah/edit barang, transaksi, dll.).<br>
            <a href="<?= app_url('aktivitas/index.php?uji_log=1'); ?>" class="btn btn-primary btn-sm mt-2">
                Uji catat log sekarang
            </a>
            — jika setelah klik masih kosong, pastikan folder di <code>htdocs</code> sama dengan proyek ini.
        </div>
    <?php } ?>

    <div class="app-search">
        <form method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="keyword" class="form-control"
                           placeholder="Cari username, modul, atau keterangan"
                           value="<?= htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="app-card mt-3">
        <div class="app-card__body app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if ($data && mysqli_num_rows($data) > 0) {
                    while ($row = mysqli_fetch_assoc($data)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($row['created_at']))); ?></td>
                            <td><?= htmlspecialchars($row['username']); ?></td>
                            <td>
                                <?php if ($row['role'] === 'admin') { ?>
                                    <span class="badge bg-primary">Admin</span>
                                <?php } else { ?>
                                    <span class="badge bg-success">Petugas</span>
                                <?php } ?>
                            </td>
                            <td><?= htmlspecialchars(activity_action_label($row['action'])); ?></td>
                            <td><?= htmlspecialchars(activity_module_label($row['module'])); ?></td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    $empty_msg = $db_error !== ''
                        ? 'Perbaiki error database di atas terlebih dahulu.'
                        : 'Belum ada log. Login sebagai admin, lalu lakukan tindakan (tambah/edit barang atau transaksi) — log baru muncul setelah itu.';
                    echo '<tr><td colspan="7" class="text-center text-muted">' . htmlspecialchars($empty_msg) . '</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/auth.php';

if (!isset($active)) {
    $active = '';
}
?>
<aside class="app-sidebar">
    <div class="app-sidebar__brand">
        <div class="app-sidebar__brand-icon">💻</div>
        <h1 class="app-sidebar__title">Gudang Komputer</h1>
        <p class="app-sidebar__subtitle">Sistem Persediaan Barang</p>
    </div>

    <div class="app-sidebar__user">
        <span class="app-sidebar__user-name"><?= htmlspecialchars(auth_username()); ?></span>
        <span class="app-sidebar__role-badge <?= auth_is_admin() ? 'is-admin' : 'is-petugas'; ?>">
            <?= htmlspecialchars(auth_role_label()); ?>
        </span>
    </div>

    <nav class="app-sidebar__nav">
        <a href="<?= app_url('dashboard.php') ?>" class="app-sidebar__link <?= $active === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="<?= app_url('barang/index.php') ?>" class="app-sidebar__link <?= $active === 'barang' ? 'active' : '' ?>">
            <i class="bi bi-box-seam-fill"></i> Kelola Barang
        </a>
        <a href="<?= app_url('kategori/index.php') ?>" class="app-sidebar__link <?= $active === 'kategori' ? 'active' : '' ?>">
            <i class="bi bi-tags-fill"></i> Kelola Kategori
        </a>
        <a href="<?= app_url('masuk/index.php') ?>" class="app-sidebar__link <?= $active === 'masuk' ? 'active' : '' ?>">
            <i class="bi bi-arrow-down-circle-fill"></i> Barang Masuk
        </a>
        <a href="<?= app_url('keluar/index.php') ?>" class="app-sidebar__link <?= $active === 'keluar' ? 'active' : '' ?>">
            <i class="bi bi-arrow-up-circle-fill"></i> Barang Keluar
        </a>
        <a href="<?= app_url('laporan/index.php') ?>" class="app-sidebar__link <?= $active === 'laporan' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Transaksi
        </a>
        <?php if (auth_is_admin()) { ?>
        <a href="<?= app_url('users/index.php') ?>" class="app-sidebar__link <?= $active === 'users' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> Kelola User
        </a>
        <a href="<?= app_url('aktivitas/index.php') ?>" class="app-sidebar__link <?= $active === 'aktivitas' ? 'active' : '' ?>">
            <i class="bi bi-journal-text"></i> Aktivitas
        </a>
        <?php } ?>
        <a href="<?= app_url('profile.php') ?>" class="app-sidebar__link <?= $active === 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person-fill-gear"></i> Ubah Profile
        </a>
    </nav>

    <div class="app-sidebar__footer">
        <a href="#" class="app-sidebar__link app-sidebar__link--logout" onclick="logoutConfirm(); return false;">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</aside>

<script>
function logoutConfirm() {
    if (confirm("Yakin ingin logout?")) {
        window.location.href = "<?= app_url('auth/logout.php') ?>";
    }
}
</script>

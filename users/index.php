<?php

require_once '../config/auth.php';
require_admin();

include '../config/koneksi.php';

$data = mysqli_query($conn, 'SELECT username, role FROM users ORDER BY username ASC');

$active = 'users';
$page_title = 'Kelola User';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Kelola User</h1>
        <p class="breadcrumb-text">Manajemen akun administrator dan petugas gudang</p>
    </div>

    <div class="app-toolbar">
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah User
        </a>
        <a href="roles.php" class="btn btn-secondary">
            <i class="bi bi-shield"></i> Kelola Role
        </a>
    </div>

    <div class="app-card">
        <div class="app-card__body app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($data)) {
                    $is_self = $row['username'] === auth_username();
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <?= htmlspecialchars($row['username']); ?>
                            <?php if ($is_self) { ?>
                                <span class="badge bg-secondary ms-1">Anda</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($row['role'] === 'admin') { ?>
                                <span class="badge bg-primary">Administrator</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Petugas Gudang</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="edit.php?username=<?= urlencode($row['username']); ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php if (!$is_self) { ?>
                            <a href="hapus.php?username=<?= urlencode($row['username']); ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus user ini?')">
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

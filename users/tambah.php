<?php

require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';

include '../config/koneksi.php';

$error = '';

if (isset($_POST['simpan'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $roles_q = mysqli_query($conn, "SELECT nama_role FROM roles");
        $allowed_roles = [];
        while ($r_row = mysqli_fetch_assoc($roles_q)) {
            $allowed_roles[] = $r_row['nama_role'];
        }

        if (!in_array($role, $allowed_roles, true)) {
            $error = 'Role tidak valid.';
        } else {
            $username_esc = mysqli_real_escape_string($conn, $username);
            $cek = mysqli_query($conn, "SELECT username FROM users WHERE username='$username_esc'");

            if (mysqli_num_rows($cek) > 0) {
                $error = 'Username sudah digunakan.';
            } else {
                $password_hash = md5($password);
                $role_esc = mysqli_real_escape_string($conn, $role);

                mysqli_query($conn,
                    "INSERT INTO users (username, password, role)
                     VALUES ('$username_esc', '$password_hash', '$role_esc')");

                activity_log($conn, 'tambah', 'user', "Menambah user: $username ($role)");

                header('Location: index.php');
                exit;
            }
        }
    }
}

$active = 'users';
$page_title = 'Tambah User';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Tambah User</h1>
        <p class="breadcrumb-text">Buat akun baru untuk administrator atau petugas</p>
    </div>

    <?php if ($error) { ?>
        <div class="app-flash app-flash--error"><?= htmlspecialchars($error); ?></div>
    <?php } ?>

    <div class="app-form-card">
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-4">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="">Pilih Role</option>
                    <?php
                    $roles_list_q = mysqli_query($conn, "SELECT nama_role, is_admin FROM roles ORDER BY nama_role ASC");
                    while ($r = mysqli_fetch_assoc($roles_list_q)) {
                        $label = strtoupper($r['nama_role']) . ($r['is_admin'] == 1 ? ' (Admin)' : ' (Petugas)');
                        ?>
                        <option value="<?= htmlspecialchars($r['nama_role']); ?>">
                            <?= htmlspecialchars($label); ?>
                        </option>
                    <?php } ?>
                </select>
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

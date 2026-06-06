<?php

require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';

include '../config/koneksi.php';

$username = trim($_GET['username'] ?? '');
$username_esc = mysqli_real_escape_string($conn, $username);

$data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username_esc'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header('Location: index.php');
    exit;
}

$error = '';

if (isset($_POST['update'])) {
    $new_username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($new_username === '') {
        $error = 'Username wajib diisi.';
    } else {
        $roles_q = mysqli_query($conn, "SELECT nama_role FROM roles");
        $allowed_roles = [];
        while ($r_row = mysqli_fetch_assoc($roles_q)) {
            $allowed_roles[] = $r_row['nama_role'];
        }

        if (!in_array($role, $allowed_roles, true)) {
            $error = 'Role tidak valid.';
        } else {
            $new_username_esc = mysqli_real_escape_string($conn, $new_username);
            $role_esc = mysqli_real_escape_string($conn, $role);

            if ($new_username !== $username) {
                $cek = mysqli_query($conn,
                    "SELECT username FROM users WHERE username='$new_username_esc'");
                if (mysqli_num_rows($cek) > 0) {
                    $error = 'Username sudah digunakan.';
                }
            }

            if ($error === '') {
                $sql = "UPDATE users SET username='$new_username_esc', role='$role_esc'";

                if ($password !== '') {
                    $password_hash = md5($password);
                    $sql .= ", password='$password_hash'";
                }

                $sql .= " WHERE username='$username_esc'";
                mysqli_query($conn, $sql);

                if ($new_username === auth_username()) {
                    auth_set_user($new_username, $role);
                }

                activity_log($conn, 'edit', 'user', "Mengedit user: $username → $new_username ($role)");

                header('Location: index.php');
                exit;
            }
        }
    }
}

$active = 'users';
$page_title = 'Edit User';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<main class="app-content">

    <div class="app-page-header">
        <h1>Edit User</h1>
        <p class="breadcrumb-text">Perbarui data akun pengguna</p>
    </div>

    <?php if ($error) { ?>
        <div class="app-flash app-flash--error"><?= htmlspecialchars($error); ?></div>
    <?php } ?>

    <div class="app-form-card">
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control"
                       value="<?= htmlspecialchars($row['username']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="mb-4">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="">Pilih Role</option>
                    <?php
                    $roles_list_q = mysqli_query($conn, "SELECT nama_role, is_admin FROM roles ORDER BY nama_role ASC");
                    while ($r = mysqli_fetch_assoc($roles_list_q)) {
                        $selected = ($r['nama_role'] === $row['role']) ? 'selected' : '';
                        $label = strtoupper($r['nama_role']) . ($r['is_admin'] == 1 ? ' (Admin)' : ' (Petugas)');
                        ?>
                        <option value="<?= htmlspecialchars($r['nama_role']); ?>" <?= $selected; ?>>
                            <?= htmlspecialchars($label); ?>
                        </option>
                    <?php } ?>
                </select>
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

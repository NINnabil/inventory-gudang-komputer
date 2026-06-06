<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/auth.php';
auth_start();

if (auth_is_logged_in()) {
    require_once __DIR__ . '/../config/app.php';
    header('Location: ' . app_url('dashboard.php'));
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    include __DIR__ . '/../config/koneksi.php';

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
        "SELECT u.*, r.is_admin FROM users u 
         LEFT JOIN roles r ON u.role = r.nama_role 
         WHERE u.username='$username' AND u.password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        $role = $user['role'] ?: 'petugas';
        $is_admin = isset($user['is_admin']) ? (int)$user['is_admin'] : ((strtolower($role) === 'admin') ? 1 : 0);

        auth_set_user($username, $role);
        $_SESSION['is_admin'] = $is_admin;

        require_once __DIR__ . '/../config/activity.php';
        activity_log($conn, 'login', 'auth', "Login sebagai $role");

        require_once __DIR__ . '/../config/app.php';
        header('Location: ' . app_url('dashboard.php'));
        exit;
    }

    $error = 'Username atau password salah';
}

require_once __DIR__ . '/../config/app.php';
$page_title = 'Login Sistem';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= app_asset('assets/css/app.css') ?>?v=<?= time(); ?>" rel="stylesheet">
</head>
<body>

<div class="login-page">
    <div class="login-card">
        <div class="login-card__icon">💻</div>
        <h2>Login Sistem</h2>
        <p class="login-card__subtitle">Sistem Persediaan Gudang Komputer</p>

        <?php if ($error) { ?>
            <div class="login-alert"><?= htmlspecialchars($error) ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="login-hint mt-3">
            <p class="mb-1"><strong>Administrator</strong> — akses penuh (kelola user, export, log aktivitas)</p>
            <p class="mb-0"><strong>Petugas Gudang</strong> — operasional gudang (barang & transaksi, export & cetak laporan)</p>
            <p class="login-hint__demo mt-2">Demo petugas: <code>petugas</code> / <code>petugas123</code></p>
        </div>
    </div>
</div>

</body>
</html>

<?php

require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';

include '../config/koneksi.php';

$username = trim($_GET['username'] ?? '');
$username_esc = mysqli_real_escape_string($conn, $username);

if ($username !== '' && $username !== auth_username()) {
    $admin_count = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM users WHERE role='admin'"))['total'];

    $target = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT role FROM users WHERE username='$username_esc'"));

    if ($target && !($target['role'] === 'admin' && (int) $admin_count <= 1)) {
        mysqli_query($conn, "DELETE FROM users WHERE username='$username_esc'");
        activity_log($conn, 'hapus', 'user', "Menghapus user: $username");
    }
}

header('Location: index.php');
exit;

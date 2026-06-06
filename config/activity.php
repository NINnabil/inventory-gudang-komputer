<?php

/**
 * Pencatatan aktivitas sistem (hanya admin yang dapat melihat log).
 */

require_once __DIR__ . '/auth.php';

function activity_table_exists($conn)
{
    if (!$conn) {
        return false;
    }

    $result = mysqli_query($conn, "SHOW TABLES LIKE 'activity_log'");

    return $result && mysqli_num_rows($result) > 0;
}

function activity_log_count($conn)
{
    if (!$conn || !activity_table_exists($conn)) {
        return null;
    }

    $result = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM activity_log');

    if (!$result) {
        return null;
    }

    $row = mysqli_fetch_assoc($result);

    return (int) ($row['total'] ?? 0);
}

function activity_log($conn, $action, $module, $description = '')
{
    if (!$conn || !auth_is_logged_in() || !activity_table_exists($conn)) {
        return false;
    }

    $username = mysqli_real_escape_string($conn, auth_username());
    $role = mysqli_real_escape_string($conn, auth_role());
    $action = mysqli_real_escape_string($conn, $action);
    $module = mysqli_real_escape_string($conn, $module);
    $description = mysqli_real_escape_string($conn, $description);

    return (bool) mysqli_query($conn,
        "INSERT INTO activity_log (username, role, action, module, description)
         VALUES ('$username', '$role', '$action', '$module', '$description')");
}

function activity_action_label($action)
{
    $labels = [
        'tambah' => 'Tambah',
        'edit' => 'Edit',
        'hapus' => 'Hapus',
        'login' => 'Login',
        'logout' => 'Logout',
    ];

    return $labels[$action] ?? ucfirst($action);
}

function activity_module_label($module)
{
    $labels = [
        'barang' => 'Data Barang',
        'masuk' => 'Barang Masuk',
        'keluar' => 'Barang Keluar',
        'user' => 'Kelola User',
        'laporan' => 'Laporan',
        'auth' => 'Autentikasi',
    ];

    return $labels[$module] ?? ucfirst($module);
}

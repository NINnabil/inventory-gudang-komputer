<?php

/**
 * Autentikasi & otorisasi berbasis role.
 * admin    — akses penuh (CRUD, kelola user, export, log aktivitas)
 * petugas  — operasional gudang (tambah/edit barang & transaksi, export & cetak laporan)
 */

function auth_start()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function auth_is_logged_in()
{
    auth_start();
    return !empty($_SESSION['login']);
}

function auth_role()
{
    auth_start();
    return $_SESSION['role'] ?? 'admin';
}

function auth_is_admin()
{
    auth_start();
    return !empty($_SESSION['is_admin']);
}

function auth_username()
{
    auth_start();
    return $_SESSION['username'] ?? '';
}

function auth_role_label()
{
    return strtoupper(auth_role());
}

function require_login($redirect = null)
{
    auth_start();
    if (!auth_is_logged_in()) {
        require_once __DIR__ . '/app.php';
        $target = $redirect ?? app_url('auth/login.php');
        header('Location: ' . $target);
        exit;
    }
}

function require_admin()
{
    require_login();
    if (!auth_is_admin()) {
        require_once __DIR__ . '/app.php';
        $_SESSION['flash_error'] = 'Akses ditolak. Hanya Administrator yang dapat melakukan tindakan ini.';
        header('Location: ' . app_url('dashboard.php'));
        exit;
    }
}

function auth_set_user($username, $role)
{
    auth_start();
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
}

function flash_take($key)
{
    auth_start();
    if (empty($_SESSION[$key])) {
        return null;
    }
    $msg = $_SESSION[$key];
    unset($_SESSION[$key]);
    return $msg;
}

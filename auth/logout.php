<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/activity.php';
require_once __DIR__ . '/../config/app.php';

if (auth_is_logged_in()) {
    activity_log($conn, 'logout', 'auth', 'Logout');
}

auth_start();
session_destroy();

header('Location: ' . app_url('auth/login.php'));
exit;

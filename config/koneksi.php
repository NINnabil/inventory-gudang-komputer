<?php

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect(
    "localhost",
    "root",
    "",
    "db_gudang_komputer"
);

if (!$conn) {
    die(
        '<div style="font-family:sans-serif;max-width:520px;margin:80px auto;padding:24px;border:1px solid #fecaca;background:#fef2f2;border-radius:12px;color:#991b1b;">'
        . '<strong>Database tidak terhubung.</strong><br><br>'
        . '1. Buka XAMPP → klik <strong>Start</strong> pada Apache dan MySQL.<br>'
        . '2. Import database <code>db_gudang_komputer</code> di phpMyAdmin.<br>'
        . '3. Buka aplikasi lewat browser: <code>http://localhost/toko-komputer-cursor/</code> (bukan double-click file .php).'
        . '</div>'
    );
}

mysqli_set_charset($conn, 'utf8mb4');

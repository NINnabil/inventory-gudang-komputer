<?php
/**
 * URL dasar aplikasi (otomatis dari document root XAMPP/Apache).
 * Contoh: /toko-komputer-cursor/
 */
function app_base_url()
{
    static $base = null;

    if ($base !== null) {
        return $base;
    }

    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $appRoot = realpath(dirname(__DIR__));

    if ($docRoot && $appRoot) {
        $docRoot = str_replace('\\', '/', $docRoot);
        $appRoot = str_replace('\\', '/', $appRoot);

        if (strpos($appRoot, $docRoot) === 0) {
            $relative = substr($appRoot, strlen($docRoot));
            $base = '/' . trim($relative, '/') . '/';
            return $base;
        }
    }

    // Fallback: dari lokasi script (mis. /toko-komputer-cursor/auth/login.php)
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $parts = explode('/', trim($script, '/'));

    if (in_array(end($parts), ['auth', 'barang', 'masuk', 'keluar', 'laporan', 'config', 'includes'], true)) {
        array_pop($parts);
    }

    $base = '/' . implode('/', $parts);
    $base = rtrim($base, '/') . '/';
    if ($base === '//') {
        $base = '/';
    }

    return $base;
}

function app_asset($path)
{
    return app_base_url() . ltrim($path, '/');
}

function app_url($path)
{
    return app_base_url() . ltrim($path, '/');
}

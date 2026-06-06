<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/laporan.php';

require_login();

$jenis = $_GET['jenis'] ?? 'semua';
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? '';

if (!laporan_jenis_valid($jenis)) {
    $jenis = 'semua';
}

$rows = laporan_build_query($conn, $jenis, $dari, $sampai, $kategori, $bulan, $tahun);
$judul = laporan_judul($jenis);

$filter_parts = [];
if ($dari && $sampai) {
    $filter_parts[] = date('d/m/Y', strtotime($dari)) . ' – ' . date('d/m/Y', strtotime($sampai));
} else {
    $filter_parts[] = 'Semua periode';
}

if ($kategori) {
    $filter_parts[] = 'Kategori: ' . $kategori;
}

if ($bulan) {
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $filter_parts[] = 'Bulan: ' . ($months[(int)$bulan] ?? $bulan);
}

if ($tahun) {
    $filter_parts[] = 'Tahun: ' . $tahun;
}

$periode_teks = implode(' · ', $filter_parts);
$show_print_btn = true;
$auto_print = false;

include __DIR__ . '/_layout.php';

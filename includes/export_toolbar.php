<?php
/**
 * Toolbar unduh laporan transaksi.
 * Variabel: $export_jenis (masuk|keluar|semua), $export_dari, $export_sampai (opsional)
 * Semua role login: Excel, PDF, Cetak
 */
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/laporan.php';
require_once dirname(__DIR__) . '/config/auth.php';

if (!isset($export_jenis)) {
    $export_jenis = 'semua';
}
$export_dari = $export_dari ?? '';
$export_sampai = $export_sampai ?? '';
$export_kategori = $export_kategori ?? '';
$export_bulan = $export_bulan ?? '';
$export_tahun = $export_tahun ?? '';
$qs = laporan_query_string($export_jenis, $export_dari, $export_sampai, $export_kategori, $export_bulan, $export_tahun);
?>
<div class="export-toolbar">
    <span class="export-toolbar__label"><i class="bi bi-download"></i> Unduh Laporan:</span>
    <a href="<?= app_url('laporan/excel.php?' . $qs); ?>" class="btn btn-success btn-sm">
        <i class="bi bi-file-earmark-excel"></i> Excel
    </a>
    <a href="<?= app_url('laporan/pdf.php?' . $qs); ?>" class="btn btn-danger btn-sm" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
    <a href="<?= app_url('laporan/cetak.php?' . $qs); ?>" class="btn btn-secondary btn-sm" target="_blank">
        <i class="bi bi-printer"></i> Cetak
    </a>
</div>

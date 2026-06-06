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
$filename = 'laporan_' . $jenis . '_' . date('Y-m-d_His') . '.xls';

$filter_parts = [];
if ($dari && $sampai) {
    $filter_parts[] = 'Periode: ' . date('d/m/Y', strtotime($dari)) . ' - ' . date('d/m/Y', strtotime($sampai));
} else {
    $filter_parts[] = 'Periode: Semua';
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
$filter_info = implode(' | ', $filter_parts);

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
?>
<table border="1">
    <tr>
        <th colspan="7"><?= htmlspecialchars($judul); ?> — Gudang Komputer</th>
    </tr>
    <tr>
        <th colspan="7">Filter: <?= htmlspecialchars($filter_info); ?></th>
    </tr>
    <tr>
        <th colspan="7">Dicetak: <?= date('d/m/Y H:i'); ?></th>
    </tr>
    <tr>
        <th>No</th>
        <th>Tipe</th>
        <th>Tanggal</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Satuan</th>
    </tr>
    <?php
    $no = 1;
    if ($rows && mysqli_num_rows($rows) > 0) {
        while ($row = mysqli_fetch_assoc($rows)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['tipe']); ?></td>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($row['tanggal']))); ?></td>
                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                <td><?= (int) $row['jumlah']; ?></td>
                <td><?= htmlspecialchars($row['satuan']); ?></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="7">Tidak ada data</td></tr>';
    }
    ?>
</table>

<?php
/**
 * Layout HTML laporan transaksi (cetak / PDF).
 * Variabel: $judul, $rows (mysqli_result), $periode_teks, $show_print_btn
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($judul); ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 1.5rem; color: #0f172a; }
        h1 { font-size: 1.25rem; margin: 0 0 0.25rem; }
        .meta { color: #64748b; font-size: 0.9rem; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { border: 1px solid #334155; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; }
        .badge-masuk { color: #166534; font-weight: 600; }
        .badge-keluar { color: #b45309; font-weight: 600; }
        .toolbar { margin-bottom: 1rem; }
        .toolbar button, .toolbar a {
            display: inline-block; padding: 0.45rem 1rem; margin-right: 0.5rem;
            border-radius: 6px; text-decoration: none; font-size: 0.9rem; cursor: pointer;
            border: none;
        }
        .btn-print { background: #2563eb; color: #fff; }
        .btn-back { background: #e2e8f0; color: #0f172a; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

<?php if (!empty($show_print_btn)) { ?>
<div class="toolbar no-print">
    <button type="button" class="btn-print" onclick="window.print()">Simpan / Cetak PDF</button>
    <a href="javascript:history.back()" class="btn-back">Kembali</a>
</div>
<?php } ?>

<h1><?= htmlspecialchars($judul); ?></h1>
<p class="meta">
    Sistem Persediaan Gudang Komputer<br>
    Dicetak: <?= date('d F Y H:i'); ?>
    <?php if (!empty($periode_teks)) { ?> · Periode: <?= htmlspecialchars($periode_teks); ?><?php } ?>
    <?php if (function_exists('auth_username') && auth_username()) { ?>
        · Oleh: <?= htmlspecialchars(auth_username()); ?> (<?= htmlspecialchars(auth_role_label()); ?>)
    <?php } ?>
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tipe</th>
            <th>Tanggal</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Satuan</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    $total_baris = 0;
    if ($rows && mysqli_num_rows($rows) > 0) {
        while ($row = mysqli_fetch_assoc($rows)) {
            $total_baris++;
            $tipe = $row['tipe'];
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td class="<?= $tipe === 'Masuk' ? 'badge-masuk' : 'badge-keluar'; ?>"><?= htmlspecialchars($tipe); ?></td>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($row['tanggal']))); ?></td>
                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                <td><?= (int) $row['jumlah']; ?></td>
                <td><?= htmlspecialchars($row['satuan']); ?></td>
            </tr>
        <?php }
    } else { ?>
        <tr>
            <td colspan="7" style="text-align:center;color:#64748b;">Tidak ada data transaksi.</td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<?php if ($total_baris > 0) { ?>
<p class="meta" style="margin-top:0.75rem;">Total baris: <?= $total_baris; ?></p>
<?php } ?>

<?php if (!empty($auto_print)) { ?>
<script>window.addEventListener('load', function () { window.print(); });</script>
<?php } ?>

</body>
</html>

<?php

require_once '../config/auth.php';
require_login();

include "../config/koneksi.php";

$data = mysqli_query($conn,
"SELECT * FROM barang");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, sans-serif; padding: 1.5rem; }
        h2 { font-size: 1.25rem; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body onload="window.print()">

<h2>Data Barang Gudang Komputer</h2>
<p style="color:#64748b;font-size:0.9rem;">Dicetak: <?= date('d F Y H:i'); ?></p>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Satuan</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= htmlspecialchars($row['kode_barang']); ?></td>
            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
            <td><?= htmlspecialchars($row['kategori']); ?></td>
            <td><?= $row['stok']; ?></td>
            <td><?= htmlspecialchars($row['satuan']); ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</body>
</html>

<?php

/**
 * Query laporan transaksi barang masuk / keluar.
 */

function laporan_jenis_valid($jenis)
{
    return in_array($jenis, ['masuk', 'keluar', 'semua'], true);
}

function laporan_build_query($conn, $jenis, $dari = '', $sampai = '', $kategori = '', $bulan = '', $tahun = '')
{
    $jenis = laporan_jenis_valid($jenis) ? $jenis : 'semua';

    $filter = '';
    if ($dari !== '' && $sampai !== '') {
        $dari_esc = mysqli_real_escape_string($conn, $dari);
        $sampai_esc = mysqli_real_escape_string($conn, $sampai);
        $filter .= " AND tanggal BETWEEN '$dari_esc' AND '$sampai_esc'";
    }
    if ($kategori !== '') {
        $kategori_esc = mysqli_real_escape_string($conn, $kategori);
        $filter .= " AND b.kategori = '$kategori_esc'";
    }
    if ($bulan !== '') {
        $bulan_esc = (int)$bulan;
        $filter .= " AND MONTH(tanggal) = $bulan_esc";
    }
    if ($tahun !== '') {
        $tahun_esc = (int)$tahun;
        $filter .= " AND YEAR(tanggal) = $tahun_esc";
    }

    if ($jenis === 'masuk') {
        $sql = "SELECT 'Masuk' AS tipe, bm.tanggal, b.kode_barang, b.nama_barang, bm.jumlah, b.satuan
                FROM barang_masuk bm
                INNER JOIN barang b ON bm.id_barang = b.id_barang
                WHERE 1=1 $filter
                ORDER BY bm.tanggal DESC, bm.id_masuk DESC";
    } elseif ($jenis === 'keluar') {
        $sql = "SELECT 'Keluar' AS tipe, bk.tanggal, b.kode_barang, b.nama_barang, bk.jumlah, b.satuan
                FROM barang_keluar bk
                INNER JOIN barang b ON bk.id_barang = b.id_barang
                WHERE 1=1 $filter
                ORDER BY bk.tanggal DESC, bk.id_keluar DESC";
    } else {
        $sql = "SELECT * FROM (
                    SELECT 'Masuk' AS tipe, bm.tanggal, b.kode_barang, b.nama_barang, bm.jumlah, b.satuan, bm.id_masuk AS urut_id
                    FROM barang_masuk bm
                    INNER JOIN barang b ON bm.id_barang = b.id_barang
                    WHERE 1=1 $filter
                    UNION ALL
                    SELECT 'Keluar' AS tipe, bk.tanggal, b.kode_barang, b.nama_barang, bk.jumlah, b.satuan, bk.id_keluar AS urut_id
                    FROM barang_keluar bk
                    INNER JOIN barang b ON bk.id_barang = b.id_barang
                    WHERE 1=1 $filter
                ) AS gabungan
                ORDER BY tanggal DESC, urut_id DESC";
    }

    return mysqli_query($conn, $sql);
}

function laporan_judul($jenis)
{
    $map = [
        'masuk' => 'Laporan Barang Masuk',
        'keluar' => 'Laporan Barang Keluar',
        'semua' => 'Laporan Transaksi (Masuk & Keluar)',
    ];
    return $map[$jenis] ?? $map['semua'];
}

function laporan_query_string($jenis, $dari = '', $sampai = '', $kategori = '', $bulan = '', $tahun = '')
{
    $params = ['jenis' => $jenis];
    if ($dari !== '') {
        $params['dari'] = $dari;
    }
    if ($sampai !== '') {
        $params['sampai'] = $sampai;
    }
    if ($kategori !== '') {
        $params['kategori'] = $kategori;
    }
    if ($bulan !== '') {
        $params['bulan'] = $bulan;
    }
    if ($tahun !== '') {
        $params['tahun'] = $tahun;
    }
    return http_build_query($params);
}

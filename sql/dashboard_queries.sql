-- Referensi struktur & query Dashboard (db_gudang_komputer)
-- Tidak wajib dijalankan jika database sudah ada.

-- Struktur tabel yang dipakai:
-- barang (id_barang, kode_barang, nama_barang, kategori, stok, satuan)
-- barang_masuk (id_masuk, id_barang, tanggal, jumlah)
-- barang_keluar (id_keluar, id_barang, tanggal, jumlah)

-- 1. Total barang
SELECT COUNT(*) AS total FROM barang;

-- 2. Total stok
SELECT COALESCE(SUM(stok), 0) AS total FROM barang;

-- 3. Barang masuk bulan ini (SUM jumlah)
SELECT COALESCE(SUM(jumlah), 0) AS total
FROM barang_masuk
WHERE MONTH(tanggal) = MONTH(CURDATE())
  AND YEAR(tanggal) = YEAR(CURDATE());

-- 4. Barang keluar bulan ini (SUM jumlah)
SELECT COALESCE(SUM(jumlah), 0) AS total
FROM barang_keluar
WHERE MONTH(tanggal) = MONTH(CURDATE())
  AND YEAR(tanggal) = YEAR(CURDATE());

-- 5. Stok minim (<= 20)
SELECT COUNT(*) AS total FROM barang WHERE stok <= 20;

-- 6. Grafik 12 bulan - masuk
SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
       COALESCE(SUM(jumlah), 0) AS total
FROM barang_masuk
WHERE tanggal >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
GROUP BY DATE_FORMAT(tanggal, '%Y-%m');

-- 7. Grafik 12 bulan - keluar
SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
       COALESCE(SUM(jumlah), 0) AS total
FROM barang_keluar
WHERE tanggal >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
GROUP BY DATE_FORMAT(tanggal, '%Y-%m');

-- 8. Barang hampir habis (5 terendah, stok <= 20)
SELECT kode_barang, nama_barang, kategori, stok, satuan
FROM barang
WHERE stok <= 20
ORDER BY stok ASC, nama_barang ASC
LIMIT 5;

-- 9. Top stok gudang (5 terbesar)
SELECT kode_barang, nama_barang, kategori, stok, satuan
FROM barang
ORDER BY stok DESC, nama_barang ASC
LIMIT 5;

-- 10. Ringkasan kondisi gudang
SELECT
  SUM(CASE WHEN stok > 20 THEN 1 ELSE 0 END) AS stok_aman,
  SUM(CASE WHEN stok BETWEEN 1 AND 20 THEN 1 ELSE 0 END) AS stok_minim,
  SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) AS stok_habis
FROM barang;

-- 11. Statistik kategori
SELECT kategori, COUNT(*) AS jumlah
FROM barang
GROUP BY kategori
ORDER BY jumlah DESC;

-- 12. Aktivitas terbaru (10)
SELECT * FROM (
  SELECT 'masuk' AS tipe, bm.tanggal, b.nama_barang, bm.jumlah, bm.id_masuk AS urut_id
  FROM barang_masuk bm
  INNER JOIN barang b ON bm.id_barang = b.id_barang
  UNION ALL
  SELECT 'keluar' AS tipe, bk.tanggal, b.nama_barang, bk.jumlah, bk.id_keluar AS urut_id
  FROM barang_keluar bk
  INNER JOIN barang b ON bk.id_barang = b.id_barang
) AS aktivitas
ORDER BY tanggal DESC, urut_id DESC
LIMIT 10;

-- 13. Barang terbaru (tetap)
SELECT * FROM barang ORDER BY id_barang DESC LIMIT 5;

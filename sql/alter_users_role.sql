-- Jalankan di phpMyAdmin (database: db_gudang_komputer)
-- Menambah kolom role & akun petugas untuk kriteria 2 role login

ALTER TABLE `users`
  ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'admin' AFTER `password`;

-- Set role admin untuk user yang sudah ada
UPDATE `users` SET `role` = 'admin' WHERE `role` = '' OR `role` IS NULL;

-- Akun petugas (password: petugas123)
INSERT INTO `users` (`username`, `password`, `role`)
SELECT 'petugas', MD5('petugas123'), 'petugas'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'petugas');

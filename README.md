# Sistem Gudang Komputer (Inventory)

## Cara menjalankan (XAMPP)

1. Salin folder proyek ini ke `C:\xampp\htdocs\toko-komputer-cursor`
   (atau buat symlink — jangan buka file `.php` langsung dari OneDrive dengan double-click).

2. Buka **XAMPP Control Panel** → **Start** **Apache** dan **MySQL**.

3. Import database `db_gudang_komputer` di phpMyAdmin (`http://localhost/phpmyadmin`).

4. **Penting — setup role & log aktivitas:** jalankan skrip SQL berikut di database Anda:
   - `sql/alter_users_role.sql` — kolom `role` & akun petugas demo
   - `sql/create_activity_log.sql` — tabel log aktivitas (menu Aktivitas, admin only)

5. Buka browser:
   ```
   http://localhost/toko-komputer-cursor/
   ```
   Halaman login akan terbuka otomatis.

## Login (2 role)

| Role | Username | Password | Hak akses |
|------|----------|----------|-----------|
| **Administrator** | `admin` (sesuai DB Anda) | sesuai data import | Akses penuh |
| **Petugas Gudang** | `petugas` | `petugas123` | Operasional gudang |

### Pembagian hak akses

| Fitur | Administrator | Petugas Gudang |
|-------|:-------------:|:--------------:|
| Dashboard (statistik) | ✅ | ✅ |
| Tambah / Edit barang | ✅ | ✅ |
| Hapus barang | ✅ | ❌ |
| Tambah / Edit barang masuk | ✅ | ✅ |
| Hapus barang masuk | ✅ | ❌ |
| Tambah / Edit barang keluar | ✅ | ✅ |
| Hapus barang keluar | ✅ | ❌ |
| Kelola User | ✅ | ❌ |
| Laporan (lihat & cetak) | ✅ | ✅ |
| Export Excel / PDF | ✅ | ❌ |
| Log Aktivitas Sistem | ✅ | ❌ |

## Fitur sesuai kriteria LSP

| Kriteria | Status |
|----------|--------|
| 2 role login (admin & petugas) | ✅ |
| Input data | ✅ (barang, masuk, keluar) |
| Edit data | ✅ (barang & transaksi — admin & petugas) |
| Hapus data | ✅ (admin only) |
| Dashboard menampilkan data | ✅ |
| Kelola user (admin) | ✅ |
| Log aktivitas (admin) | ✅ |
| Unduh transaksi Excel / PDF / cetak | ✅ (semua role login) |

### Unduh laporan transaksi

- **Excel** — unduh file `.xls` (admin)
- **PDF** — halaman khusus; klik *Simpan / Cetak PDF* (admin)
- **Cetak** — langsung membuka dialog cetak (admin & petugas)

Tombol unduh tersedia di: Dashboard, Barang Masuk, Barang Keluar, dan halaman Laporan Transaksi.

## Masalah umum

| Gejala | Solusi |
|--------|--------|
| Halaman kosong / tidak ada yang tampil | Pastikan Apache & MySQL sudah Start |
| "Database tidak terhubung" | Start MySQL, cek nama DB `db_gudang_komputer` |
| Login petugas gagal | Jalankan `sql/alter_users_role.sql` |
| Menu Aktivitas kosong / error | Jalankan `sql/create_activity_log.sql` |
| CSS tidak muncul | Akses lewat `http://localhost/...`, bukan `file:///` |
| 404 Not Found | Pastikan folder ada di `htdocs` dan URL sesuai nama folder |

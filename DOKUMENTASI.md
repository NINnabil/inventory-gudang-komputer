# Dokumentasi Proyek: Sistem Gudang Komputer (Inventory)

## Perangkat dan Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP (Native/Procedural), HTML5, CSS3, dan JavaScript.
* **Framework CSS:** Bootstrap 5 (Frontend UI Layout & Components).
* **Font & Ikon:** Google Fonts (Plus Jakarta Sans) dan Bootstrap Icons.
* **Web Server:** Apache atau Nginx (melalui lingkungan pengembangan seperti XAMPP atau Laragon).
* **Database:** MySQL atau MariaDB.
* **Software Perancangan & Development:** Visual Studio Code, phpMyAdmin, Draw.io/StarUML, dan Figma.
* **Browser:** Google Chrome, Mozilla Firefox, atau Microsoft Edge.

---

## Kebutuhan Fungsional
Sistem Gudang Komputer Inventory ini menggunakan dua jenis hak akses pengguna (Role):
1. **Administrator (Admin)**
   Admin memiliki hak akses penuh untuk mengelola seluruh data master, melakukan transaksi masuk/keluar, menghapus data, mengunduh laporan, mengelola pengguna (user & role), serta memantau log aktivitas sistem.
2. **Petugas Gudang (Petugas)**
   Petugas memiliki hak akses terbatas yang berfokus pada kegiatan operasional gudang, seperti melihat data master (kategori & barang), menambah/mengedit barang, mencatat transaksi barang masuk & keluar, serta melihat dan mencetak laporan. Petugas *tidak* memiliki hak menghapus data, mengelola pengguna, mengekspor format Excel/PDF, maupun melihat log aktivitas.

### Hak Akses Pengguna
| Pengguna | Kebutuhan Fungsional |
|---|---|
| **Administrator** | Login, kelola data kategori, kelola data barang (CRUD), kelola transaksi barang masuk (CRUD), kelola transaksi barang keluar (CRUD), mencetak dan mengekspor laporan (PDF/Excel), kelola user & role, memantau log aktivitas sistem, serta logout. |
| **Petugas Gudang** | Login, melihat data kategori, mengelola data barang (tambah/edit/baca, tanpa hapus), mengelola transaksi barang masuk (tambah/edit/baca, tanpa hapus), mengelola transaksi barang keluar (tambah/edit/baca, tanpa hapus), mencetak laporan (tanpa ekspor Excel/PDF), serta logout. |

### Deskripsi Kebutuhan Fungsional
| No | Kebutuhan Fungsional | Deskripsi |
|---|---|---|
| 1 | **Manajemen Autentikasi** | Sistem menyediakan fitur login dan logout untuk mengamankan akses pengguna sesuai dengan role masing-masing (Admin / Petugas). |
| 2 | **Manajemen Kategori** | Sistem dapat melakukan operasi CRUD (Create, Read, Update, Delete) pada tabel kategori klasifikasi barang komputer. |
| 3 | **Manajemen Barang** | Sistem dapat mengelola data master barang komputer (CRUD) yang terhubung dengan kategori. Hak hapus barang dibatasi hanya untuk Administrator. |
| 4 | **Manajemen Transaksi Masuk** | Sistem mencatat transaksi barang masuk ke gudang dan secara otomatis meningkatkan jumlah stok barang yang bersangkutan. |
| 5 | **Manajemen Transaksi Keluar** | Sistem mencatat transaksi barang keluar dari gudang dengan validasi sisa stok serta secara otomatis mengurangi jumlah stok barang. |
| 6 | **Kelola User & Role** | Sistem (hanya untuk Admin) menyediakan fitur untuk menambah, mengubah, dan menghapus akun pengguna (username, password, role) serta mengelola nama-nama role. |
| 7 | **Log Aktivitas Sistem** | Sistem mencatat setiap aksi penting (login, tambah, ubah, hapus) ke dalam tabel log aktivitas untuk audit (hanya dapat dipantau oleh Admin). |
| 8 | **Pembuatan & Ekspor Laporan** | Sistem menyajikan laporan transaksi masuk/keluar yang dapat difilter berdasarkan rentang tanggal, kategori, bulan, dan tahun. Laporan dapat dicetak langsung (semua role) atau diekspor ke Excel dan PDF (hanya Admin). |

---

## Kebutuhan Non-Fungsional
| Komponen | Keterangan / Spesifikasi |
|---|---|
| **Bahasa Utama** | PHP Native (Tanpa Framework Backend) |
| **Database** | MySQL / MariaDB (`db_gudang_komputer`) |
| **Styling & CSS** | Custom CSS Modern (`assets/css/app.css`) dipadukan dengan Bootstrap 5 |
| **Template Engine** | PHP native-include templating (`includes/head.php`, `includes/sidebar.php`, `includes/footer.php`) |
| **Autentikasi** | Session-based authentication PHP dengan enkripsi MD5 untuk password |
| **Grafik Dashboard** | Chart.js (Menampilkan tren visual transaksi masuk vs keluar selama 12 bulan terakhir) |

---

## Rancangan Halaman
Berikut adalah halaman-halaman yang diimplementasikan pada Sistem Gudang Komputer:
1. **Halaman Login**
   Digunakan sebagai gerbang autentikasi sebelum masuk ke sistem. Menampilkan kolom Username dan Password dengan petunjuk demo akun.
   * File path: [auth/login.php](file:///c:/xampp/htdocs/toko-komputer5/auth/login.php)
2. **Halaman Dashboard**
   Menampilkan statistik penting (Total Barang, Total Stok, Masuk Bulan Ini, Keluar Bulan Ini, Stok Minim), grafik perbandingan transaksi masuk vs keluar menggunakan Chart.js, visualisasi kondisi gudang (stok aman, minim, habis), ringkasan stok per kategori, barang hampir habis, top stok gudang, aktivitas terbaru, dan 5 barang terbaru.
   * File path: [dashboard.php](file:///c:/xampp/htdocs/toko-komputer5/dashboard.php)
3. **Halaman Data Kategori**
   Digunakan untuk mengelola kategori klasifikasi barang secara interaktif dengan form tambah/edit di samping tabel list kategori.
   * File path: [kategori/index.php](file:///c:/xampp/htdocs/toko-komputer5/kategori/index.php)
4. **Halaman Data Barang**
   Menampilkan tabel data barang beserta kode, nama, kategori, sisa stok, satuan, dan aksi pencarian serta tambah, ubah, hapus, dan cetak data.
   * File path: [barang/index.php](file:///c:/xampp/htdocs/toko-komputer5/barang/index.php)
5. **Halaman Transaksi Barang Masuk**
   Digunakan untuk memantau riwayat barang masuk ke dalam inventori dan menambahkan catatan stok masuk.
   * File path: [masuk/index.php](file:///c:/xampp/htdocs/toko-komputer5/masuk/index.php)
6. **Halaman Transaksi Barang Keluar**
   Digunakan untuk memantau riwayat barang keluar dan mencatat pengurangan stok barang dengan aman.
   * File path: [keluar/index.php](file:///c:/xampp/htdocs/toko-komputer5/keluar/index.php)
7. **Halaman Laporan Transaksi**
   Menyediakan fitur penyaringan data transaksi berdasarkan jenis (semua/masuk/keluar), tanggal mulai-selesai, kategori, bulan, dan tahun, serta tombol cetak print atau ekspor file Excel dan PDF.
   * File path: [laporan/index.php](file:///c:/xampp/htdocs/toko-komputer5/laporan/index.php)
8. **Halaman Kelola User & Role**
   Menyediakan fungsi kelola pengguna sistem (hanya Admin) untuk mendaftarkan akun petugas atau administrator baru dan mengelola tingkatan role/akses.
   * File path: [users/index.php](file:///c:/xampp/htdocs/toko-komputer5/users/index.php)
9. **Halaman Aktivitas**
   Menampilkan riwayat log aktivitas pengguna saat berinteraksi dengan sistem demi alasan keamanan dan monitoring.
   * File path: [aktivitas/index.php](file:///c:/xampp/htdocs/toko-komputer5/aktivitas/index.php)

---

## Perancangan Database

### Tabel & Fungsinya
| Nama Tabel | Fungsi |
|---|---|
| **users** | Menyimpan data otentikasi pengguna sistem (username, password, role). |
| **roles** | Menyimpan klasifikasi jenis otorisasi/role dalam sistem (nama_role, is_admin). |
| **kategori** | Menyimpan data kategori klasifikasi barang. |
| **barang** | Menyimpan master data barang beserta stok saat ini dan satuannya. |
| **barang_masuk** | Menyimpan catatan transaksi barang masuk ke gudang. |
| **barang_keluar** | Menyimpan catatan transaksi barang keluar dari gudang. |
| **activity_log** | Menyimpan catatan jejak aktivitas operasional pengguna dalam sistem. |

### Struktur Database Lengkap

#### 1. Tabel `users`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **username** | varchar(50) | **Primary Key** - Nama akun pengguna |
| **password** | varchar(32) | Sandi masuk pengguna (di-hash dengan MD5) |
| **role** | varchar(20) | Hak akses / tingkatan peran pengguna (FK ke tabel `roles`) |

#### 2. Tabel `roles`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **nama_role** | varchar(20) | **Primary Key** - Nama tingkatan peran (e.g. `admin`, `petugas`) |
| **is_admin** | tinyint(1) | Penanda status administrator (1 = ya, 0 = tidak) |

#### 3. Tabel `kategori`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **id_kategori** | int | **Primary Key** - Auto Increment |
| **nama_kategori** | varchar(100) | Nama kategori barang (e.g. `RAM`, `Processor`) |

#### 4. Tabel `barang`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **id_barang** | int | **Primary Key** - Auto Increment |
| **kode_barang** | varchar(50) | Kode unik identifikasi barang |
| **nama_barang** | varchar(150) | Nama barang komputer |
| **kategori** | varchar(100) | Klasifikasi kategori barang (merujuk ke `nama_kategori`) |
| **stok** | int | Jumlah stok barang saat ini |
| **satuan** | varchar(20) | Satuan kuantitas barang (e.g. `Pcs`, `Unit`) |

#### 5. Tabel `barang_masuk`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **id_masuk** | int | **Primary Key** - Auto Increment |
| **id_barang** | int | **Foreign Key** ke tabel `barang` (`id_barang`) |
| **tanggal** | date | Tanggal transaksi barang masuk |
| **jumlah** | int | Jumlah kuantitas barang yang masuk |

#### 6. Tabel `barang_keluar`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **id_keluar** | int | **Primary Key** - Auto Increment |
| **id_barang** | int | **Foreign Key** ke tabel `barang` (`id_barang`) |
| **tanggal** | date | Tanggal transaksi barang keluar |
| **jumlah** | int | Jumlah kuantitas barang yang keluar |

#### 7. Tabel `activity_log`
| Field | Tipe Data | Keterangan |
|---|---|---|
| **id** | int | **Primary Key** - Auto Increment |
| **username** | varchar(50) | Username pelaku aktivitas |
| **role** | varchar(20) | Tingkat role pelaku aktivitas |
| **action** | varchar(50) | Jenis tindakan (e.g. `login`, `tambah`, `edit`, `hapus`) |
| **module** | varchar(50) | Modul/Menu yang diakses (e.g. `barang`, `kategori`, `auth`) |
| **description** | text | Keterangan detail aktivitas |
| **created_at** | datetime | Waktu pencatatan log aktivitas |

---

## Dokumentasi Struktur Halaman & Codingan Proyek

### 1. Sistem Autentikasi (Login)
Proses validasi pengguna didasarkan pada username dan password terenkripsi MD5. Session menyimpan `username`, `role`, dan `is_admin`.
* File source code: [auth/login.php](file:///c:/xampp/htdocs/toko-komputer5/auth/login.php)

```php
// Proses Verifikasi Login pada login.php
$username = mysqli_real_escape_string($conn, trim($_POST['username']));
$password = md5($_POST['password']);

$query = mysqli_query($conn,
    "SELECT u.*, r.is_admin FROM users u 
     LEFT JOIN roles r ON u.role = r.nama_role 
     WHERE u.username='$username' AND u.password='$password'");

if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    $role = $user['role'] ?: 'petugas';
    $is_admin = isset($user['is_admin']) ? (int)$user['is_admin'] : ((strtolower($role) === 'admin') ? 1 : 0);

    auth_set_user($username, $role);
    $_SESSION['is_admin'] = $is_admin;

    activity_log($conn, 'login', 'auth', "Login sebagai $role");
    header('Location: ' . app_url('dashboard.php'));
    exit;
}
```

### 2. Dashboard
Dashboard menyajikan ringkasan visual dan data statistik. Menghitung data melalui query agregasi cepat.
* File source code: [dashboard.php](file:///c:/xampp/htdocs/toko-komputer5/dashboard.php)

```php
// Ambil statistik utama
$total_barang = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM barang'));
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COALESCE(SUM(stok), 0) AS total FROM barang'));
$masuk_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM barang_masuk WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())"));
$keluar_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM barang_keluar WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())"));
$stok_minim = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM barang WHERE stok <= 20'));
```

### 3. Manajemen Kategori Barang
Menggunakan model interaksi cepat satu halaman untuk tambah, ubah, dan hapus kategori, serta melakukan cascading update pada tabel barang jika nama kategori diubah.
* File source code: [kategori/index.php](file:///c:/xampp/htdocs/toko-komputer5/kategori/index.php)

```php
// Update nama kategori beruntun ke tabel barang (Cascade update manual)
$update = mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama_kategori_esc' WHERE id_kategori=$id_kategori");
if ($update) {
    if ($old_name !== '') {
        $old_name_esc = mysqli_real_escape_string($conn, $old_name);
        mysqli_query($conn, "UPDATE barang SET kategori='$nama_kategori_esc' WHERE kategori='$old_name_esc'");
    }
    activity_log($conn, 'edit', 'kategori', "Mengubah kategori: $old_name → $nama_kategori");
    $success = 'Kategori berhasil diperbarui.';
}
```

### 4. Manajemen Master Barang
Menyimpan detail kode, nama, kategori, stok awal, dan satuan. Dilengkapi fitur pencarian dan pengelompokan yang divalidasi dengan database.
* File source code: [barang/tambah.php](file:///c:/xampp/htdocs/toko-komputer5/barang/tambah.php)

```php
// Simpan data barang
if(isset($_POST['simpan'])){
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];

    mysqli_query($conn,"INSERT INTO barang (kode_barang, nama_barang, kategori, stok, satuan)
                        VALUES ('$kode_barang', '$nama_barang', '$kategori', '$stok', '$satuan')");
    activity_log($conn, 'tambah', 'barang', "Menambah barang: $nama_barang ($kode_barang)");
    header("Location: index.php");
}
```

### 5. Pengelolaan Transaksi Stok (Masuk & Keluar)
Mencatat riwayat kuantitas barang masuk atau keluar dan melakukan pembaruan stok secara atomik.
* File source code barang masuk: [masuk/tambah.php](file:///c:/xampp/htdocs/toko-komputer5/masuk/tambah.php)
* File source code barang keluar: [keluar/tambah.php](file:///c:/xampp/htdocs/toko-komputer5/keluar/tambah.php)

```php
// Proses pencatatan barang masuk dan penambahan stok barang
mysqli_query($conn, "INSERT INTO barang_masuk (id_barang, tanggal, jumlah) VALUES ('$id_barang', '$tanggal', '$jumlah')");
mysqli_query($conn, "UPDATE barang SET stok = stok + '$jumlah' WHERE id_barang='$id_barang'");
```

### 6. Pengelolaan Laporan & Ekspor Transaksi
Membangun kueri dinamis berdasarkan kriteria filter (rentang tanggal, kategori, bulan, tahun) dan menyajikannya dalam format cetak atau format file spreadsheet.
* File source code builder kueri laporan: [config/laporan.php](file:///c:/xampp/htdocs/toko-komputer5/config/laporan.php)
* Halaman visual laporan: [laporan/index.php](file:///c:/xampp/htdocs/toko-komputer5/laporan/index.php)
* Ekspor Excel/PDF: [laporan/export.php](file:///c:/xampp/htdocs/toko-komputer5/laporan/export.php) atau file sejenis.

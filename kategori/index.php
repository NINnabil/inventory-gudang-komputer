<?php
require_once '../config/auth.php';
require_login();
require_once '../config/activity.php';
include '../config/koneksi.php';

$error = '';
$success = '';

// Handle Delete Kategori
if (isset($_GET['hapus'])) {
    $id_kategori = (int)$_GET['hapus'];
    $old_q = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id_kategori=$id_kategori");
    $old_res = mysqli_fetch_assoc($old_q);
    if ($old_res) {
        $nama_kategori = $old_res['nama_kategori'];
        $nama_kategori_esc = mysqli_real_escape_string($conn, $nama_kategori);
        
        // Pengecekan apakah kategori sedang digunakan oleh barang
        $cek_barang = mysqli_query($conn, "SELECT id_barang FROM barang WHERE kategori='$nama_kategori_esc' LIMIT 1");
        if (mysqli_num_rows($cek_barang) > 0) {
            $error = 'Tidak dapat menghapus kategori ini karena masih digunakan oleh beberapa barang.';
        } else {
            mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id_kategori");
            activity_log($conn, 'hapus', 'kategori', "Menghapus kategori: $nama_kategori");
            $success = 'Kategori berhasil dihapus.';
        }
    }
}

// Handle Add / Edit Kategori
if (isset($_POST['simpan_kategori'])) {
    $id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $nama_kategori_esc = mysqli_real_escape_string($conn, $nama_kategori);

        if ($id_kategori > 0) {
            // Edit Mode
            $cek = mysqli_query($conn, "SELECT id_kategori FROM kategori WHERE nama_kategori='$nama_kategori_esc' AND id_kategori != $id_kategori");
            if (mysqli_num_rows($cek) > 0) {
                $error = 'Nama kategori sudah terdaftar.';
            } else {
                $old_q = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id_kategori=$id_kategori");
                $old_res = mysqli_fetch_assoc($old_q);
                $old_name = $old_res['nama_kategori'] ?? '';

                $update = mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama_kategori_esc' WHERE id_kategori=$id_kategori");
                if ($update) {
                    if ($old_name !== '') {
                        $old_name_esc = mysqli_real_escape_string($conn, $old_name);
                        mysqli_query($conn, "UPDATE barang SET kategori='$nama_kategori_esc' WHERE kategori='$old_name_esc'");
                    }
                    activity_log($conn, 'edit', 'kategori', "Mengubah kategori: $old_name → $nama_kategori");
                    $success = 'Kategori berhasil diperbarui.';
                } else {
                    $error = 'Gagal memperbarui kategori.';
                }
            }
        } else {
            // Add Mode
            $cek = mysqli_query($conn, "SELECT id_kategori FROM kategori WHERE nama_kategori='$nama_kategori_esc'");
            if (mysqli_num_rows($cek) > 0) {
                $error = 'Kategori sudah terdaftar.';
            } else {
                $insert = mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori_esc')");
                if ($insert) {
                    activity_log($conn, 'tambah', 'kategori', "Menambah kategori: $nama_kategori");
                    $success = 'Kategori berhasil ditambahkan.';
                } else {
                    $error = 'Gagal menambahkan kategori.';
                }
            }
        }
    }
}

// Ambil semua kategori untuk ditabelkan
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Ambil kategori untuk diedit jika terpilih
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_q = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori=$edit_id");
    $edit_data = mysqli_fetch_assoc($edit_q);
}

$active = 'kategori';
$page_title = 'Kelola Kategori';
include '../includes/head.php';
include '../includes/sidebar.php';
?>

<style>
/* Custom Toast Notifications */
.custom-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    z-index: 9999;
    min-width: 300px;
    max-width: 450px;
    animation: slideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    border-left: 4px solid #2563eb;
}

.custom-toast--error {
    border-left-color: #dc2626;
    background: #fff5f5;
}

.custom-toast--error i {
    color: #dc2626;
    font-size: 1.2rem;
}

.custom-toast--success {
    border-left-color: #059669;
    background: #f0fdf4;
}

.custom-toast--success i {
    color: #059669;
    font-size: 1.2rem;
}

.custom-toast__content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: #0f172a;
    font-size: 0.9rem;
    font-weight: 500;
}

.custom-toast__close {
    background: none;
    border: none;
    font-size: 1.25rem;
    color: #64748b;
    cursor: pointer;
    line-height: 1;
    padding: 0;
}

.custom-toast__close:hover {
    color: #0f172a;
}

@keyframes slideIn {
    from {
        transform: translateX(120%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes fadeOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(120%);
        opacity: 0;
    }
}
</style>

<main class="app-content">

    <div class="app-page-header">
        <h1>Kelola Kategori Barang</h1>
        <p class="breadcrumb-text">Manajemen kategori klasifikasi barang inventori</p>
    </div>

    <?php if ($error) { ?>
        <div class="app-flash app-flash--error">
            <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <?php if ($success) { ?>
        <div class="app-flash app-flash--success">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success); ?>
        </div>
    <?php } ?>

    <div class="row g-4">
        <!-- Tabel List Kategori -->
        <div class="col-lg-8">
            <div class="app-card">
                <div class="app-card__header">
                    <h5 class="mb-0"><i class="bi bi-list-task me-2"></i>Daftar Kategori</h5>
                </div>
                <div class="app-card__body app-table-wrap">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th width="70">No</th>
                                <th>Nama Kategori</th>
                                <th width="180" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($kategori_query) > 0) {
                                while ($row = mysqli_fetch_assoc($kategori_query)) {
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_kategori']); ?></strong></td>
                                        <td class="text-center">
                                            <a href="index.php?edit=<?= $row['id_kategori']; ?>" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="index.php?hapus=<?= $row['id_kategori']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="3" class="text-center text-muted">Belum ada data kategori.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Tambah / Edit Kategori -->
        <div class="col-lg-4">
            <div class="app-card">
                <div class="app-card__header">
                    <h5 class="mb-0">
                        <i class="bi <?= $edit_data ? 'bi-pencil-square text-warning' : 'bi-plus-circle text-success'; ?> me-2"></i>
                        <?= $edit_data ? 'Edit Kategori' : 'Tambah Kategori'; ?>
                    </h5>
                </div>
                <div class="app-card__body">
                    <form method="POST" action="index.php">
                        <?php if ($edit_data) { ?>
                            <input type="hidden" name="id_kategori" value="<?= $edit_data['id_kategori']; ?>">
                        <?php } ?>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: RAM, Processor, Monitor" value="<?= $edit_data ? htmlspecialchars($edit_data['nama_kategori']) : ''; ?>" required autofocus>
                        </div>

                        <button type="submit" name="simpan_kategori" class="btn <?= $edit_data ? 'btn-warning' : 'btn-success'; ?> w-100">
                            <i class="bi bi-save me-1"></i> <?= $edit_data ? 'Update Kategori' : 'Simpan Kategori'; ?>
                        </button>
                        
                        <?php if ($edit_data) { ?>
                            <a href="index.php" class="btn btn-secondary w-100 mt-2">
                                <i class="bi bi-x-circle me-1"></i> Batal Edit
                            </a>
                        <?php } ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Popups -->
    <?php if ($error) { ?>
    <div class="custom-toast custom-toast--error" id="errorToast">
        <div class="custom-toast__content">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?= htmlspecialchars($error); ?></span>
        </div>
        <button class="custom-toast__close" onclick="closeToast('errorToast')">&times;</button>
    </div>
    <?php } ?>

    <?php if ($success) { ?>
    <div class="custom-toast custom-toast--success" id="successToast">
        <div class="custom-toast__content">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= htmlspecialchars($success); ?></span>
        </div>
        <button class="custom-toast__close" onclick="closeToast('successToast')">&times;</button>
    </div>
    <?php } ?>

</main>

<script>
function closeToast(id) {
    const toast = document.getElementById(id);
    if (toast) {
        toast.style.animation = 'fadeOut 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards';
        setTimeout(() => {
            toast.remove();
        }, 300);
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const errorToast = document.getElementById('errorToast');
    const successToast = document.getElementById('successToast');
    
    if (errorToast) {
        setTimeout(() => {
            closeToast('errorToast');
        }, 5000);
    }
    if (successToast) {
        setTimeout(() => {
            closeToast('successToast');
        }, 5000);
    }
});
</script>

<?php include '../includes/footer.php'; ?>

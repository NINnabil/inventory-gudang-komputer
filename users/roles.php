<?php
require_once '../config/auth.php';
require_admin();
require_once '../config/activity.php';
include '../config/koneksi.php';

$error = '';
$success = '';

// Handle Delete Role
if (isset($_GET['hapus'])) {
    $id_role = (int)$_GET['hapus'];
    
    $old_q = mysqli_query($conn, "SELECT * FROM roles WHERE id_role=$id_role");
    $old_res = mysqli_fetch_assoc($old_q);
    if ($old_res) {
        $nama_role = $old_res['nama_role'];
        $nama_role_esc = mysqli_real_escape_string($conn, $nama_role);

        // Jangan hapus role admin bawaan agar tidak lockout
        if ($nama_role === 'admin') {
            $error = 'Role default \'admin\' tidak dapat dihapus demi keamanan sistem.';
        } else {
            // Cek apakah ada user yang masih menggunakan role ini
            $cek_user = mysqli_query($conn, "SELECT id FROM users WHERE role='$nama_role_esc' LIMIT 1");
            if (mysqli_num_rows($cek_user) > 0) {
                $error = 'Tidak dapat menghapus role ini karena masih digunakan oleh beberapa user.';
            } else {
                mysqli_query($conn, "DELETE FROM roles WHERE id_role=$id_role");
                activity_log($conn, 'hapus', 'user', "Menghapus role: $nama_role");
                $success = 'Role berhasil dihapus.';
            }
        }
    }
}

// Handle Add / Edit Role
if (isset($_POST['simpan_role'])) {
    $id_role = isset($_POST['id_role']) ? (int)$_POST['id_role'] : 0;
    $nama_role = strtolower(trim($_POST['nama_role']));
    $is_admin = isset($_POST['is_admin']) ? (int)$_POST['is_admin'] : 0;

    if ($nama_role === '') {
        $error = 'Nama role wajib diisi.';
    } else {
        $nama_role_esc = mysqli_real_escape_string($conn, $nama_role);

        if ($id_role > 0) {
            // Edit Mode
            // Ambil info role lama
            $old_q = mysqli_query($conn, "SELECT * FROM roles WHERE id_role=$id_role");
            $old_res = mysqli_fetch_assoc($old_q);
            $old_name = $old_res['nama_role'] ?? '';

            if ($old_name === 'admin' && $nama_role !== 'admin') {
                $error = 'Role default \'admin\' tidak boleh diganti namanya demi kestabilan sistem.';
            } else {
                $cek = mysqli_query($conn, "SELECT id_role FROM roles WHERE nama_role='$nama_role_esc' AND id_role != $id_role");
                if (mysqli_num_rows($cek) > 0) {
                    $error = 'Nama role sudah terdaftar.';
                } else {
                    $update = mysqli_query($conn, "UPDATE roles SET nama_role='$nama_role_esc', is_admin=$is_admin WHERE id_role=$id_role");
                    if ($update) {
                        // Perbarui data role di tabel users
                        if ($old_name !== '') {
                            $old_name_esc = mysqli_real_escape_string($conn, $old_name);
                            mysqli_query($conn, "UPDATE users SET role='$nama_role_esc' WHERE role='$old_name_esc'");
                        }
                        activity_log($conn, 'edit', 'user', "Mengubah nama role: $old_name → $nama_role");
                        $success = 'Role berhasil diperbarui.';
                    } else {
                        $error = 'Gagal memperbarui role.';
                    }
                }
            }
        } else {
            // Add Mode
            $cek = mysqli_query($conn, "SELECT id_role FROM roles WHERE nama_role='$nama_role_esc'");
            if (mysqli_num_rows($cek) > 0) {
                $error = 'Role sudah terdaftar.';
            } else {
                $insert = mysqli_query($conn, "INSERT INTO roles (nama_role, is_admin) VALUES ('$nama_role_esc', $is_admin)");
                if ($insert) {
                    activity_log($conn, 'tambah', 'user', "Menambah role baru: $nama_role");
                    $success = 'Role baru berhasil ditambahkan.';
                } else {
                    $error = 'Gagal menambahkan role baru.';
                }
            }
        }
    }
}

// Ambil data untuk diedit jika terpilih
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_q = mysqli_query($conn, "SELECT * FROM roles WHERE id_role=$edit_id");
    $edit_data = mysqli_fetch_assoc($edit_q);
}

// Ambil list roles untuk tabel
$roles_query = mysqli_query($conn, "SELECT * FROM roles ORDER BY id_role ASC");

$active = 'users';
$page_title = 'Kelola Role';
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
        <h1>Kelola Role Pengguna</h1>
        <p class="breadcrumb-text">Atur tingkatan role dan hak akses masuk ke dalam sistem</p>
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

    <div class="app-toolbar">
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Kelola User
        </a>
    </div>

    <div class="row g-4">
        <!-- Tabel List Roles -->
        <div class="col-lg-8">
            <div class="app-card">
                <div class="app-card__header">
                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Daftar Role</h5>
                </div>
                <div class="app-card__body app-table-wrap">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th width="70">ID</th>
                                <th>Nama Role</th>
                                <th>Hak Akses</th>
                                <th width="180" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($roles_query)) { ?>
                                <tr>
                                    <td><?= $row['id_role']; ?></td>
                                    <td>
                                        <span style="font-weight: 700; text-transform: uppercase;">
                                            <?= htmlspecialchars($row['nama_role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['is_admin'] == 1) { ?>
                                            <span class="badge bg-primary">Full Administrator Access</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success">Staff / Petugas Access</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="roles.php?edit=<?= $row['id_role']; ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <?php if ($row['nama_role'] !== 'admin') { ?>
                                            <a href="roles.php?hapus=<?= $row['id_role']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus role ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        <?php } else { ?>
                                            <button class="btn btn-secondary btn-sm" disabled title="Role bawaan admin tidak dapat dihapus">
                                                <i class="bi bi-trash"></i> Lock
                                            </button>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Tambah / Edit Role -->
        <div class="col-lg-4">
            <div class="app-card">
                <div class="app-card__header">
                    <h5 class="mb-0">
                        <i class="bi <?= $edit_data ? 'bi-pencil-square text-warning' : 'bi-shield-plus text-success'; ?> me-2"></i>
                        <?= $edit_data ? 'Edit Role' : 'Tambah Role'; ?>
                    </h5>
                </div>
                <div class="app-card__body">
                    <form method="POST" action="roles.php">
                        <?php if ($edit_data) { ?>
                            <input type="hidden" name="id_role" value="<?= $edit_data['id_role']; ?>">
                        <?php } ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Role</label>
                            <input type="text" name="nama_role" class="form-control" placeholder="Contoh: manager, staf" value="<?= $edit_data ? htmlspecialchars($edit_data['nama_role']) : ''; ?>" required <?= ($edit_data && $edit_data['nama_role'] === 'admin') ? 'readonly' : ''; ?> autofocus>
                            <div class="form-text" style="font-size: 0.8rem;">
                                Nama role akan di-convert ke huruf kecil secara otomatis.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tipe Akses Dashboard</label>
                            <select name="is_admin" class="form-select" required>
                                <option value="0" <?= ($edit_data && $edit_data['is_admin'] == 0) ? 'selected' : ''; ?>>Petugas Gudang (Akses Terbatas)</option>
                                <option value="1" <?= ($edit_data && $edit_data['is_admin'] == 1) ? 'selected' : ''; ?>>Administrator (Akses Penuh)</option>
                            </select>
                        </div>

                        <button type="submit" name="simpan_role" class="btn <?= $edit_data ? 'btn-warning' : 'btn-success'; ?> w-100">
                            <i class="bi bi-save me-1"></i> <?= $edit_data ? 'Update Role' : 'Simpan Role'; ?>
                        </button>

                        <?php if ($edit_data) { ?>
                            <a href="roles.php" class="btn btn-secondary w-100 mt-2">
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

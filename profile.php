<?php
require_once 'config/auth.php';
require_login();
require_once 'config/activity.php';
include 'config/koneksi.php';

$current_username = auth_username();
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE username='" . mysqli_real_escape_string($conn, $current_username) . "'");
$user_data = mysqli_fetch_assoc($user_query);

if (!$user_data) {
    die("User tidak ditemukan.");
}

$error = '';
$success = '';

// Handle Ubah Profile
if (isset($_POST['update_profile'])) {
    $new_username = trim($_POST['new_username']);
    $confirm_password = $_POST['confirm_password'];

    if ($new_username === '') {
        $error = 'Username baru wajib diisi.';
    } elseif (md5($confirm_password) !== $user_data['password']) {
        $error = 'Password saat ini salah.';
    } else {
        $new_username_esc = mysqli_real_escape_string($conn, $new_username);
        
        // Check if username is already taken (if it is different from current)
        if ($new_username !== $current_username) {
            $check_query = mysqli_query($conn, "SELECT username FROM users WHERE username='$new_username_esc'");
            if (mysqli_num_rows($check_query) > 0) {
                $error = 'Username sudah digunakan oleh akun lain.';
            } else {
                // Update username
                $current_username_esc = mysqli_real_escape_string($conn, $current_username);
                $update = mysqli_query($conn, "UPDATE users SET username='$new_username_esc' WHERE username='$current_username_esc'");
                if ($update) {
                    // Update session
                    auth_set_user($new_username, $user_data['role']);
                    activity_log($conn, 'edit', 'profile', "Mengubah username dari '$current_username' menjadi '$new_username'");
                    $_SESSION['flash_success'] = 'Profile berhasil diperbarui.';
                    header('Location: profile.php');
                    exit;
                } else {
                    $error = 'Gagal memperbarui profile.';
                }
            }
        } else {
            $success = 'Tidak ada perubahan pada username.';
        }
    }
}

// Handle Ubah Password
if (isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];

    if ($current_password === '' || $new_password === '' || $confirm_new_password === '') {
        $error = 'Semua field password wajib diisi.';
    } elseif (md5($current_password) !== $user_data['password']) {
        $error = 'Password saat ini salah.';
    } elseif ($new_password !== $confirm_new_password) {
        $error = 'Konfirmasi password baru tidak cocok.';
    } else {
        $new_password_hash = md5($new_password);
        $current_username_esc = mysqli_real_escape_string($conn, $current_username);
        
        $update = mysqli_query($conn, "UPDATE users SET password='$new_password_hash' WHERE username='$current_username_esc'");
        if ($update) {
            activity_log($conn, 'edit', 'profile', "Mengubah password akun");
            $_SESSION['flash_success'] = 'Password berhasil diubah.';
            header('Location: profile.php');
            exit;
        } else {
            $error = 'Gagal mengubah password.';
        }
    }
}

// Retrieve flash message if redirected
$flash_success = flash_take('flash_success');
$flash_error = flash_take('flash_error');

if ($flash_success) {
    $success = $flash_success;
}
if ($flash_error) {
    $error = $flash_error;
}

$active = 'profile';
$page_title = 'Ubah Profile';
include 'includes/head.php';
include 'includes/sidebar.php';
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
        <h1>Ubah Profile & Password</h1>
        <p class="breadcrumb-text">Kelola pengaturan akun dan keamanan Anda</p>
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

    <!-- User Information Card -->
    <div class="app-card mb-4" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #fff;">
        <div class="app-card__body d-flex align-items-center gap-4 py-4">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #3b82f6, #6366f1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.25rem; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);">
                👤
            </div>
            <div>
                <h4 class="mb-1 fw-bold text-white"><?= htmlspecialchars($user_data['username']); ?></h4>
                <span class="badge <?= $user_data['role'] === 'admin' ? 'bg-primary' : 'bg-success'; ?>" style="font-size: 0.8rem; padding: 0.4em 0.8em;">
                    <?= $user_data['role'] === 'admin' ? 'Administrator' : 'Petugas Gudang'; ?>
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Form Ubah Profile -->
        <div class="col-lg-6">
            <div class="app-card h-100">
                <div class="app-card__header d-flex align-items-center gap-2">
                    <i class="bi bi-person-gear text-primary fs-5"></i>
                    <h5 class="mb-0">Ubah Username</h5>
                </div>
                <div class="app-card__body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username Saat Ini</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user_data['username']); ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username Baru</label>
                            <input type="text" name="new_username" class="form-control" placeholder="Masukkan username baru" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password Saat Ini</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Masukkan password untuk konfirmasi" required>
                            <div class="form-text text-muted" style="font-size: 0.8rem;">
                                Dibutuhkan password saat ini untuk melakukan perubahan username.
                            </div>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Form Ubah Password -->
        <div class="col-lg-6">
            <div class="app-card h-100">
                <div class="app-card__header d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock text-danger fs-5"></i>
                    <h5 class="mb-0">Ubah Password</h5>
                </div>
                <div class="app-card__body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" placeholder="Masukkan password lama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_new_password" class="form-control" placeholder="Masukkan kembali password baru" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-success w-100">
                            <i class="bi bi-key me-1"></i> Perbarui Password
                        </button>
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

<?php include 'includes/footer.php'; ?>

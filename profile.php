<?php
require_once 'includes/db.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user saat ini dari database
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();

// Menangani form update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $update_success = false;

    // Cek apakah email yang baru sudah dipakai orang lain (selain diri sendiri)
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt_check->bind_param("si", $email, $user_id);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows > 0) {
        $error = "Email sudah digunakan oleh akun lain.";
    } else {
        // Jika password diisi, berarti mau ganti password
        if (!empty($new_password)) {
            if ($new_password !== $confirm_password) {
                $error = "Kata sandi baru dan konfirmasi tidak cocok!";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt_update = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                $stmt_update->bind_param("sssi", $name, $email, $hashed_password, $user_id);
                $update_success = $stmt_update->execute();
            }
        } else {
            // Update nama dan email saja
            $stmt_update = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt_update->bind_param("ssi", $name, $email, $user_id);
            $update_success = $stmt_update->execute();
        }

        if ($update_success) {
            $success_msg = "Profil berhasil diperbarui!";
            // Perbarui data session dan form agar tampil nama yang baru
            $_SESSION['user_name'] = $name;
            $user_data['name'] = $name;
            $user_data['email'] = $email;
        } elseif (!isset($error)) {
            $error = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

include 'includes/header.php';
?>

<div style="max-width: 600px; margin: 50px auto; background: var(--card-bg); padding: 40px; border-radius: 12px; border: 1px solid var(--border-color);">
    <h2 style="text-align: center; margin-bottom: 30px;">Pengaturan Profil</h2>
    
    <?php if(isset($success_msg)) echo "<p style='color: #34d399; background: #064e3b; padding: 15px; border-radius: 6px; margin-bottom: 20px;'>$success_msg</p>"; ?>
    <?php if(isset($error)) echo "<p style='color: #fca5a5; background: #7f1d1d; padding: 15px; border-radius: 6px; margin-bottom: 20px;'>$error</p>"; ?>

    <form action="profile.php" method="POST">
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Nama Lengkap</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user_data['name']) ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Alamat Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        
        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 30px 0;">
        <h3 style="margin-bottom: 15px; font-size: 1.1rem; color: #cbd5e1;">Ubah Kata Sandi (Opsional)</h3>
        <p style="font-size: 0.9rem; color: #94a3b8; margin-bottom: 20px;">Kosongkan jika Anda tidak ingin mengubah kata sandi.</p>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Kata Sandi Baru</label>
            <input type="password" name="new_password" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <div class="form-group" style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px;">Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="confirm_password" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>

        <button type="submit" name="update_profile" class="btn" style="width: 100%;">Simpan Perubahan</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>

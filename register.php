<?php
require_once 'includes/db.php';

// Jika sudah login, arahkan ke beranda
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi sederhana
    if ($password !== $confirm_password) {
        $error = "Password dan Konfirmasi Password tidak cocok!";
    } else {
        // Cek apakah email sudah terdaftar
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        if ($stmt_check->get_result()->num_rows > 0) {
            $error = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
        } else {
            // Hash password untuk keamanan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer'; // Default role
            
            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                $_SESSION['success_msg'] = "Pendaftaran berhasil! Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Terjadi kesalahan sistem. Coba lagi.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div style="max-width: 500px; margin: 50px auto; background: var(--card-bg); padding: 40px; border-radius: 12px; border: 1px solid var(--border-color);">
    <h2 style="text-align: center; margin-bottom: 30px;">Daftar Akun Baru</h2>
    
    <?php if(isset($error)) echo "<p style='color: #fca5a5; background: #7f1d1d; padding: 10px; border-radius: 6px; margin-bottom: 20px;'>$error</p>"; ?>

    <form action="register.php" method="POST">
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Nama Lengkap</label>
            <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Alamat Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Kata Sandi</label>
            <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <div class="form-group" style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px;">Konfirmasi Kata Sandi</label>
            <input type="password" name="confirm_password" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <button type="submit" name="register" class="btn" style="width: 100%;">Daftar Sekarang</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px; color: #cbd5e1;">Sudah punya akun? <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: bold;">Login di sini</a></p>
</div>

<?php include 'includes/footer.php'; ?>

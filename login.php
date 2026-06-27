<?php
require_once 'includes/db.php';

// Jika sudah login, arahkan ke beranda
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Password benar, buat session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            // Redirect sesuai role
            if ($user['role'] == 'admin') {
                header("Location: admin/products.php");
            } else {
                // Jika keranjang ada isinya, arahkan ke checkout, jika tidak ke beranda
                if (!empty($_SESSION['cart'])) {
                    header("Location: checkout.php");
                } else {
                    header("Location: index.php");
                }
            }
            exit;
        } else {
            $error = "Kata sandi salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}

include 'includes/header.php';
?>

<div style="max-width: 500px; margin: 50px auto; background: var(--card-bg); padding: 40px; border-radius: 12px; border: 1px solid var(--border-color);">
    <h2 style="text-align: center; margin-bottom: 30px;">Login ke LgwnStore</h2>
    
    <?php 
    if(isset($_SESSION['success_msg'])) {
        echo "<p style='color: #34d399; background: #064e3b; padding: 10px; border-radius: 6px; margin-bottom: 20px;'>" . $_SESSION['success_msg'] . "</p>";
        unset($_SESSION['success_msg']); // Hapus pesan setelah ditampilkan
    }
    if(isset($error)) {
        echo "<p style='color: #fca5a5; background: #7f1d1d; padding: 10px; border-radius: 6px; margin-bottom: 20px;'>$error</p>";
    }
    ?>

    <form action="login.php" method="POST">
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Alamat Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <div class="form-group" style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px;">Kata Sandi</label>
            <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
        </div>
        <button type="submit" name="login" class="btn" style="width: 100%;">Masuk</button>
    </form>
    
    <div style="margin-top: 30px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 20px;">
        <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 15px;">Atau gunakan akses cepat (Demo):</p>
        <div style="display: flex; gap: 10px; justify-content: center;">
            <button type="button" onclick="fillLogin('admin@lgwnstore.com', 'admin123')" class="btn" style="background: transparent; border: 1px solid var(--primary-color); color: var(--primary-color); font-size: 0.9rem; padding: 8px 15px;">Sebagai Admin</button>
        </div>
    </div>
    
    <p style="text-align: center; margin-top: 25px; color: #cbd5e1;">Belum punya akun? <a href="register.php" style="color: var(--primary-color); text-decoration: none; font-weight: bold;">Daftar di sini</a></p>
</div>

<script>
function fillLogin(email, password) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = password;
}
</script>

<?php include 'includes/footer.php'; ?>

<?php
// Session sudah dimulai di db.php
require_once 'includes/db.php';

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Menangani aksi dari pengguna
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Tambah ke keranjang
    if ($action == 'add' && isset($_POST['product_id']) && isset($_POST['quantity'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        
        // Jika produk sudah ada di keranjang, tambahkan jumlahnya
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        header("Location: cart.php");
        exit;
    }
    
    // Update jumlah di keranjang
    if ($action == 'update' && isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $product_id => $qty) {
            if ($qty > 0) {
                $_SESSION['cart'][$product_id] = intval($qty);
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        header("Location: cart.php");
        exit;
    }
}

// Hapus item dari keranjang
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header("Location: cart.php");
    exit;
}

include 'includes/header.php';
?>

<div style="background: var(--card-bg); padding: 30px; border-radius: 12px; border: 1px solid var(--border-color); margin-top: 20px;">
    <h2>Keranjang Belanja</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p style="text-align: center; margin: 40px 0;">Keranjang belanja Anda masih kosong.</p>
        <div style="text-align: center;">
            <a href="index.php" class="btn">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="update">
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 15px; text-align: left;">Produk</th>
                        <th style="padding: 15px; text-align: center;">Harga</th>
                        <th style="padding: 15px; text-align: center;">Jumlah</th>
                        <th style="padding: 15px; text-align: right;">Subtotal</th>
                        <th style="padding: 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    // Mengambil data produk berdasarkan ID yang ada di session
                    $cart_ids = implode(',', array_keys($_SESSION['cart']));
                    $result = $conn->query("SELECT * FROM products WHERE id IN ($cart_ids)");
                    
                    while ($row = $result->fetch_assoc()) {
                        $product_id = $row['id'];
                        $quantity = $_SESSION['cart'][$product_id];
                        $subtotal = $row['price'] * $quantity;
                        $total += $subtotal;
                    ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                                <?php if($row['image']): ?>
                                    <img src="assets/images/<?= htmlspecialchars($row['image']) ?>" alt="" style="width: 60px; height: 60px; object-fit: contain; background: white; border-radius: 6px;">
                                <?php endif; ?>
                                <span style="font-weight: 500;"><?= htmlspecialchars($row['name']) ?></span>
                            </td>
                            <td style="padding: 15px; text-align: center; color: var(--primary-color);">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td style="padding: 15px; text-align: center;">
                                <input type="number" name="quantities[<?= $product_id ?>]" value="<?= $quantity ?>" min="1" style="width: 60px; padding: 5px; text-align: center; border: 1px solid var(--border-color); border-radius: 4px; background: var(--bg-color); color: var(--text-color);">
                            </td>
                            <td style="padding: 15px; text-align: right; font-weight: bold;">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td style="padding: 15px; text-align: center;">
                                <a href="cart.php?remove=<?= $product_id ?>" style="color: #ef4444; text-decoration: none; font-weight: bold;">&times; Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                <div>
                    <button type="submit" class="btn" style="background: transparent; border: 1px solid var(--primary-color); color: var(--primary-color);">Perbarui Keranjang</button>
                    <a href="index.php" class="btn" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-color); margin-left: 10px;">Lanjut Belanja</a>
                </div>
                <div style="text-align: right;">
                    <p style="font-size: 1.2rem; margin-bottom: 15px;">Total Pembayaran: <span style="font-size: 1.8rem; font-weight: bold; color: var(--primary-hover);">Rp <?= number_format($total, 0, ',', '.') ?></span></p>
                    <!-- Untuk sekarang checkout kita arahkan ke halaman simulasi atau fitur login -->
                    <a href="checkout.php" class="btn" style="padding: 12px 40px; font-size: 1.2rem;">Proses Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

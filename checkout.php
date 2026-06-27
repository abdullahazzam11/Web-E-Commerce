<?php
require_once 'includes/db.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah keranjang kosong
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = false;

// Proses Checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['process_checkout'])) {
    
    // Hitung total harga
    $total_price = 0;
    $cart_ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($cart_ids)");
    
    $items = []; // Menyimpan data sementara untuk dimasukkan ke order_items
    while ($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['id']];
        $total_price += ($row['price'] * $qty);
        $items[] = [
            'product_id' => $row['id'],
            'quantity' => $qty,
            'price' => $row['price']
        ];
    }
    
    // Memulai Transaksi SQL
    $conn->begin_transaction();
    
    try {
        // 1. Masukkan data ke tabel orders
        $stmt_order = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')");
        $stmt_order->bind_param("id", $user_id, $total_price);
        $stmt_order->execute();
        
        $order_id = $conn->insert_id; // Mendapatkan ID dari order yang baru dibuat
        
        // 2. Masukkan data ke tabel order_items
        $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($items as $item) {
            $stmt_items->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
            $stmt_items->execute();
        }
        
        // 3. Commit Transaksi
        $conn->commit();
        
        // 4. Bersihkan keranjang
        unset($_SESSION['cart']);
        $success = true;
        
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Terjadi kesalahan saat memproses pesanan: " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<div style="max-width: 800px; margin: 40px auto; background: var(--card-bg); padding: 40px; border-radius: 12px; border: 1px solid var(--border-color);">
    
    <?php if ($success): ?>
        <div style="text-align: center; padding: 40px 0;">
            <div style="font-size: 4rem; margin-bottom: 20px;">✅</div>
            <h2 style="color: #34d399; margin-bottom: 15px;">Pesanan Berhasil Dibuat!</h2>
            <p style="color: #cbd5e1; margin-bottom: 30px;">Terima kasih telah berbelanja di LgwnStore. Pesanan Anda akan segera diproses.</p>
            <a href="index.php" class="btn">Kembali ke Beranda</a>
        </div>
    <?php else: ?>
        
        <h2 style="margin-bottom: 30px; text-align: center;">Konfirmasi Checkout</h2>
        
        <?php if(isset($error)) echo "<p style='color: #fca5a5; background: #7f1d1d; padding: 10px; border-radius: 6px; margin-bottom: 20px;'>$error</p>"; ?>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th style="padding: 12px; text-align: left;">Produk</th>
                    <th style="padding: 12px; text-align: center;">Jumlah</th>
                    <th style="padding: 12px; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                $cart_ids = implode(',', array_keys($_SESSION['cart']));
                $result = $conn->query("SELECT * FROM products WHERE id IN ($cart_ids)");
                
                while ($row = $result->fetch_assoc()) {
                    $qty = $_SESSION['cart'][$row['id']];
                    $subtotal = $row['price'] * $qty;
                    $grand_total += $subtotal;
                ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px;"><?= htmlspecialchars($row['name']) ?></td>
                        <td style="padding: 12px; text-align: center;"><?= $qty ?></td>
                        <td style="padding: 12px; text-align: right;">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="padding: 20px 12px; text-align: right; font-weight: bold; font-size: 1.2rem;">Total Pembayaran:</td>
                    <td style="padding: 20px 12px; text-align: right; font-weight: bold; font-size: 1.5rem; color: var(--primary-color);">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <div style="background: rgba(30, 41, 59, 0.5); padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="margin-bottom: 10px; font-size: 1.1rem;">Informasi Pemesan</h3>
            <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['user_name']) ?></p>
            <p style="color: #94a3b8; font-size: 0.9rem;">(Fitur alamat pengiriman dapat ditambahkan kemudian)</p>
        </div>

        <form action="checkout.php" method="POST" style="text-align: right;">
            <a href="cart.php" class="btn" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-color); margin-right: 15px;">Kembali ke Keranjang</a>
            <button type="submit" name="process_checkout" class="btn" style="padding: 12px 40px; font-size: 1.2rem;">Konfirmasi & Bayar</button>
        </form>

    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

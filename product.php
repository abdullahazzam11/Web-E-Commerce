<?php
require_once 'includes/db.php';

// Memastikan ada ID produk di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = intval($_GET['id']);

// Mengambil detail produk berdasarkan ID
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

// Jika produk tidak ditemukan
if ($result->num_rows == 0) {
    echo "Produk tidak ditemukan.";
    exit;
}

$product = $result->fetch_assoc();

// Session sudah dimulai di db.php

include 'includes/header.php';
?>

<div class="product-detail" style="display: flex; gap: 40px; margin-top: 20px; background: var(--card-bg); padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
    <div class="product-image" style="flex: 1;">
        <?php if($product['image']): ?>
            <img src="assets/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; border-radius: 8px;">
        <?php else: ?>
            <img src="assets/images/placeholder.jpg" alt="No Image" style="width: 100%; border-radius: 8px;">
        <?php endif; ?>
    </div>
    <div class="product-info" style="flex: 1;">
        <span style="color: var(--primary-color); font-weight: 600; text-transform: uppercase; font-size: 0.9rem;"><?= htmlspecialchars($product['category_name']) ?></span>
        <h2 style="margin-top: 10px; margin-bottom: 10px; font-size: 2.5rem;"><?= htmlspecialchars($product['name']) ?></h2>
        <p class="price" style="font-size: 2rem; font-weight: bold; color: var(--primary-hover); margin-bottom: 20px;">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
        
        <div class="description" style="margin-bottom: 30px; line-height: 1.8;">
            <h3 style="font-size: 1.2rem; margin-bottom: 10px;">Deskripsi Produk</h3>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        </div>

        <form action="cart.php" method="POST" style="display: flex; gap: 15px; align-items: center;">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="hidden" name="action" value="add">
            
            <label for="quantity" style="font-weight: 600;">Jumlah:</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" style="width: 80px; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color);">
            
            <button type="submit" class="btn" style="padding: 12px 30px; font-size: 1.1rem; width: 100%;">Tambah ke Keranjang</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

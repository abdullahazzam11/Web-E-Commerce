<?php
require_once 'includes/db.php';

// Mengambil semua produk dari database
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->get_result();

include 'includes/header.php';
?>

<section class="products-section" style="min-height: 60vh;">
    <div class="container">
        <h2 class="section-title">Semua <span style="color: var(--primary-color);">Produk</span></h2>
        
        <div class="product-grid">
            <?php
            if ($products && $products->num_rows > 0) {
                while($row = $products->fetch_assoc()) {
                    echo '<div class="product-card">';
                    
                    // Tombol Wishlist
                    $is_wished = in_array($row['id'], $user_wishlist) ? 'active' : '';
                    echo '<button class="wishlist-btn ' . $is_wished . '" onclick="toggleWishlist(' . $row['id'] . ', this)" title="Tambahkan ke Wishlist">❤</button>';

                    if (!empty($row['image'])) {
                        echo '<img src="assets/images/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                    } else {
                        echo '<img src="assets/images/placeholder.jpg" alt="No Image">';
                    }
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p class="price">Rp ' . number_format($row['price'], 0, ',', '.') . '</p>';
                    echo '<a href="product.php?id=' . $row['id'] . '" class="btn">Lihat Detail</a>';
                    echo '</div>';
                }
            } else {
                echo '<p style="grid-column: 1 / -1; text-align: center; color: #94a3b8; font-size: 1.2rem; padding: 50px 0;">Belum ada produk yang tersedia.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

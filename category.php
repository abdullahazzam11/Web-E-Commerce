<?php
require_once 'includes/db.php';

// Memastikan ada ID kategori di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$category_id = intval($_GET['id']);

// Mengambil nama kategori yang sedang dilihat
$stmt_cat = $conn->prepare("SELECT name FROM categories WHERE id = ?");
$stmt_cat->bind_param("i", $category_id);
$stmt_cat->execute();
$result_cat = $stmt_cat->get_result();

if ($result_cat->num_rows == 0) {
    die("Kategori tidak ditemukan.");
}
$current_category = $result_cat->fetch_assoc();

// Mengambil produk dari kategori ini ATAU dari sub-kategorinya
// (Jika user mengklik Kategori Utama, tampilkan juga barang dari anak kategorinya)
$stmt_prod = $conn->prepare("
    SELECT * FROM products 
    WHERE category_id = ? 
    OR category_id IN (SELECT id FROM categories WHERE parent_id = ?)
    ORDER BY id DESC
");
$stmt_prod->bind_param("ii", $category_id, $category_id);
$stmt_prod->execute();
$products = $stmt_prod->get_result();

include 'includes/header.php';
?>

<section class="products-section" style="min-height: 60vh;">
    <div class="container">
        <h2 class="section-title">Kategori: <span style="color: var(--primary-color);"><?= htmlspecialchars($current_category['name']) ?></span></h2>
        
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
                echo '<p style="grid-column: 1 / -1; text-align: center; color: #94a3b8; font-size: 1.2rem; padding: 50px 0;">Belum ada produk untuk kategori ini.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
require_once 'includes/db.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil produk yang ada di wishlist user
$stmt = $conn->prepare("
    SELECT p.* 
    FROM products p
    JOIN wishlists w ON p.id = w.product_id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$products = $stmt->get_result();

include 'includes/header.php';
?>

<section class="products-section" style="min-height: 60vh;">
    <div class="container">
        <h2 class="section-title">Wishlist <span style="color: var(--primary-color);">Anda</span></h2>
        
        <div class="product-grid">
            <?php
            if ($products && $products->num_rows > 0) {
                while($row = $products->fetch_assoc()) {
                    echo '<div class="product-card" id="wishlist-item-' . $row['id'] . '">';
                    
                    // Tombol Wishlist (karena ini halaman wishlist, pasti 'active')
                    echo '<button class="wishlist-btn active" onclick="toggleWishlistPage(' . $row['id'] . ', this)" title="Hapus dari Wishlist">❤</button>';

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
                echo '<div style="grid-column: 1 / -1; text-align: center; padding: 50px 0;">';
                echo '<p style="color: #94a3b8; font-size: 1.2rem; margin-bottom: 20px;">Wishlist Anda masih kosong.</p>';
                echo '<a href="index.php" class="btn">Cari Produk</a>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Script khusus untuk halaman wishlist agar kartu menghilang saat tombol love ditekan (dihapus) -->
<script>
function toggleWishlistPage(productId, btnElement) {
    fetch('wishlist_action.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'removed') {
            // Hapus kartu produk dari tampilan dengan efek perlahan
            let card = document.getElementById('wishlist-item-' + productId);
            card.style.transition = "all 0.4s ease";
            card.style.opacity = "0";
            card.style.transform = "scale(0.8)";
            setTimeout(() => {
                card.remove();
                // Opsional: Muat ulang halaman jika kosong
                if(document.querySelectorAll('.product-card').length === 0) {
                    location.reload();
                }
            }, 400);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

<?php include 'includes/footer.php'; ?>

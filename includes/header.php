<?php
$user_wishlist = [];
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $w_res = $conn->query("SELECT product_id FROM wishlists WHERE user_id = $uid");
    if ($w_res) {
        while ($w_row = $w_res->fetch_assoc()) {
            $user_wishlist[] = $w_row['product_id'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LgwnStore</title>
    <!-- Menghubungkan ke file CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">LgwnStore</a></h1>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    
                    <!-- MEGA MENU KATEGORI -->
                    <li class="nav-item">
                        <a href="#" style="cursor: default;">Kategori ▼</a>
                        <div class="mega-menu">
                            <?php
                            // Mengambil semua kategori utama (parent_id IS NULL)
                            $parents = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL");
                            if ($parents && $parents->num_rows > 0) {
                                while($parent = $parents->fetch_assoc()) {
                                    echo '<div class="mega-column">';
                                    echo '<h4><a href="category.php?id=' . $parent['id'] . '" style="color: inherit; text-decoration: none;">' . htmlspecialchars($parent['name']) . '</a></h4>';
                                    echo '<ul>';
                                    
                                    // Mengambil sub-kategori berdasarkan parent_id
                                    $parent_id = $parent['id'];
                                    $children = $conn->query("SELECT * FROM categories WHERE parent_id = $parent_id");
                                    if ($children && $children->num_rows > 0) {
                                        while($child = $children->fetch_assoc()) {
                                            echo '<li><a href="category.php?id=' . $child['id'] . '">' . htmlspecialchars($child['name']) . '</a></li>';
                                        }
                                    } else {
                                        echo '<li><a href="#" style="color:#64748b; font-style:italic;">Belum ada sub-kategori</a></li>';
                                    }
                                    
                                    echo '</ul>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </li>
                    
                    <li><a href="cart.php">Keranjang</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="wishlist.php" style="color: #ef4444;">❤ Wishlist</a></li>
                        <?php if($_SESSION['user_role'] == 'admin'): ?>
                            <li><a href="admin/products.php">Panel Admin</a></li>
                        <?php endif; ?>
                        <li><a href="profile.php" style="color: var(--gold);">Halo, <?= htmlspecialchars($_SESSION['user_name']) ?></a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">

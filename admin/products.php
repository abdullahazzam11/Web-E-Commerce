<?php
require_once '../includes/db.php';

// CEK KEAMANAN: Pastikan yang mengakses adalah Admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Cek apakah ada kategori, jika tidak buat kategori default
$cat_check = $conn->query("SELECT id FROM categories LIMIT 1");
if ($cat_check->num_rows == 0) {
    $conn->query("INSERT INTO categories (name, slug) VALUES ('Elektronik Umum', 'elektronik-umum')");
}

// Menangani form tambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Upload gambar
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/";
        // Buat nama file unik
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        // Pindahkan file yang diupload ke folder assets/images
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $category_id, $name, $description, $price, $image_name);
    
    if ($stmt->execute()) {
        $success_msg = "Produk berhasil ditambahkan!";
    } else {
        $error_msg = "Gagal menambahkan produk: " . $conn->error;
    }
}

// Ambil semua kategori untuk form dropdown
$categories = $conn->query("SELECT * FROM categories");

// Ambil semua produk untuk ditampilkan di tabel
$products = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Produk LgwnStore</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Tambahan styling khusus untuk halaman admin */
        .admin-container { max-width: 1000px; margin: 40px auto; padding: 20px; background: var(--card-bg); border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px; background: var(--bg-color); color: var(--text-color); }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { padding: 12px; border: 1px solid var(--border-color); text-align: left; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-success { background: #064e3b; color: #34d399; }
        .alert-error { background: #7f1d1d; color: #fca5a5; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../index.php">LgwnStore Admin</a></h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Lihat Web</a></li>
                    <li><a href="products.php">Kelola Produk</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h2>Tambah Produk Baru</h2>
        
        <?php if(isset($success_msg)) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
        <?php if(isset($error_msg)) echo "<div class='alert alert-error'>$error_msg</div>"; ?>

        <form action="products.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" required>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <button type="submit" name="add_product" class="btn">Simpan Produk</button>
        </form>

        <h2 style="margin-top: 40px;">Daftar Produk</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($products->num_rows > 0): ?>
                    <?php while($row = $products->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <?php if($row['image']): ?>
                                    <img src="../assets/images/<?= $row['image'] ?>" width="50" height="50" style="object-fit:cover;">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td>
                                <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9rem;">Edit</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">Belum ada produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
require_once '../includes/db.php';

// CEK KEAMANAN: Pastikan yang mengakses adalah Admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Memastikan ada ID produk
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = intval($_GET['id']);

// Mengambil data produk saat ini
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Produk tidak ditemukan.");
}

$product = $result->fetch_assoc();

// Menangani form update produk
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Cek apakah admin mengunggah gambar baru
    $image_name = $product['image']; // Default: gunakan gambar lama
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Hapus gambar lama jika ada
            if (!empty($product['image']) && file_exists("../assets/images/" . $product['image'])) {
                unlink("../assets/images/" . $product['image']);
            }
        }
    }

    $update_stmt = $conn->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, image = ? WHERE id = ?");
    $update_stmt->bind_param("issdsi", $category_id, $name, $description, $price, $image_name, $product_id);
    
    if ($update_stmt->execute()) {
        $success_msg = "Produk berhasil diperbarui!";
        // Perbarui variabel $product agar form menampilkan data terbaru
        $product['name'] = $name;
        $product['category_id'] = $category_id;
        $product['price'] = $price;
        $product['description'] = $description;
        $product['image'] = $image_name;
    } else {
        $error_msg = "Gagal memperbarui produk: " . $conn->error;
    }
}

// Ambil semua kategori untuk form dropdown
$categories = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - LgwnStore Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container { max-width: 800px; margin: 40px auto; padding: 30px; background: var(--card-bg); border-radius: 8px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; background: var(--bg-color); color: var(--text-color); }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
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
                    <li><a href="products.php">&larr; Kembali ke Daftar Produk</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h2>Edit Produk</h2>
        
        <?php if(isset($success_msg)) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
        <?php if(isset($error_msg)) echo "<div class='alert alert-error'>$error_msg</div>"; ?>

        <form action="edit_product.php?id=<?= $product_id ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" required>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" value="<?= $product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="5"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar Produk</label>
                <?php if($product['image']): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="../assets/images/<?= $product['image'] ?>" alt="Gambar Saat Ini" width="100" style="border-radius: 4px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*">
                <small style="color: #94a3b8; display: block; margin-top: 5px;">*Biarkan kosong jika tidak ingin mengubah gambar.</small>
            </div>
            <button type="submit" name="update_product" class="btn" style="padding: 12px 25px; font-size: 1.1rem;">Perbarui Produk</button>
        </form>
    </div>
</body>
</html>

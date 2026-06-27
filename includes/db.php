<?php
// includes/db.php

// Memulai session secara global jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP tidak memiliki password
$dbname = 'db_ecommerce';

// Membuat koneksi ke MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// AUTO UPDATE DATABASE: Menambahkan parent_id ke categories jika belum ada
$check_col = $conn->query("SHOW COLUMNS FROM categories LIKE 'parent_id'");
if ($check_col->num_rows == 0) {
    $conn->query("ALTER TABLE categories ADD COLUMN parent_id INT NULL DEFAULT NULL");
    
    // Insert contoh Kategori Utama & Sub-kategori untuk Mega Menu
    $conn->query("INSERT IGNORE INTO categories (id, name, slug, parent_id) VALUES (1, 'Komputer & Laptop', 'komputer-laptop', NULL)");
    $conn->query("INSERT IGNORE INTO categories (name, slug, parent_id) VALUES ('Laptop Gaming', 'laptop-gaming', 1)");
    $conn->query("INSERT IGNORE INTO categories (name, slug, parent_id) VALUES ('PC Desktop', 'pc-desktop', 1)");
    $conn->query("INSERT IGNORE INTO categories (name, slug, parent_id) VALUES ('Aksesoris PC', 'aksesoris-pc', 1)");

    $conn->query("INSERT IGNORE INTO categories (id, name, slug, parent_id) VALUES (2, 'Smartphone', 'smartphone', NULL)");
    $conn->query("INSERT IGNORE INTO categories (name, slug, parent_id) VALUES ('Android', 'android', 2)");
    $conn->query("INSERT IGNORE INTO categories (name, slug, parent_id) VALUES ('iOS / iPhone', 'ios', 2)");
}

// AUTO UPDATE DATABASE: Buat akun Admin default jika belum ada admin sama sekali
$check_admin = $conn->query("SELECT id FROM users WHERE role = 'admin'");
if ($check_admin && $check_admin->num_rows == 0) {
    // Buat password ter-hash untuk 'admin123'
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name, email, password, role) VALUES ('Admin Utama', 'admin@lgwnstore.com', '$admin_pass', 'admin')");
}

// AUTO UPDATE DATABASE: Tabel wishlists
$conn->query("CREATE TABLE IF NOT EXISTS wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
)");
?>

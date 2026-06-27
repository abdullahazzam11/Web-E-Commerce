<?php
require_once 'includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Anda harus login untuk menyimpan ke wishlist.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);

    // Cek apakah sudah ada di wishlist
    $stmt_check = $conn->prepare("SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?");
    $stmt_check->bind_param("ii", $user_id, $product_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        // Jika sudah ada, hapus (Toggle OFF)
        $stmt_del = $conn->prepare("DELETE FROM wishlists WHERE user_id = ? AND product_id = ?");
        $stmt_del->bind_param("ii", $user_id, $product_id);
        $stmt_del->execute();
        echo json_encode(['status' => 'removed', 'message' => 'Dihapus dari Wishlist']);
    } else {
        // Jika belum ada, tambahkan (Toggle ON)
        $stmt_add = $conn->prepare("INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)");
        $stmt_add->bind_param("ii", $user_id, $product_id);
        $stmt_add->execute();
        echo json_encode(['status' => 'added', 'message' => 'Ditambahkan ke Wishlist']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Permintaan tidak valid.']);
}
?>

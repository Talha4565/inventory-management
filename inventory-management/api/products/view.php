<?php
// api/products/view.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $pro_id = $_GET['pro_id'] ?? null;

    if (!$pro_id || !is_numeric($pro_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit();
    }

    try {
        $stmt = $pdo->prepare("
            SELECT p.*, i.pro_qty as current_stock, i.in_stLoc, i.rorder_qt, i.rminorder_qt
            FROM product p
            LEFT JOIN inventory i ON p.pro_id = i.pro_id
            WHERE p.pro_id = ?
        ");
        $stmt->execute([$pro_id]);
        $product = $stmt->fetch();

        if ($product) {
            echo json_encode(['success' => true, 'data' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
        }
    } catch (PDOException $e) {
        error_log("Product View Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve product details.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
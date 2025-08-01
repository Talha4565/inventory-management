<?php
// api/products/index.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // List all products
    try {
        $stmt = $pdo->query("
            SELECT p.*, i.pro_qty as current_stock
            FROM product p
            LEFT JOIN inventory i ON p.pro_id = i.pro_id
            ORDER BY p.pro_name
        ");
        $products = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $products]);
    } catch (PDOException $e) {
        error_log("Product List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve products.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new product
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['pro_name'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO product (pro_name, pro_desc, pro_storage, pro_type, pro_model, pro_company)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            sanitizeInput($data['pro_name']),
            sanitizeInput($data['pro_desc'] ?? null),
            sanitizeInput($data['pro_storage'] ?? null),
            sanitizeInput($data['pro_type'] ?? null),
            sanitizeInput($data['pro_model'] ?? null),
            sanitizeInput($data['pro_company'] ?? null)
        ]);
        $pro_id = $pdo->lastInsertId();

        // Create initial inventory record
        $invStmt = $pdo->prepare("
            INSERT INTO inventory (pro_id, pro_qty, in_stLoc, rorder_qt, rminorder_qt)
            VALUES (?, 0, ?, 0, 0)
        ");
        $invStmt->execute([
            $pro_id,
            sanitizeInput($data['pro_storage'] ?? null) // Default storage location
        ]);

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Product created successfully.', 'pro_id' => $pro_id]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Product Create Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to create product.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
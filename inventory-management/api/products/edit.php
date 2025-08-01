<?php
// api/products/edit.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['pro_id', 'pro_name'];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || ($field !== 'pro_id' && empty($data[$field]))) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    if (!is_numeric($data['pro_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            UPDATE product
            SET pro_name = ?, pro_desc = ?, pro_storage = ?, pro_type = ?, pro_model = ?, pro_company = ?
            WHERE pro_id = ?
        ");
        $result = $stmt->execute([
            sanitizeInput($data['pro_name']),
            sanitizeInput($data['pro_desc'] ?? null),
            sanitizeInput($data['pro_storage'] ?? null),
            sanitizeInput($data['pro_type'] ?? null),
            sanitizeInput($data['pro_model'] ?? null),
            sanitizeInput($data['pro_company'] ?? null),
            $data['pro_id']
        ]);

        // Update inventory storage location if product storage changed
        if (isset($data['pro_storage'])) {
             $invStmt = $pdo->prepare("UPDATE inventory SET in_stLoc = ? WHERE pro_id = ?");
             $invStmt->execute([sanitizeInput($data['pro_storage']), $data['pro_id']]);
        }


        if ($result) {
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Product updated successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'No changes made or product not found.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Product Update Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to update product.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
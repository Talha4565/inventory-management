<?php
// api/products/delete.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['pro_id']) || !is_numeric($data['pro_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Check if product is used in orders or issues
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE pro_id = ?");
        $checkStmt->execute([$data['pro_id']]);
        $orderItemCount = $checkStmt->fetchColumn();

        $checkStmt2 = $pdo->prepare("SELECT COUNT(*) FROM inventory_issue_products WHERE pro_id = ?");
        $checkStmt2->execute([$data['pro_id']]);
        $issueItemCount = $checkStmt2->fetchColumn();

        if ($orderItemCount > 0 || $issueItemCount > 0) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Cannot delete product. It is associated with existing orders or issues.']);
            exit();
        }

        // Delete inventory record first (due to foreign key)
        $invStmt = $pdo->prepare("DELETE FROM inventory WHERE pro_id = ?");
        $invStmt->execute([$data['pro_id']]);

        // Delete product
        $stmt = $pdo->prepare("DELETE FROM product WHERE pro_id = ?");
        $result = $stmt->execute([$data['pro_id']]);

        if ($result) {
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Product deleted successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Product not found or could not be deleted.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Product Delete Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete product.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
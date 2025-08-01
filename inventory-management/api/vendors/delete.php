<?php
// api/vendors/delete.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['v_id']) || !is_numeric($data['v_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid vendor ID.']);
        exit();
    }

    try {
        // Check if vendor is used in any orders
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM order_main WHERE v_id = ?");
        $checkStmt->execute([$data['v_id']]);
        $orderCount = $checkStmt->fetchColumn();

        if ($orderCount > 0) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete vendor. It is associated with existing orders.']);
            exit();
        }

        $stmt = $pdo->prepare("DELETE FROM vendor WHERE v_id = ?");
        $result = $stmt->execute([$data['v_id']]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Vendor deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Vendor not found or could not be deleted.']);
        }
    } catch (PDOException $e) {
        error_log("Vendor Delete Error: " . $e->getMessage());
        // Check for foreign key constraint error
        if ($e->getCode() == 23000) { // Integrity constraint violation
             echo json_encode(['success' => false, 'message' => 'Cannot delete vendor. It is associated with existing data.']);
        } else {
             echo json_encode(['success' => false, 'message' => 'Failed to delete vendor.']);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
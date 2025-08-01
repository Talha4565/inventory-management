<?php
// api/orders/delete.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();
// Assuming only admins or purchasers can delete orders
// requireRole('admin'); // Uncomment if needed

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['o_id']) || !is_numeric($data['o_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Check if order has items that might have affected inventory
        // In a more complex system, you might need to reverse inventory changes.
        // For now, we assume deletion is only allowed for new/empty orders or by admins.
        // You can add more checks here if needed.

        // Delete order items first (due to foreign key constraint)
        $itemsStmt = $pdo->prepare("DELETE FROM order_items WHERE o_id = ?");
        $itemsStmt->execute([$data['o_id']]);

        // Delete order header
        $stmt = $pdo->prepare("DELETE FROM order_main WHERE o_id = ?");
        $result = $stmt->execute([$data['o_id']]);

        if ($result) {
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Order deleted successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Order not found or could not be deleted.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order Delete Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete order.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
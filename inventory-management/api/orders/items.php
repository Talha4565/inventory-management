<?php
// api/orders/items.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming only admins or purchasers can manage order items
// requireRole('admin'); // Uncomment if needed or check for purchaser role

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get items for a specific order
    $o_id = $_GET['o_id'] ?? null;

    if (!$o_id || !is_numeric($o_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID.']);
        exit();
    }

    try {
        $stmt = $pdo->prepare("
            SELECT oi.*, p.pro_name
            FROM order_items oi
            JOIN product p ON oi.pro_id = p.pro_id
            WHERE oi.o_id = ?
            ORDER BY oi.oi_id
        ");
        $stmt->execute([$o_id]);
        $items = $stmt->fetchAll();

        echo json_encode(['success' => true, 'data' => $items]);
    } catch (PDOException $e) {
        error_log("Order Items List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve order items.']);
    }

} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add or update an item in an order
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['o_id', 'pro_id', 'pro_qty'];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || ($field !== 'pro_qty' && empty($data[$field]))) {
             echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
             exit();
        }
    }

    if (!is_numeric($data['o_id']) || !is_numeric($data['pro_id']) || !is_numeric($data['pro_qty']) || $data['pro_qty'] <= 0) {
         echo json_encode(['success' => false, 'message' => 'Invalid order ID, product ID, or quantity.']);
         exit();
    }

    try {
        $pdo->beginTransaction();

        // Check if item already exists for this order and product
        $checkStmt = $pdo->prepare("SELECT oi_id FROM order_items WHERE o_id = ? AND pro_id = ?");
        $checkStmt->execute([$data['o_id'], $data['pro_id']]);
        $existingItem = $checkStmt->fetch();

        if ($existingItem) {
            // Update existing item
            $stmt = $pdo->prepare("
                UPDATE order_items
                SET pro_qty = ?, update_date = CURDATE(), update_time = CURTIME(), edit_userid = ?
                WHERE oi_id = ?
            ");
            $result = $stmt->execute([
                $data['pro_qty'],
                getUserId(), // From session
                $existingItem['oi_id']
            ]);
            $action = 'updated';
        } else {
            // Insert new item
            $stmt = $pdo->prepare("
                INSERT INTO order_items (o_id, pro_id, pro_qty, add_date, add_time, add_userid)
                VALUES (?, ?, ?, CURDATE(), CURTIME(), ?)
            ");
            $stmt->execute([
                $data['o_id'],
                $data['pro_id'],
                $data['pro_qty'],
                getUserId() // From session
            ]);
            $action = 'added';
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => "Item {$action} successfully."]);

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order Item Add/Edit Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to add/update order item.']);
    }

} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Delete an item from an order
     $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['oi_id']) || !is_numeric($data['oi_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid item ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("DELETE FROM order_items WHERE oi_id = ?");
        $result = $stmt->execute([$data['oi_id']]);

        if ($result) {
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Item deleted successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Item not found or could not be deleted.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order Item Delete Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete order item.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
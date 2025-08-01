<?php
// api/orders/view.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $o_id = $_GET['o_id'] ?? null;

    if (!$o_id || !is_numeric($o_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID.']);
        exit();
    }

    try {
        // Get order header details
        $stmt = $pdo->prepare("
            SELECT om.*, v.v_name as vendor_name, p.pur_name as purchaser_name
            FROM order_main om
            JOIN vendor v ON om.v_id = v.v_id
            JOIN purchaser p ON om.pur_id = p.pur_id
            WHERE om.o_id = ?
        ");
        $stmt->execute([$o_id]);
        $order = $stmt->fetch();

        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Order not found.']);
            exit();
        }

        // Get order items with product names
        $itemsStmt = $pdo->prepare("
            SELECT oi.*, p.pro_name
            FROM order_items oi
            JOIN product p ON oi.pro_id = p.pro_id
            WHERE oi.o_id = ?
            ORDER BY oi.oi_id
        ");
        $itemsStmt->execute([$o_id]);
        $items = $itemsStmt->fetchAll();

        $order['items'] = $items;

        echo json_encode(['success' => true, 'data' => $order]);
    } catch (PDOException $e) {
        error_log("Order View Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve order details.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
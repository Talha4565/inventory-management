<?php
// api/orders/index.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming only admins or purchasers can manage orders
// requireRole('admin'); // Uncomment if needed or check for purchaser role

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // List all orders with vendor and purchaser names
    try {
        $stmt = $pdo->query("
            SELECT om.o_id, om.o_date, om.d_challan,
                   v.v_name as vendor_name,
                   p.pur_name as purchaser_name
            FROM order_main om
            JOIN vendor v ON om.v_id = v.v_id
            JOIN purchaser p ON om.pur_id = p.pur_id
            ORDER BY om.o_date DESC, om.o_id DESC
        ");
        $orders = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $orders]);
    } catch (PDOException $e) {
        error_log("Order List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve orders.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new order header
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['pur_id', 'v_id', 'o_date'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    // Validate date format
    $date = DateTime::createFromFormat('Y-m-d', $data['o_date']);
    if (!$date || $date->format('Y-m-d') !== $data['o_date']) {
         echo json_encode(['success' => false, 'message' => 'Invalid date format. Use YYYY-MM-DD.']);
         exit();
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO order_main (pur_id, v_id, o_date, d_challan, add_date, add_time, add_userid)
            VALUES (?, ?, ?, ?, CURDATE(), CURTIME(), ?)
        ");
        $stmt->execute([
            $data['pur_id'],
            $data['v_id'],
            $data['o_date'],
            sanitizeInput($data['d_challan'] ?? null),
            getUserId() // From session
        ]);
        $o_id = $pdo->lastInsertId();

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Order created successfully.', 'o_id' => $o_id]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order Create Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to create order.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
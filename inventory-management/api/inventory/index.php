<?php
// api/inventory/index.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? 'list';

    try {
        if ($action == 'low-stock') {
            // Get products with low stock
            $stmt = $pdo->query("
                SELECT p.pro_name, p.pro_id, i.pro_qty, i.rorder_qt, i.in_stLoc
                FROM product p
                JOIN inventory i ON p.pro_id = i.pro_id
                WHERE i.pro_qty <= i.rorder_qt AND i.rorder_qt > 0
                ORDER BY i.pro_qty ASC
            ");
            $lowStock = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $lowStock]);
        } else if ($action == 'below-min') {
             // Get products below minimum order qty
            $stmt = $pdo->query("
                SELECT p.pro_name, p.pro_id, i.pro_qty, i.rminorder_qt, i.in_stLoc
                FROM product p
                JOIN inventory i ON p.pro_id = i.pro_id
                WHERE i.pro_qty < i.rminorder_qt AND i.rminorder_qt > 0
                ORDER BY i.pro_qty ASC
            ");
            $belowMin = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $belowMin]);
        } else {
            // List all inventory with product details
            $stmt = $pdo->query("
                SELECT p.pro_name, p.pro_id, p.pro_model, p.pro_company,
                       i.pro_qty, i.in_stLoc, i.rorder_qt, i.rminorder_qt
                FROM product p
                LEFT JOIN inventory i ON p.pro_id = i.pro_id
                ORDER BY p.pro_name
            ");
            $inventory = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $inventory]);
        }
    } catch (PDOException $e) {
        error_log("Inventory List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve inventory data.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
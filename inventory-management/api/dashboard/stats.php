<?php
// api/dashboard/stats.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        $stats = [];

        // Total Products
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM product");
        $stats['total_products'] = $stmt->fetchColumn();

        // Low Stock Items
        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM inventory i
            WHERE i.pro_qty <= i.rorder_qt AND i.rorder_qt > 0
        ");
        $stats['low_stock_count'] = $stmt->fetchColumn();

        // Total Orders
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM order_main");
        $stats['total_orders'] = $stmt->fetchColumn();

        // Pending Issues (assuming all issues are "pending" in this simple model)
        // A more complex system might have statuses like 'pending', 'approved', 'fulfilled'
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM inventory_issue");
        $stats['pending_issues'] = $stmt->fetchColumn();

        echo json_encode(['success' => true, 'stats' => $stats]);
    } catch (PDOException $e) {
        error_log("Dashboard Stats Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve dashboard stats.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
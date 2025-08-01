<?php
// api/orders/lookup_data.php
// This endpoint provides lookup data needed for the order creation/editing forms
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();
// Assuming only admins or purchasers can access this
// requireRole('admin'); // Uncomment if needed or check for purchaser role

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Get all vendors
        $vendorStmt = $pdo->query("SELECT v_id, v_name FROM vendor ORDER BY v_name");
        $vendors = $vendorStmt->fetchAll();

        // Get all purchasers (linked to users)
        $purchaserStmt = $pdo->query("
            SELECT pur.pur_id, pur.pur_name, u.u_name
            FROM purchaser pur
            JOIN users u ON pur.u_id = u.u_id
            ORDER BY pur.pur_name, u.u_name
        ");
        $purchasers = $purchaserStmt->fetchAll();

        // Get all products
        $productStmt = $pdo->query("SELECT pro_id, pro_name, pro_model FROM product ORDER BY pro_name");
        $products = $productStmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'vendors' => $vendors,
                'purchasers' => $purchasers,
                'products' => $products
            ]
        ]);

    } catch (PDOException $e) {
        error_log("Order Lookup Data Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve lookup data.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
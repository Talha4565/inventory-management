<?php
// api/inventory/update.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming only admins or purchasers can update inventory directly
// requireRole('admin'); // Uncomment if needed

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['pro_id', 'new_qty', 'in_stLoc'];
    foreach ($required_fields as $field) {
        if (!isset($data[$field])) { // Allow 0 for qty
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    if (!is_numeric($data['pro_id']) || !is_numeric($data['new_qty'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID or quantity.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Check if inventory record exists
        $checkStmt = $pdo->prepare("SELECT in_id FROM inventory WHERE pro_id = ?");
        $checkStmt->execute([$data['pro_id']]);
        $inventoryRecord = $checkStmt->fetch();

        if ($inventoryRecord) {
            // Update existing inventory record
            $stmt = $pdo->prepare("
                UPDATE inventory
                SET pro_qty = ?, in_stLoc = ?, update_date = CURDATE(), update_time = CURTIME(), edit_userid = ?
                WHERE pro_id = ?
            ");
            $result = $stmt->execute([
                $data['new_qty'],
                sanitizeInput($data['in_stLoc']),
                getUserId(), // From session
                $data['pro_id']
            ]);
        } else {
            // Create new inventory record
            $stmt = $pdo->prepare("
                INSERT INTO inventory (pro_id, pro_qty, in_stLoc, add_date, add_time, add_userid)
                VALUES (?, ?, ?, CURDATE(), CURTIME(), ?)
            ");
            $result = $stmt->execute([
                $data['pro_id'],
                $data['new_qty'],
                sanitizeInput($data['in_stLoc']),
                getUserId() // From session
            ]);
        }

        if ($result) {
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Inventory updated successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Failed to update inventory.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Inventory Update Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error occurred while updating inventory.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
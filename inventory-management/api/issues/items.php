<?php
// api/issues/items.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming only admins or issuers can manage issue items
// requireRole('admin'); // Uncomment if needed or check for issuer role

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get items for a specific issue
    $ii_id = $_GET['ii_id'] ?? null;

    if (!$ii_id || !is_numeric($ii_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid issue ID.']);
        exit();
    }

    try {
        $stmt = $pdo->prepare("
            SELECT iip.*, p.pro_name, i.pro_qty as available_stock
            FROM inventory_issue_products iip
            JOIN product p ON iip.pro_id = p.pro_id
            LEFT JOIN inventory i ON p.pro_id = i.pro_id
            WHERE iip.ii_id = ?
            ORDER BY iip.iip_id
        ");
        $stmt->execute([$ii_id]);
        $items = $stmt->fetchAll();

        echo json_encode(['success' => true, 'data' => $items]);
    } catch (PDOException $e) {
        error_log("Issue Items List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve issue items.']);
    }

} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add or update an item in an issue
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['ii_id', 'pro_id', 'pro_qty'];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || ($field !== 'pro_qty' && empty($data[$field]))) {
             echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
             exit();
        }
    }

    if (!is_numeric($data['ii_id']) || !is_numeric($data['pro_id']) || !is_numeric($data['pro_qty']) || $data['pro_qty'] <= 0) {
         echo json_encode(['success' => false, 'message' => 'Invalid issue ID, product ID, or quantity.']);
         exit();
    }

    try {
        $pdo->beginTransaction();

        // Check current stock
        $stockStmt = $pdo->prepare("SELECT pro_qty FROM inventory WHERE pro_id = ?");
        $stockStmt->execute([$data['pro_id']]);
        $stock = $stockStmt->fetch();
        $availableStock = $stock ? (int)$stock['pro_qty'] : 0;

        // Check if item already exists for this issue and product (for update logic)
        // In a simple "add item" scenario, we usually don't update existing items in the same form.
        // We'll assume this is for adding new items. If updating is needed, a separate endpoint or logic is better.
        // For now, let's just check stock for the new item being added.

        // Check if item already exists for this issue and product
        $checkStmt = $pdo->prepare("SELECT iip_id, pro_qty FROM inventory_issue_products WHERE ii_id = ? AND pro_id = ?");
        $checkStmt->execute([$data['ii_id'], $data['pro_id']]);
        $existingItem = $checkStmt->fetch();

        if ($existingItem) {
             // If item exists, we could update qty or prevent adding. Let's prevent for simplicity.
             // A better UI might have an "edit item" button.
             $pdo->rollBack();
             echo json_encode(['success' => false, 'message' => 'This product is already added to the issue. Please remove it first or manage it separately.']);
             exit();
        }


        // Check if sufficient stock is available
        // Note: This is a simplified check. In a real system, you might lock the inventory row.
        if ($data['pro_qty'] > $availableStock) {
             $pdo->rollBack();
             echo json_encode(['success' => false, 'message' => "Insufficient stock. Available: {$availableStock}, Requested: {$data['pro_qty']}"]);
             exit();
        }

        // Insert new item
        $stmt = $pdo->prepare("
            INSERT INTO inventory_issue_products (ii_id, pro_id, pro_qty, add_date, add_time, add_userId)
            VALUES (?, ?, ?, CURDATE(), CURTIME(), ?)
        ");
        $stmt->execute([
            $data['ii_id'],
            $data['pro_id'],
            $data['pro_qty'],
            getUserId() // From session
        ]);

        // *** CRITICAL: Update Inventory Stock ***
        // In a more robust system, you would wrap this in a more complex transaction
        // or use stored procedures to ensure consistency.
        $updateInvStmt = $pdo->prepare("
            UPDATE inventory
            SET pro_qty = pro_qty - ?, update_date = CURDATE(), update_time = CURTIME(), edit_userid = ?
            WHERE pro_id = ?
        ");
        $updateInvResult = $updateInvStmt->execute([
            $data['pro_qty'],
            getUserId(), // From session
            $data['pro_id']
        ]);

        if (!$updateInvResult) {
             $pdo->rollBack();
             error_log("Failed to update inventory stock for product ID: " . $data['pro_id']);
             echo json_encode(['success' => false, 'message' => 'Failed to update inventory stock.']);
             exit();
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => "Item added successfully. Inventory updated."]);

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Issue Item Add Error: " . $e->getMessage());
        // Check for specific errors like stock constraint
        if (strpos($e->getMessage(), 'insufficient stock') !== false) {
             echo json_encode(['success' => false, 'message' => 'Insufficient stock available.']);
        } else {
             echo json_encode(['success' => false, 'message' => 'Failed to add issue item.']);
        }
    }

} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Delete an item from an issue
    // IMPORTANT: This should also revert the inventory change if the issue hasn't been "finalized"
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['iip_id']) || !is_numeric($data['iip_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid item ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Get item details before deleting
        $getItemStmt = $pdo->prepare("
            SELECT iip.pro_id, iip.pro_qty, ii.issue_date
            FROM inventory_issue_products iip
            JOIN inventory_issue ii ON iip.ii_id = ii.ii_id
            WHERE iip.iip_id = ?
        ");
        $getItemStmt->execute([$data['iip_id']]);
        $item = $getItemStmt->fetch();

        if (!$item) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Item not found.']);
            exit();
        }

        // Delete the item
        $stmt = $pdo->prepare("DELETE FROM inventory_issue_products WHERE iip_id = ?");
        $result = $stmt->execute([$data['iip_id']]);

        if ($result) {
            // *** CRITICAL: Revert Inventory Stock ***
            $revertInvStmt = $pdo->prepare("
                UPDATE inventory
                SET pro_qty = pro_qty + ?, update_date = CURDATE(), update_time = CURTIME(), edit_userid = ?
                WHERE pro_id = ?
            ");
            $revertInvResult = $revertInvStmt->execute([
                $item['pro_qty'],
                getUserId(), // From session
                $item['pro_id']
            ]);

            if (!$revertInvResult) {
                 $pdo->rollBack();
                 error_log("Failed to revert inventory stock for product ID: " . $item['pro_id']);
                 echo json_encode(['success' => false, 'message' => 'Failed to revert inventory stock.']);
                 exit();
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Item deleted successfully. Inventory reverted.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Item could not be deleted.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Issue Item Delete Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete issue item.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
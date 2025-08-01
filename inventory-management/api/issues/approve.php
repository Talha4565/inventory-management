<?php
// api/issues/approve.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming only admins or specific issuers can approve
requireRole('admin'); // Adjust role as needed

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['ii_id', 'status']; // status: 'approved' or 'rejected'
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    if (!in_array($data['status'], ['approved', 'rejected'])) {
         echo json_encode(['success' => false, 'message' => "Invalid status. Must be 'approved' or 'rejected'."]);
         exit();
    }

    try {
        $pdo->beginTransaction();

        // Get current issue status
        $checkStmt = $pdo->prepare("SELECT status FROM inventory_issue WHERE ii_id = ?");
        $checkStmt->execute([$data['ii_id']]);
        $issue = $checkStmt->fetch();

        if (!$issue) {
             $pdo->rollBack();
             echo json_encode(['success' => false, 'message' => 'Issue not found.']);
             exit();
        }

        if ($issue['status'] !== 'pending') {
             $pdo->rollBack();
             echo json_encode(['success' => false, 'message' => 'Issue is not in a pending state and cannot be approved/rejected.']);
             exit();
        }

        // Update issue status
        $stmt = $pdo->prepare("
            UPDATE inventory_issue
            SET status = ?, approved_by = ?, approved_at = NOW(), approval_comments = ?
            WHERE ii_id = ?
        ");
        $stmt->execute([
            $data['status'],
            getUserId(),
            sanitizeInput($data['comments'] ?? null),
            $data['ii_id']
        ]);

        // If approved, deduct inventory
        if ($data['status'] === 'approved') {
             // Get items for the issue
            $itemsStmt = $pdo->prepare("
                SELECT iip.pro_id, iip.pro_qty
                FROM inventory_issue_products iip
                WHERE iip.ii_id = ?
            ");
            $itemsStmt->execute([$data['ii_id']]);
            $items = $itemsStmt->fetchAll();

            foreach ($items as $item) {
                // Update inventory stock
                $updateInvStmt = $pdo->prepare("
                    UPDATE inventory
                    SET pro_qty = pro_qty - ?, update_date = CURDATE(), update_time = CURTIME(), edit_userid = ?
                    WHERE pro_id = ?
                ");
                $updateInvResult = $updateInvStmt->execute([
                    $item['pro_qty'],
                    getUserId(),
                    $item['pro_id']
                ]);

                if (!$updateInvResult) {
                     $pdo->rollBack();
                     error_log("Failed to update inventory stock for product ID: " . $item['pro_id'] . " during approval.");
                     echo json_encode(['success' => false, 'message' => 'Failed to update inventory stock for one or more items.']);
                     exit();
                }
            }
        }
        // If rejected, no inventory change is needed.

        $pdo->commit();
        $message = ($data['status'] === 'approved') ? 'Issue approved and inventory updated.' : 'Issue rejected.';
        echo json_encode(['success' => true, 'message' => $message]);

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Issue Approval Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to process issue approval.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
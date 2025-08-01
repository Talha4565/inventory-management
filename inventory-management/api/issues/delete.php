<?php
// api/issues/delete.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();
// Assuming only admins or issuers can delete issues
// requireRole('admin'); // Uncomment if needed

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['ii_id']) || !is_numeric($data['ii_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid issue ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Check if issue has items.
        // In a more complex system, you might need to reverse inventory changes or check status.
        // For now, we assume deletion is only allowed for new/empty issues or by admins.
        // You can add more checks here if needed.

        // Delete issue items first (due to foreign key constraint)
        $itemsStmt = $pdo->prepare("DELETE FROM inventory_issue_products WHERE ii_id = ?");
        $itemsStmt->execute([$data['ii_id']]);

        // Delete issue header
        $stmt = $pdo->prepare("DELETE FROM inventory_issue WHERE ii_id = ?");
        $result = $stmt->execute([$data['ii_id']]);

        if ($result) {
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Issue record deleted successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Issue record not found or could not be deleted.']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Issue Delete Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete issue record.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
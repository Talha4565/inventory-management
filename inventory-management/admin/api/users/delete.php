<?php
// admin/api/users/delete.php
require_once '../../../config/database.php';
require_once '../../../config/session.php';
requireLogin();
requireRole('admin');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['u_id']) || !is_numeric($data['u_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID.']);
        exit();
    }

    // Prevent deleting the currently logged-in admin user
    if ($data['u_id'] == getUserId()) {
         echo json_encode(['success' => false, 'message' => 'You cannot delete your own account.']);
         exit();
    }

    try {
        // The database CASCADE DELETE will handle removing related records in user_roles, purchaser, employee
        $stmt = $pdo->prepare("DELETE FROM users WHERE u_id = ?");
        $result = $stmt->execute([$data['u_id']]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found or could not be deleted.']);
        }
    } catch (PDOException $e) {
        error_log("User Delete Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete user.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
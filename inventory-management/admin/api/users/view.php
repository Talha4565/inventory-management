<?php
// admin/api/users/view.php
require_once '../../../config/database.php';
require_once '../../../config/session.php';
require_once '../../../includes/functions.php';
requireLogin();
requireRole('admin');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $u_id = $_GET['u_id'] ?? null;

    if (!$u_id || !is_numeric($u_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID.']);
        exit();
    }

    try {
        // Get user details
        $stmt = $pdo->prepare("
            SELECT u.u_id, u.u_name, u.add_date
            FROM users u
            WHERE u.u_id = ?
        ");
        $stmt->execute([$u_id]);
        $user = $stmt->fetch();

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found.']);
            exit();
        }

        // Get user roles
        $roleStmt = $pdo->prepare("SELECT u_role FROM user_roles WHERE u_id = ?");
        $roleStmt->execute([$u_id]);
        $roles = $roleStmt->fetchAll(PDO::FETCH_COLUMN);

        $user['roles'] = $roles;

        echo json_encode(['success' => true, 'data' => $user]);
    } catch (PDOException $e) {
        error_log("User View Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve user details.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
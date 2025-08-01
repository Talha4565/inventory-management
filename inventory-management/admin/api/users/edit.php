<?php
// admin/api/users/edit.php
require_once '../../../config/database.php';
require_once '../../../config/session.php';
require_once '../../../includes/functions.php';
requireLogin();
requireRole('admin');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['u_id', 'u_name'];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || (empty($data[$field]) && $field !== 'u_id')) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    if (!is_numeric($data['u_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Update user name (password is optional)
        if (!empty($data['u_password'])) {
            // Update username and password
            $stmt = $pdo->prepare("
                UPDATE users
                SET u_name = ?, u_password = ?
                WHERE u_id = ?
            ");
            $stmt->execute([
                sanitizeInput($data['u_name']),
                password_hash($data['u_password'], PASSWORD_DEFAULT),
                $data['u_id']
            ]);
        } else {
            // Update only username
             $stmt = $pdo->prepare("
                UPDATE users
                SET u_name = ?
                WHERE u_id = ?
            ");
            $stmt->execute([
                sanitizeInput($data['u_name']),
                $data['u_id']
            ]);
        }

        // Update roles: Delete existing roles and insert new ones
        $delRoleStmt = $pdo->prepare("DELETE FROM user_roles WHERE u_id = ?");
        $delRoleStmt->execute([$data['u_id']]);

        if (!empty($data['roles']) && is_array($data['roles'])) {
            $insRoleStmt = $pdo->prepare("INSERT INTO user_roles (u_id, u_role) VALUES (?, ?)");
            foreach ($data['roles'] as $role) {
                if (in_array($role, ['admin', 'purchaser', 'issuer'])) { // Validate roles
                     $insRoleStmt->execute([$data['u_id'], sanitizeInput($role)]);
                }
            }
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'User updated successfully.']);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("User Update Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to update user.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
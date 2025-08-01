<?php
// admin/api/users/index.php
require_once '../../../config/database.php';
require_once '../../../config/session.php';
require_once '../../../includes/functions.php';
requireLogin();
requireRole('admin'); // Only admins can access user management

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // List all users with their roles
    try {
        $stmt = $pdo->query("
            SELECT u.u_id, u.u_name, u.add_date,
                   GROUP_CONCAT(ur.u_role) as roles
            FROM users u
            LEFT JOIN user_roles ur ON u.u_id = ur.u_id
            GROUP BY u.u_id, u.u_name, u.add_date
            ORDER BY u.u_name
        ");
        $users = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $users]);
    } catch (PDOException $e) {
        error_log("User List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve users.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new user
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['u_name', 'u_password'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    // Check if username already exists
    try {
        $checkStmt = $pdo->prepare("SELECT u_id FROM users WHERE u_name = ?");
        $checkStmt->execute([sanitizeInput($data['u_name'])]);
        if ($checkStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Username already exists.']);
            exit();
        }

        $pdo->beginTransaction();

        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (u_name, u_password, add_date, add_time)
            VALUES (?, ?, CURDATE(), CURTIME())
        ");
        $stmt->execute([
            sanitizeInput($data['u_name']),
            password_hash($data['u_password'], PASSWORD_DEFAULT) // Hash the password
        ]);
        $u_id = $pdo->lastInsertId();

        // Insert roles if provided
        if (!empty($data['roles']) && is_array($data['roles'])) {
            $roleStmt = $pdo->prepare("INSERT INTO user_roles (u_id, u_role) VALUES (?, ?)");
            foreach ($data['roles'] as $role) {
                if (in_array($role, ['admin', 'purchaser', 'issuer'])) { // Validate roles
                     $roleStmt->execute([$u_id, sanitizeInput($role)]);
                }
            }
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'User created successfully.', 'u_id' => $u_id]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("User Create Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to create user.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
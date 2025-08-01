<?php
// api/auth/login.php
require_once '../../config/database.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password required']);
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT u_id, u_name, u_password FROM users WHERE u_name = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['u_password'])) {
            $_SESSION['user_id'] = $user['u_id'];
            $_SESSION['username'] = $user['u_name'];
            // Get user roles
            $roleStmt = $pdo->prepare("SELECT u_role FROM user_roles WHERE u_id = ?");
            $roleStmt->execute([$user['u_id']]);
            $roles = $roleStmt->fetchAll(PDO::FETCH_COLUMN);
            $_SESSION['roles'] = $roles;
            echo json_encode(['success' => true, 'message' => 'Login successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage()); // Log the error
        echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
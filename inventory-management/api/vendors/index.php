<?php
// api/vendors/index.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // List all vendors
    try {
        $stmt = $pdo->query("SELECT * FROM vendor ORDER BY v_name");
        $vendors = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $vendors]);
    } catch (PDOException $e) {
        error_log("Vendor List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve vendors.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new vendor
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['v_name'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO vendor (v_name, v_NTN, v_cp, v_cn, v_email, v_address, add_date, add_time, add_userid)
            VALUES (?, ?, ?, ?, ?, ?, CURDATE(), CURTIME(), ?)
        ");
        $stmt->execute([
            sanitizeInput($data['v_name']),
            sanitizeInput($data['v_NTN'] ?? null),
            sanitizeInput($data['v_cp'] ?? null),
            sanitizeInput($data['v_cn'] ?? null),
            sanitizeInput($data['v_email'] ?? null),
            sanitizeInput($data['v_address'] ?? null),
            getUserId() // From session.php
        ]);
        echo json_encode(['success' => true, 'message' => 'Vendor created successfully.', 'v_id' => $pdo->lastInsertId()]);
    } catch (PDOException $e) {
        error_log("Vendor Create Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to create vendor.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
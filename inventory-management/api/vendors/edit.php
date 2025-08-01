<?php
// api/vendors/edit.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['v_id', 'v_name'];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || ($field !== 'v_id' && empty($data[$field]))) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    if (!is_numeric($data['v_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid vendor ID.']);
        exit();
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE vendor
            SET v_name = ?, v_NTN = ?, v_cp = ?, v_cn = ?, v_email = ?, v_address = ?, update_date = CURDATE(), update_time = CURTIME(), edit_userid = ?
            WHERE v_id = ?
        ");
        $result = $stmt->execute([
            sanitizeInput($data['v_name']),
            sanitizeInput($data['v_NTN'] ?? null),
            sanitizeInput($data['v_cp'] ?? null),
            sanitizeInput($data['v_cn'] ?? null),
            sanitizeInput($data['v_email'] ?? null),
            sanitizeInput($data['v_address'] ?? null),
            getUserId(), // From session.php
            $data['v_id']
        ]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Vendor updated successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No changes made or vendor not found.']);
        }
    } catch (PDOException $e) {
        error_log("Vendor Update Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to update vendor.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
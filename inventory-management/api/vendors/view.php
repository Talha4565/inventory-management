<?php
// api/vendors/view.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $v_id = $_GET['v_id'] ?? null;

    if (!$v_id || !is_numeric($v_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid vendor ID.']);
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM vendor WHERE v_id = ?");
        $stmt->execute([$v_id]);
        $vendor = $stmt->fetch();

        if ($vendor) {
            echo json_encode(['success' => true, 'data' => $vendor]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Vendor not found.']);
        }
    } catch (PDOException $e) {
        error_log("Vendor View Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve vendor details.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
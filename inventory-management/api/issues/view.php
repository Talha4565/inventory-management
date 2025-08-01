<?php
// api/issues/view.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $ii_id = $_GET['ii_id'] ?? null;

    if (!$ii_id || !is_numeric($ii_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid issue ID.']);
        exit();
    }

    try {
        // Get issue header details
        $stmt = $pdo->prepare("
            SELECT ii.*, e.e_name as employee_name, d.d_name as department_name, i.isu_name as issuer_name
            FROM inventory_issue ii
            JOIN employee e ON ii.e_id = e.e_id
            JOIN department d ON ii.d_id = d.d_id
            JOIN issuer i ON ii.isu_id = i.isu_id
            WHERE ii.ii_id = ?
        ");
        $stmt->execute([$ii_id]);
        $issue = $stmt->fetch();

        if (!$issue) {
            echo json_encode(['success' => false, 'message' => 'Issue record not found.']);
            exit();
        }

        // Get issue items with product names
        $itemsStmt = $pdo->prepare("
            SELECT iip.*, p.pro_name
            FROM inventory_issue_products iip
            JOIN product p ON iip.pro_id = p.pro_id
            WHERE iip.ii_id = ?
            ORDER BY iip.iip_id
        ");
        $itemsStmt->execute([$ii_id]);
        $items = $itemsStmt->fetchAll();

        $issue['items'] = $items;

        echo json_encode(['success' => true, 'data' => $issue]);
    } catch (PDOException $e) {
        error_log("Issue View Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve issue details.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
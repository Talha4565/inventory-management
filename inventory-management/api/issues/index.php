<?php
// api/issues/index.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming only admins or issuers can manage issues
// requireRole('admin'); // Uncomment if needed or check for issuer role

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // List all issues with employee, department, and issuer names
    try {
        $stmt = $pdo->query("
            SELECT ii.ii_id, ii.issue_date,
                   e.e_name as employee_name,
                   d.d_name as department_name,
                   i.isu_name as issuer_name
            FROM inventory_issue ii
            JOIN employee e ON ii.e_id = e.e_id
            JOIN department d ON ii.d_id = d.d_id
            JOIN issuer i ON ii.isu_id = i.isu_id
            ORDER BY ii.issue_date DESC, ii.ii_id DESC
        ");
        $issues = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $issues]);
    } catch (PDOException $e) {
        error_log("Issue List Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve issues.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new issue header
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data.']);
        exit();
    }

    $required_fields = ['e_id', 'd_id', 'isu_id', 'issue_date'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '{$field}' is required."]);
            exit();
        }
    }

    // Validate date format
    $date = DateTime::createFromFormat('Y-m-d', $data['issue_date']);
    if (!$date || $date->format('Y-m-d') !== $data['issue_date']) {
         echo json_encode(['success' => false, 'message' => 'Invalid date format. Use YYYY-MM-DD.']);
         exit();
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO inventory_issue (e_id, d_id, isu_id, issue_date, add_date, add_time, add_userid)
            VALUES (?, ?, ?, ?, CURDATE(), CURTIME(), ?)
        ");
        $stmt->execute([
            $data['e_id'],
            $data['d_id'],
            $data['isu_id'],
            $data['issue_date'],
            getUserId() // From session
        ]);
        $ii_id = $pdo->lastInsertId();

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Issue record created successfully.', 'ii_id' => $ii_id]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Issue Create Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to create issue record.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
<?php
// api/issues/lookup_data.php
// This endpoint provides lookup data needed for the issue creation/editing forms
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();
// Assuming only admins or issuers can access this
// requireRole('admin'); // Uncomment if needed or check for issuer role

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Get all employees with their departments
        $empStmt = $pdo->query("
            SELECT e.e_id, e.e_name, e.e_desing, d.d_name
            FROM employee e
            LEFT JOIN department d ON e.d_id = d.d_id
            ORDER BY e.e_name
        ");
        $employees = $empStmt->fetchAll();

        // Get all departments
        $deptStmt = $pdo->query("SELECT d_id, d_name FROM department ORDER BY d_name");
        $departments = $deptStmt->fetchAll();

        // Get all issuers
        $issuerStmt = $pdo->query("SELECT isu_id, isu_name, isu_desing FROM issuer ORDER BY isu_name");
        $issuers = $issuerStmt->fetchAll();

        // Get all products with current stock (for validation)
        $productStmt = $pdo->query("
            SELECT p.pro_id, p.pro_name, p.pro_model, i.pro_qty as stock
            FROM product p
            LEFT JOIN inventory i ON p.pro_id = i.pro_id
            ORDER BY p.pro_name
        ");
        $products = $productStmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'employees' => $employees,
                'departments' => $departments,
                'issuers' => $issuers,
                'products' => $products
            ]
        ]);

    } catch (PDOException $e) {
        error_log("Issue Lookup Data Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to retrieve lookup data.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
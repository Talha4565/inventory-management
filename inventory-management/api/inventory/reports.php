<?php
// api/inventory/reports.php
require_once '../../config/database.php';
require_once '../../config/session.php';
require_once '../../includes/functions.php';
requireLogin();
// Assuming reports might be viewable by admins/purchasers/issuers, adjust as needed
// requireRole('admin');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $reportType = $_GET['type'] ?? 'summary';
    $startDate = $_GET['start_date'] ?? null;
    $endDate = $_GET['end_date'] ?? null;

    try {
        switch ($reportType) {
            case 'low_stock':
                $stmt = $pdo->query("
                    SELECT p.pro_name, p.pro_id, i.pro_qty, i.rorder_qt, i.in_stLoc
                    FROM product p
                    JOIN inventory i ON p.pro_id = i.pro_id
                    WHERE i.pro_qty <= i.rorder_qt AND i.rorder_qt > 0
                    ORDER BY i.pro_qty ASC
                ");
                $data = $stmt->fetchAll();
                echo json_encode(['success' => true, 'type' => 'low_stock', 'data' => $data]);
                break;

            case 'movement':
                // Simplified movement report based on order and issue dates
                $orderSql = "SELECT 'order' as type, o.o_date as date, oi.pro_id, oi.pro_qty, v.v_name as source_dest FROM order_items oi JOIN order_main o ON oi.o_id = o.o_id JOIN vendor v ON o.v_id = v.v_id";
                $issueSql = "SELECT 'issue' as type, ii.issue_date as date, iip.pro_id, iip.pro_qty, d.d_name as source_dest FROM inventory_issue_products iip JOIN inventory_issue ii ON iip.ii_id = ii.ii_id JOIN department d ON ii.d_id = d.d_id";

                $sql = "($orderSql) UNION ALL ($issueSql) ORDER BY date DESC";
                if ($startDate && $endDate) {
                    $sql = "SELECT * FROM ($orderSql UNION ALL $issueSql) AS combined WHERE date BETWEEN ? AND ? ORDER BY date DESC";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$startDate, $endDate]);
                } else {
                    $stmt = $pdo->query($sql);
                }
                $data = $stmt->fetchAll();
                echo json_encode(['success' => true, 'type' => 'movement', 'data' => $data]);
                break;

            case 'usage':
                 // Simplified: Top issued items by quantity
                $sql = "
                    SELECT p.pro_name, SUM(iip.pro_qty) as total_issued
                    FROM inventory_issue_products iip
                    JOIN product p ON iip.pro_id = p.pro_id
                    GROUP BY p.pro_id, p.pro_name
                    ORDER BY total_issued DESC
                    LIMIT 10
                ";
                $stmt = $pdo->query($sql);
                $data = $stmt->fetchAll();
                echo json_encode(['success' => true, 'type' => 'usage', 'data' => $data]);
                break;

            case 'summary':
            default:
                // Stock summary
                $stmt = $pdo->query("
                    SELECT p.pro_name, p.pro_id, p.pro_model, p.pro_company,
                           i.pro_qty, i.in_stLoc, i.rorder_qt, i.rminorder_qt
                    FROM product p
                    LEFT JOIN inventory i ON p.pro_id = i.pro_id
                    ORDER BY p.pro_name
                ");
                $data = $stmt->fetchAll();
                echo json_encode(['success' => true, 'type' => 'summary', 'data' => $data]);
                break;
        }
    } catch (PDOException $e) {
        error_log("Inventory Report Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to generate report.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
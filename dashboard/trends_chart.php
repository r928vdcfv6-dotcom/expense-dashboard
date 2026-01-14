<?php
require_once "../config/db.php";

$query = $conn->query("
    SELECT 
        DATE_FORMAT(submitted_date, '%Y-%m') AS month,
        COUNT(*) AS total_claims,
        SUM(amount) AS total_amount
    FROM expense_claims
    GROUP BY month
    ORDER BY month
");

$data = [];

while ($row = $query->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
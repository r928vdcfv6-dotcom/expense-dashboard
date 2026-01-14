<?php
require_once "../config/db.php";

$data = [];
$q = $conn->query("SELECT category, SUM(amount) total FROM expense_claims GROUP BY category");

while ($row = $q->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

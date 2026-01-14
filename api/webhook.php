<?php
require_once "../config/db.php";

/* Simple API key check */
$headers = getallheaders();
if (!isset($headers['Api-Key']) || $headers['Api-Key'] !== 'SECRET123') {
    http_response_code(401);
    exit("Unauthorized");
}

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("
    INSERT INTO expense_claims
    (employee_name, employee_email, amount, category, status, submitted_date, source)
    VALUES (?, ?, ?, ?, 'Pending', NOW(), ?)
");

$stmt->bind_param(
    "ssdss",
    $data['employee_name'],
    $data['employee_email'],
    $data['amount'],
    $data['category'],
    $data['source']
);

$stmt->execute();

echo json_encode(["status" => "success"]);
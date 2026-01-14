<?php
// Copy this file to config/db.php and set your database credentials
$conn = new mysqli("localhost", "root", "", "expense_system");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
session_start();
?>

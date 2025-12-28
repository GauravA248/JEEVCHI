<?php
require_once __DIR__ . "/../helpers.php";
header("Content-Type: application/json");

requireAdmin();

$stats = [];

// Total Users
$stats["users"] = $conn->query(
    "SELECT COUNT(*) c FROM users WHERE role='user'"
)->fetch_assoc()["c"];

// Today Attendance
$stats["attendance_today"] = $conn->query(
    "SELECT COUNT(*) c FROM attendance WHERE DATE(punch_in)=CURDATE()"
)->fetch_assoc()["c"];

// Pending Leaves
$stats["pending_leaves"] = $conn->query(
    "SELECT COUNT(*) c FROM leaves WHERE status='pending'"
)->fetch_assoc()["c"];

// Pending Payments
$stats["pending_payments"] = $conn->query(
    "SELECT COUNT(*) c FROM payments WHERE status='pending'"
)->fetch_assoc()["c"];

echo json_encode($stats);

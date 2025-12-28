<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
header("Content-Type: application/json");

requireAdmin();

$res = $conn->query("
    SELECT a.*, u.username
    FROM activity_logs a
    JOIN users u ON u.id = a.user_id
    ORDER BY a.created_at DESC
");

echo json_encode($res->fetch_all(MYSQLI_ASSOC));

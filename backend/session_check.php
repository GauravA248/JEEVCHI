<?php
require_once __DIR__ . "/session.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "not_logged_in"
    ]);
    exit;
}

echo json_encode([
    "status" => "ok",
    "role" => $_SESSION['role']
]);

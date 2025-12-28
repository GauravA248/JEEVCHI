<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
header("Content-Type: application/json");

requireAdmin();

$year = $_GET["year"] ?? date("Y");

$data = [];

$res = $conn->query("
    SELECT MONTH(created_at) m, COUNT(*) c
    FROM leaves
    WHERE YEAR(created_at)=$year
    GROUP BY MONTH(created_at)
");

while ($r = $res->fetch_assoc()) {
    $data["leaves"][(int)$r["m"]] = (int)$r["c"];
}

echo json_encode($data);

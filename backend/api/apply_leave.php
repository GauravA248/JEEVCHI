<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$from = $data['from_date'];
$to = $data['to_date'];
$reason = trim($data['reason']);
$userId = $_SESSION['user_id'];

if (!$from || !$to || !$reason) {
    echo json_encode(["status"=>"error","message"=>"All fields required"]);
    exit;
}

if ($from > $to) {
    echo json_encode(["status"=>"error","message"=>"Invalid date range"]);
    exit;
}

$insert = $conn->prepare(
  "INSERT INTO leaves (user_id, from_date, to_date, reason)
   VALUES (?, ?, ?, ?)"
);
$insert->bind_param("isss", $userId, $from, $to, $reason);
$insert->execute();

echo json_encode(["status"=>"success","message"=>"Leave applied successfully"]);

<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$amount = $data['amount'];
$reason = trim($data['reason']);
$userId = $_SESSION['user_id'];

if (!$amount || $amount <= 0 || !$reason) {
    echo json_encode(["status"=>"error","message"=>"Valid amount & reason required"]);
    exit;
}

/* Optional: prevent multiple pending requests */
$check = $conn->prepare(
  "SELECT id FROM advance_salary WHERE user_id=? AND status='Pending'"
);
$check->bind_param("i", $userId);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(["status"=>"error","message"=>"Pending request already exists"]);
    exit;
}

$insert = $conn->prepare(
  "INSERT INTO advance_salary (user_id, amount, reason)
   VALUES (?, ?, ?)"
);
$insert->bind_param("ids", $userId, $amount, $reason);
$insert->execute();

echo json_encode(["status"=>"success","message"=>"Advance salary applied"]);

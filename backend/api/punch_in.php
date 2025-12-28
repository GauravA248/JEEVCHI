<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$userId = $_SESSION['user_id'];
$today = date("Y-m-d");

/* Check already punched in */
$check = $conn->prepare(
  "SELECT id FROM attendance WHERE user_id=? AND punch_date=?"
);
$check->bind_param("is", $userId, $today);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    echo json_encode(["status"=>"error","message"=>"Already punched in"]);
    exit;
}

/* Punch in */
$insert = $conn->prepare(
  "INSERT INTO attendance (user_id, punch_date, punch_in, status)
   VALUES (?, ?, NOW(), 'IN')"
);
$insert->bind_param("is", $userId, $today);
$insert->execute();

echo json_encode(["status"=>"success","message"=>"Punch In successful"]);

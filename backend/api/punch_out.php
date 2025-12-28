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

/* Find today's punch-in */
$check = $conn->prepare(
  "SELECT id FROM attendance 
   WHERE user_id=? AND punch_date=? AND punch_out IS NULL"
);
$check->bind_param("is", $userId, $today);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(["status"=>"error","message"=>"No active punch-in"]);
    exit;
}

$row = $res->fetch_assoc();

/* Punch out */
$update = $conn->prepare(
  "UPDATE attendance SET punch_out=NOW(), status='OUT' WHERE id=?"
);
$update->bind_param("i", $row['id']);
$update->execute();

echo json_encode(["status"=>"success","message"=>"Punch Out successful"]);

<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

$userId = $_SESSION['user_id'];

$q = $conn->prepare(
  "SELECT amount, reason, status, applied_at
   FROM advance_salary
   WHERE user_id=?
   ORDER BY applied_at DESC"
);
$q->bind_param("i", $userId);
$q->execute();

$res = $q->get_result();
$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$q = $conn->query(
  "SELECT a.id, u.employee_id, u.username,
          a.amount, a.reason, a.status, a.applied_at
   FROM advance_salary a
   JOIN users u ON u.id = a.user_id
   ORDER BY a.applied_at DESC"
);

$data = [];
while ($row = $q->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

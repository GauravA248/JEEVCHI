<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$q = $conn->query(
  "SELECT u.employee_id, u.username,
          a.punch_date, a.punch_in, a.punch_out
   FROM attendance a
   JOIN users u ON u.id = a.user_id
   ORDER BY a.punch_date DESC"
);

$data = [];
while ($row = $q->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

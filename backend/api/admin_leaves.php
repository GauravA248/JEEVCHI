<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$q = $conn->query(
  "SELECT l.id, u.employee_id, u.username,
          l.from_date, l.to_date, l.reason, l.status
   FROM leaves l
   JOIN users u ON u.id = l.user_id
   ORDER BY l.applied_at DESC"
);

$data = [];
while ($row = $q->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

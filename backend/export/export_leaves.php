<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="leave_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, [
    'Employee ID', 'Username', 'From Date', 'To Date', 'Reason', 'Status'
]);

$q = $conn->query(
  "SELECT u.employee_id, u.username,
          l.from_date, l.to_date, l.reason, l.status
   FROM leaves l
   JOIN users u ON u.id = l.user_id
   ORDER BY l.applied_at DESC"
);

while ($row = $q->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;

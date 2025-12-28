<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, [
    'Employee ID', 'Username', 'Date', 'Punch In', 'Punch Out'
]);

$q = $conn->query(
  "SELECT u.employee_id, u.username,
          a.punch_date, a.punch_in, a.punch_out
   FROM attendance a
   JOIN users u ON u.id = a.user_id
   ORDER BY a.punch_date DESC"
);

while ($row = $q->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;

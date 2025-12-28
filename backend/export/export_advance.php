<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="advance_salary_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, [
    'Employee ID', 'Username', 'Amount', 'Reason', 'Status', 'Applied Date'
]);

$q = $conn->query(
  "SELECT u.employee_id, u.username,
          a.amount, a.reason, a.status, a.applied_at
   FROM advance_salary a
   JOIN users u ON u.id = a.user_id
   ORDER BY a.applied_at DESC"
);

while ($row = $q->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;

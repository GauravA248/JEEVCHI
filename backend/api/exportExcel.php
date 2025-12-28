<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";


// 🔐 Only admin can export
requireAdmin();

// 📄 Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=attendance_report.xls");

// 📊 Query attendance data
$result = $conn->query("
    SELECT 
        u.username,
        a.punch_in,
        a.punch_out,
        a.hours_worked
    FROM attendance a
    JOIN users u ON u.id = a.user_id
    ORDER BY a.punch_in DESC
");

// 🧾 Excel column headers
echo "User\tPunch In\tPunch Out\tHours Worked\n";

// 🧾 Excel rows
while ($row = $result->fetch_assoc()) {
    echo 
        $row['username'] . "\t" .
        $row['punch_in'] . "\t" .
        ($row['punch_out'] ?? '-') . "\t" .
        ($row['hours_worked'] ?? '-') . "\n";
}

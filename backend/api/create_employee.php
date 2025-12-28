<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

/* Only admin can create employee */
if ($_SESSION['role'] !== 'admin') {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$username = trim($data['username']);

if (!$username) {
    echo json_encode(["status"=>"error","message"=>"Username required"]);
    exit;
}

/* Check duplicate */
$check = $conn->prepare("SELECT id FROM users WHERE username=?");
$check->bind_param("s", $username);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(["status"=>"error","message"=>"User already exists"]);
    exit;
}

/* Generate OTP */
$otp = rand(100000, 999999);
$otpExpiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));
$hashedPassword = password_hash($otp, PASSWORD_DEFAULT);

/* Insert employee */
$insert = $conn->prepare(
  "INSERT INTO users (username,password,role,otp,otp_expiry)
   VALUES (?, ?, 'employee', ?, ?)"
);

$insert->bind_param("ssss",
  $username,
  $hashedPassword,
  $otp,
  $otpExpiry
);

$insert->execute();
$userId = $conn->insert_id;

/* Generate Employee ID */
$employeeId = "EMP" . str_pad($userId, 5, "0", STR_PAD_LEFT);
$conn->query("UPDATE users SET employee_id='$employeeId' WHERE id=$userId");

echo json_encode([
  "status" => "success",
  "employee_id" => $employeeId,
  "otp" => $otp
]);

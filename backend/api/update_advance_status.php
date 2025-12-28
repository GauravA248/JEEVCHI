<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$status = $data['status']; // Approved / Rejected

$update = $conn->prepare(
  "UPDATE advance_salary SET status=? WHERE id=?"
);
$update->bind_param("si", $status, $id);
$update->execute();

echo json_encode(["status"=>"success"]);

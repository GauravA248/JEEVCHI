<?php
session_start();
require_once "../helper.php";
$conn = dbConnect();

$data = json_decode(file_get_contents("php://input"), true);
$newPass = password_hash($data['password'], PASSWORD_DEFAULT);

$id = $_SESSION['user_id'];

$q = $conn->prepare(
  "UPDATE users SET password=?, first_login=0 WHERE id=?"
);
$q->bind_param("si", $newPass, $id);
$q->execute();

echo json_encode(["status"=>"success"]);

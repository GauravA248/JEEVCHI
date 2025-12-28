<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$password) {
    jsonResponse(["status" => "error", "message" => "Username and Password required"], 400);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss", $username, $email, $hash);

if ($stmt->execute()) {
    jsonResponse(["status" => "success", "id" => $stmt->insert_id], 201);
}

jsonResponse(["status" => "error", "message" => $stmt->error], 500);
?>

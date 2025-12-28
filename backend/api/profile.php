<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once "../helpers.php";
header("Content-Type: application/json");
requireLogin();
$res = $conn->query("
    SELECT emp_id, username, email, phone, join_date
    FROM users
    WHERE id = {$_SESSION['user_id']}
");

jsonResponse($res->fetch_assoc());

$userId = $_SESSION["user_id"];
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $stmt = $conn->prepare("SELECT * FROM user_profiles WHERE user_id=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    jsonResponse($stmt->get_result()->fetch_assoc());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conn->prepare("
        INSERT INTO user_profiles (user_id, full_name, phone, address, department, designation)
        VALUES (?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
        full_name=VALUES(full_name),
        phone=VALUES(phone),
        address=VALUES(address),
        department=VALUES(department),
        designation=VALUES(designation)
    ");

    $stmt->bind_param(
        "isssss",
        $userId,
        $data["full_name"],
        $data["phone"],
        $data["address"],
        $data["department"],
        $data["designation"]
    );
    $stmt->execute();

    logActivity($userId, "PROFILE_UPDATE", "Profile updated", "user_profiles", $userId);
    jsonResponse(["status" => "saved"]);
}

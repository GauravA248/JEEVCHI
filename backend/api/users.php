<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
requireRole("admin");

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    if (isset($_GET["id"])) {
        $id = (int)$_GET["id"];
        $stmt = $conn->prepare("SELECT id, username, email, role, created_at FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        jsonResponse($stmt->get_result()->fetch_assoc());
    }

    $res = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
    jsonResponse($res->fetch_all(MYSQLI_ASSOC));
}

if ($method === "POST") {
    $d = json_decode(file_get_contents("php://input"), true);
    $username = $d["username"];
    $email = $d["email"] ?? null;
    $password = password_hash($d["password"], PASSWORD_DEFAULT);
    $role = $d["role"] ?? "user";

    $stmt = $conn->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);
    $stmt->execute();
    jsonResponse(["status" => "created", "id" => $stmt->insert_id]);
}

if ($method === "PUT") {
    parse_str(file_get_contents("php://input"), $put);

    $stmt = $conn->prepare("
        UPDATE users SET 
        username = COALESCE(?, username),
        email = COALESCE(?, email),
        role = COALESCE(?, role)
        WHERE id = ?
    ");
    $stmt->bind_param("sssi", $put["username"], $put["email"], $put["role"], $put["id"]);
    $stmt->execute();
    jsonResponse(["status" => "updated"]);
}

if ($method === "DELETE") {
    parse_str(file_get_contents("php://input"), $del);

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $del["id"]);
    $stmt->execute();
    jsonResponse(["status" => "deleted"]);
}

jsonResponse(["error" => "Invalid method"], 405);
?>

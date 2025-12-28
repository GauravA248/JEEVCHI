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
        $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        jsonResponse($stmt->get_result()->fetch_assoc());
    }

    $res = $conn->query("SELECT * FROM employees ORDER BY created_at DESC");
    jsonResponse($res->fetch_all(MYSQLI_ASSOC));
}

if ($method === "POST") {
    $d = json_decode(file_get_contents("php://input"), true);

    $stmt = $conn->prepare("
        INSERT INTO employees(name,email,phone,position,location,hired_on,notes)
        VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->bind_param(
        "sssssss",
        $d["name"], $d["email"], $d["phone"],
        $d["position"], $d["location"],
        $d["hired_on"], $d["notes"]
    );
    $stmt->execute();

    jsonResponse(["status" => "created", "id" => $stmt->insert_id]);
}

if ($method === "PUT") {
    parse_str(file_get_contents("php://input"), $put);

    $stmt = $conn->prepare("
        UPDATE employees SET
        name=COALESCE(?,name), email=COALESCE(?,email), phone=COALESCE(?,phone),
        position=COALESCE(?,position), location=COALESCE(?,location),
        hired_on=COALESCE(?,hired_on), notes=COALESCE(?,notes)
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssssss" . "i",
        $put["name"], $put["email"], $put["phone"],
        $put["position"], $put["location"],
        $put["hired_on"], $put["notes"],
        $put["id"]
    );
    $stmt->execute();
    jsonResponse(["status" => "updated"]);
}

if ($method === "DELETE") {
    parse_str(file_get_contents("php://input"), $del);
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $del["id"]);
    $stmt->execute();
    jsonResponse(["status" => "deleted"]);
}
if ($_SERVER["REQUEST_METHOD"] === "PUT") {
    requireAdmin();
    parse_str(file_get_contents("php://input"), $p);

    $stmt = $conn->prepare("
        UPDATE employees SET name=?, email=?, phone=?, position=?, location=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssssi",
        $p["name"], $p["email"], $p["phone"],
        $p["position"], $p["location"], $p["id"]
    );
    $stmt->execute();

    logActivity($_SESSION["user_id"], "EMP_UPDATE", "Updated employee", "employees", $p["id"]);
    jsonResponse(["status" => "updated"]);
}

?>

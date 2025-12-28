<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
require_once __DIR__ . "/../simpleEmail.php";
header("Content-Type: application/json");

/*
|--------------------------------------------------------------------------
| USER APPLY LEAVE
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    requireLogin();

    $data = json_decode(file_get_contents("php://input"), true);

    // 1️⃣ Insert leave
    $stmt = $conn->prepare("
        INSERT INTO leaves (user_id, start_date, end_date, reason, status)
        VALUES (?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param(
        "isss",
        $_SESSION["user_id"],
        $data["start_date"],
        $data["end_date"],
        $data["reason"]
    );
    $stmt->execute();

    // 2️⃣ Log activity
    $log = $conn->prepare("
        INSERT INTO activity_logs (user_id, action_type, description)
        VALUES (?, 'LEAVE_APPLY', 'Applied leave')
    ");
    $log->bind_param("i", $_SESSION["user_id"]);
    $log->execute();

    // 3️⃣ Email admin
    sendMail(
        "admin@example.com",
        "New Leave Request",
        "<b>{$_SESSION['username']}</b> applied for leave from {$data['start_date']} to {$data['end_date']}"
    );

    jsonResponse(["status" => "submitted"]);
}

/*
|--------------------------------------------------------------------------
| ADMIN VIEW LEAVES
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    requireAdmin();

    $res = $conn->query("
        SELECT l.*, u.username, u.email
        FROM leaves l
        JOIN users u ON u.id = l.user_id
        ORDER BY l.created_at DESC
    ");

    jsonResponse($res->fetch_all(MYSQLI_ASSOC));
}

/*
|--------------------------------------------------------------------------
| ADMIN APPROVE / REJECT
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "PUT") {
    requireAdmin();
    parse_str(file_get_contents("php://input"), $put);

    // 1️⃣ Update leave
    $stmt = $conn->prepare("
        UPDATE leaves
        SET status=?, admin_remark=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "ssi",
        $put["status"],
        $put["remark"],
        $put["id"]
    );
    $stmt->execute();

    // 2️⃣ Get user email
    $u = $conn->query("
        SELECT u.email
        FROM leaves l
        JOIN users u ON u.id = l.user_id
        WHERE l.id = {$put['id']}
    ")->fetch_assoc();

    // 3️⃣ Email user
    sendMail(
        $u["email"],
        "Leave {$put['status']}",
        "Your leave request has been <b>{$put['status']}</b> by admin."
    );

    // 4️⃣ Log activity
    $conn->query("
        INSERT INTO activity_logs (user_id, action_type, description)
        VALUES ({$_SESSION['user_id']}, 'LEAVE_DECISION', 'Leave {$put['status']}')
    ");

    jsonResponse(["status" => "updated"]);
}

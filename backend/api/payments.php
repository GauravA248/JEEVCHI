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
| USER REQUEST PAYMENT
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    requireLogin();

    $data = json_decode(file_get_contents("php://input"), true);

    // 🔐 VALIDATION
    if (
        empty($data["type"]) ||
        empty($data["amount"]) ||
        empty($data["reason"])
    ) {
        jsonResponse(["error" => "All fields are required"], 400);
    }

    if (!in_array($data["type"], ["advance", "salary"])) {
        jsonResponse(["error" => "Invalid payment type"], 400);
    }

    if (!is_numeric($data["amount"]) || $data["amount"] <= 0) {
        jsonResponse(["error" => "Invalid amount"], 400);
    }

    if (strlen(trim($data["reason"])) < 5) {
        jsonResponse(["error" => "Reason too short"], 400);
    }

    // ❗ Prevent multiple pending requests
    $check = $conn->prepare("
        SELECT id FROM payments
        WHERE user_id=? AND status='pending'
    ");
    $check->bind_param("i", $_SESSION["user_id"]);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        jsonResponse(["error" => "You already have a pending request"], 400);
    }

    // ✅ Insert payment
    $stmt = $conn->prepare("
        INSERT INTO payments (user_id, type, amount, reason, status)
        VALUES (?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param(
        "isds",
        $_SESSION["user_id"],
        $data["type"],
        $data["amount"],
        $data["reason"]
    );
    $stmt->execute();

    // 🧾 Log activity
    $log = $conn->prepare("
        INSERT INTO activity_logs (user_id, action_type, description)
        VALUES (?, 'PAYMENT_REQUEST', 'Requested payment')
    ");
    $log->bind_param("i", $_SESSION["user_id"]);
    $log->execute();

    // 📧 Email admin
    sendMail(
        "admin@example.com",
        "New Payment Request",
        "<b>{$_SESSION['username']}</b> requested ₹{$data['amount']} ({$data['type']})"
    );

    jsonResponse(["status" => "requested"]);
}

/*
|--------------------------------------------------------------------------
| ADMIN VIEW PAYMENTS
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    requireAdmin();

    $res = $conn->query("
        SELECT p.*, u.username, u.email
        FROM payments p
        JOIN users u ON u.id = p.user_id
        ORDER BY p.created_at DESC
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

    // 🔐 VALIDATION
    if (
        empty($put["id"]) ||
        empty($put["status"]) ||
        empty($put["remark"])
    ) {
        jsonResponse(["error" => "Invalid request"], 400);
    }

    if (!in_array($put["status"], ["approved", "rejected"])) {
        jsonResponse(["error" => "Invalid status"], 400);
    }

    if (!is_numeric($put["id"])) {
        jsonResponse(["error" => "Invalid ID"], 400);
    }

    // ✅ Update payment
    $stmt = $conn->prepare("
        UPDATE payments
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

    // 📧 Get user email
    $u = $conn->query("
        SELECT u.email
        FROM payments p
        JOIN users u ON u.id = p.user_id
        WHERE p.id = {$put['id']}
    ")->fetch_assoc();

    // 📧 Email user
    sendMail(
        $u["email"],
        "Payment {$put['status']}",
        "Your payment request has been <b>{$put['status']}</b> by admin."
    );

    // 🧾 Log activity
    $conn->query("
        INSERT INTO activity_logs (user_id, action_type, description)
        VALUES ({$_SESSION['user_id']}, 'PAYMENT_DECISION', 'Payment {$put['status']}')
    ");

    jsonResponse(["status" => "updated"]);
}

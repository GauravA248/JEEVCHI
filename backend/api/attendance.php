<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
header("Content-Type: application/json");

/*
|--------------------------------------------------------------------------
| USER PUNCH IN
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    requireLogin();

    $data = json_decode(file_get_contents("php://input"), true);
    $location = trim($data["location"] ?? "");

    // 🔐 VALIDATION
    if ($location === "" || strlen($location) < 5) {
        jsonResponse(["error" => "Location is required"], 400);
    }

    // ❗ Prevent double punch-in
    $check = $conn->prepare("
        SELECT id FROM attendance
        WHERE user_id = ?
          AND DATE(punch_in) = CURDATE()
          AND punch_out IS NULL
    ");
    $check->bind_param("i", $_SESSION["user_id"]);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        jsonResponse(["error" => "Already punched in today"], 400);
    }

    // ✅ Insert punch-in
    $stmt = $conn->prepare("
        INSERT INTO attendance (user_id, punch_in, in_location)
        VALUES (?, NOW(), ?)
    ");
    $stmt->bind_param("is", $_SESSION["user_id"], $location);
    $stmt->execute();

    // 🧾 Log activity
    $conn->query("
        INSERT INTO activity_logs (user_id, action_type, description)
        VALUES ({$_SESSION['user_id']}, 'PUNCH_IN', 'User punched in')
    ");

    jsonResponse(["status" => "punched_in"]);
}

/*
|--------------------------------------------------------------------------
| USER PUNCH OUT
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "PUT") {
    requireLogin();
    parse_str(file_get_contents("php://input"), $put);

    $location = trim($put["location"] ?? "");

    // 🔐 VALIDATION
    if ($location === "" || strlen($location) < 5) {
        jsonResponse(["error" => "Location is required"], 400);
    }

    // ❗ Get latest open attendance
    $get = $conn->prepare("
        SELECT id, punch_in
        FROM attendance
        WHERE user_id = ?
          AND punch_out IS NULL
        ORDER BY punch_in DESC
        LIMIT 1
    ");
    $get->bind_param("i", $_SESSION["user_id"]);
    $get->execute();
    $row = $get->get_result()->fetch_assoc();

    if (!$row) {
        jsonResponse(["error" => "No active punch-in found"], 400);
    }

    // ⏱ Calculate hours worked
    $seconds = time() - strtotime($row["punch_in"]);
    if ($seconds < 0) {
        jsonResponse(["error" => "Invalid punch time"], 400);
    }

    $hours = floor($seconds / 3600);

    // ✅ Update punch-out
    $stmt = $conn->prepare("
        UPDATE attendance
        SET punch_out = NOW(),
            out_location = ?,
            hours_worked = ?
        WHERE id = ?
    ");
    $stmt->bind_param("sii", $location, $hours, $row["id"]);
    $stmt->execute();

    // 🧾 Log activity
    $conn->query("
        INSERT INTO activity_logs (user_id, action_type, description)
        VALUES ({$_SESSION['user_id']}, 'PUNCH_OUT', 'User punched out')
    ");

    jsonResponse(["status" => "punched_out"]);
}

/*
|--------------------------------------------------------------------------
| ADMIN VIEW ATTENDANCE
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    requireAdmin();

    $res = $conn->query("
        SELECT 
            u.username,
            a.punch_in,
            a.punch_out,
            a.hours_worked
        FROM attendance a
        JOIN users u ON u.id = a.user_id
        ORDER BY a.punch_in DESC
    ");

    jsonResponse($res->fetch_all(MYSQLI_ASSOC));
}

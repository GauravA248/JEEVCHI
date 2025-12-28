<?php
// Require session.php first (it will handle session start safely)
$sessionPath = __DIR__ . "/../session.php";
if (file_exists($sessionPath)) {
    require_once $sessionPath;
} else {
    // Fallback to document root path
    $docRootPath = $_SERVER['DOCUMENT_ROOT'] . "/jeevchi/backend/session.php";
    if (file_exists($docRootPath)) {
        require_once $docRootPath;
    } else {
        // Initialize session manually if file not found
        if (session_status() === PHP_SESSION_NONE) {
            ini_set("session.cookie_httponly", 1);
            ini_set("session.use_only_cookies", 1);
            ini_set("session.cookie_secure", 0);
            session_start();
        }
    }
}

require_once __DIR__ . "/../helper.php";

// Set JSON header early
header("Content-Type: application/json");

try {
    $conn = dbConnect();
    
    if (!$conn) {
        throw new Exception("Database connection failed", 500);
    }

    // 🔥 Read JSON body
    $rawInput = file_get_contents("php://input");
    if ($rawInput === false || $rawInput === '') {
        throw new Exception("Invalid request body", 400);
    }
    
    $data = json_decode($rawInput, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON format", 400);
    }

    $email = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    if ($email === '' || $password === '') {
        throw new Exception("Missing credentials", 400);
    }

    // 🔍 First, try to query without status check (in case column doesn't exist)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    if (!$stmt->bind_param("s", $email)) {
        throw new Exception("Bind failed: " . $stmt->error);
    }

    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if (!$result || $result->num_rows === 0) {
        // Log for debugging
        error_log("Login attempt failed - Username: '$email' not found in database");
        throw new Exception("User not found. Please check your username.", 401);
    }

    $user = $result->fetch_assoc();
    
    // Check status if column exists (handle gracefully if it doesn't)
    // Status can be: 1 (active), "active" (string), or NULL (treat as active)
    if (isset($user['status'])) {
        $status = $user['status'];
        // Check if status is inactive (0, "inactive", "disabled", etc.)
        if ($status === 0 || $status === '0' || 
            strtolower($status) === 'inactive' || 
            strtolower($status) === 'disabled' ||
            strtolower($status) === 'deactivated') {
            throw new Exception("Account is inactive. Please contact administrator.", 401);
        }
        // If status is 1, "1", "active", "enabled", or NULL, allow login
    }

    if (!password_verify($password, $user['password'])) {
        error_log("Login attempt failed - Invalid password for username: '$email'");
        throw new Exception("Invalid password. Please check your password.", 401);
    }

    // ✅ Login success
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    if (!empty($user['first_login']) && (int)$user['first_login'] === 1) {
        jsonResponse(["status" => "first_login"]);
    }

    jsonResponse([
        "status" => "success",
        "role"   => $user['role']
    ]);

} catch (Exception $e) {

    // 🔴 Log full error internally
    error_log("AUTH ERROR: " . $e->getMessage());

    // 🔵 Client-safe response
    $code = $e->getCode();
    if ($code < 400 || $code > 599) {
        $code = 500;
    }

    jsonResponse([
        "status"  => "error",
        "message" => $e->getMessage()
    ], $code);
}

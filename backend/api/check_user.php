<?php
// Helper script to check if admin user exists and create it if needed
require_once __DIR__ . "/../helper.php";

header("Content-Type: application/json");

try {
    $conn = dbConnect();
    
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // Check if users table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
    if ($tableCheck->num_rows === 0) {
        jsonResponse([
            "status" => "error",
            "message" => "Users table does not exist. Please run schema.sql first."
        ], 500);
    }

    // Check if admin user exists (handle status column if it exists)
    // First try with status, if it fails, try without
    $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = 'admin'");
    if (!$stmt) {
        throw new Exception("Failed to prepare query: " . $conn->error);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Try to get status separately if column exists
        $statusCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
        $hasStatus = $statusCheck->num_rows > 0;
        $status = "N/A";
        if ($hasStatus) {
            $statusStmt = $conn->prepare("SELECT status FROM users WHERE username = 'admin'");
            $statusStmt->execute();
            $statusResult = $statusStmt->get_result();
            if ($statusRow = $statusResult->fetch_assoc()) {
                $status = $statusRow['status'] ?? "N/A";
            }
        }
        
        jsonResponse([
            "status" => "success",
            "message" => "Admin user exists",
            "user" => [
                "id" => $user['id'],
                "username" => $user['username'],
                "role" => $user['role'],
                "status" => $status
            ]
        ]);
    } else {
        // Create admin user
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        
        // Check if status column exists
        $columns = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
        $hasStatus = $columns->num_rows > 0;
        
        if ($hasStatus) {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
            $status = 1;
            $stmt->bind_param("ssssi", $username, $email, $hashedPassword, $role, $status);
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);
        }
        
        $username = 'admin';
        $email = 'admin@example.com';
        $role = 'admin';
        
        if ($stmt->execute()) {
            jsonResponse([
                "status" => "success",
                "message" => "Admin user created successfully",
                "credentials" => [
                    "username" => "admin",
                    "password" => "admin123"
                ]
            ]);
        } else {
            throw new Exception("Failed to create admin user: " . $stmt->error);
        }
    }
    
} catch (Exception $e) {
    jsonResponse([
        "status" => "error",
        "message" => $e->getMessage()
    ], 500);
}


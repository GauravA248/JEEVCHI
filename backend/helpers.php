<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/helper.php";

// Get database connection
$conn = dbConnect();

// Check if user is logged in
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        jsonResponse(["error" => "Unauthorized"], 401);
    }
}

// Alias for requireAuth (for compatibility)
function requireLogin() {
    requireAuth();
}

// Check if user has required role
function requireRole($role) {
    requireAuth();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        jsonResponse(["error" => "Forbidden"], 403);
    }
}

// Log activity (placeholder - implement if needed)
function logActivity($userId, $action, $description, $table = null, $recordId = null) {
    // Optional: Implement activity logging if needed
    // For now, this is a placeholder to prevent errors
}


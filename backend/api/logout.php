<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
session_unset();
session_destroy();
jsonResponse(["status" => "success"]);
?>

<?php
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST", "PUT"])) {
    http_response_code(405);
    exit;
}

require_once __DIR__ . "/../helpers.php";
requireRole("admin");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    jsonResponse(["error" => "Only POST allowed"], 405);
}

if (!isset($_FILES["file"])) {
    jsonResponse(["error" => "File required"], 400);
}

$allowed = ["css","png","jpg","jpeg","gif","svg","map"];

$ext = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    jsonResponse(["error" => "Invalid file type"], 400);
}

$targetDir = realpath(__DIR__ . "/../../css");
$filename = basename($_FILES["file"]["name"]);
$target = $targetDir . DIRECTORY_SEPARATOR . $filename;

if (move_uploaded_file($_FILES["file"]["tmp_name"], $target)) {
    jsonResponse(["status" => "uploaded", "file" => "css/$filename"]);
}

jsonResponse(["error" => "Upload failed"], 500);
?>

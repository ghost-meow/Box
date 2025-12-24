<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare(
    "SELECT stored_name, original_name FROM research
     WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $_SESSION['user_id']]);
$file = $stmt->fetch();

if (!$file) {
    exit("Access denied");
}

$path = "/var/research_uploads/" . $file['stored_name'];

if (!file_exists($path)) {
    exit("File missing");
}

header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"" . $file['original_name'] . "\"");
readfile($path);

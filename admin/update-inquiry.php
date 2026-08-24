<?php

require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin must be logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';

$allowed_statuses = ['Pending', 'Approved', 'Rejected'];

if ($id <= 0 || !in_array($status, $allowed_statuses, true)) {
    header("Location: inquiries.php");
    exit;
}

$stmt = $pdo->prepare("
    UPDATE inquiries
    SET status = ?
    WHERE id = ?
");

$stmt->execute([
    $status,
    $id
]);

header("Location: inquiries.php");
exit;
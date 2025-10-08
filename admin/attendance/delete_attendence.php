<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

// ✅ Check if `id` is passed and is a valid number
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header('Location: view_attendance.php?error=invalid_id');
    exit();
}

$id = $_GET['id'];

// ✅ Check if attendance record exists before deleting
$stmt_check = $conn->prepare("SELECT id FROM attendance WHERE id = ?");
$stmt_check->execute([$id]);

if ($stmt_check->rowCount() == 0) {
    header('Location: view_attendance.php?error=not_found');
    exit();
}

// ✅ Use prepared statement to prevent SQL Injection
$stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
if ($stmt->execute([$id])) {
    header('Location: view_attendance.php?success=deleted');
} else {
    header('Location: view_attendance.php?error=delete_failed');
}
exit();

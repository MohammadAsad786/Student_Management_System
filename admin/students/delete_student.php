<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: view_students.php');
    exit();
}

$id = $_GET['id'];

// Use a prepared statement to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

header('Location: view_students.php');
exit();
?>
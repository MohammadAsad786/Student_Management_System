<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: view_enrollments.php');
    exit();
}

$id = $_GET['id'];
$conn->query("DELETE FROM enrollments WHERE id = $id");

header('Location: view_enrollments.php');
exit();
?>
<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: view_grades.php');
    exit();
}

$id = $_GET['id'];
$conn->query("DELETE FROM grades WHERE id = $id");

header('Location: view_grades.php');
exit();
?>
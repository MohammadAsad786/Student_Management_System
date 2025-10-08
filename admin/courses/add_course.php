<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];

    $stmt = $conn->prepare("INSERT INTO courses (course_name, course_code) VALUES (?, ?)");
    $stmt->execute([$course_name, $course_code]);

    header('Location: view_courses.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <h1>Add Course</h1>
    <form method="POST">
        <label for="course_name">Course Name:</label>
        <input type="text" name="course_name" required>
        <br>
        <label for="course_code">Course Code:</label>
        <input type="text" name="course_code" required>
        <br>
        <button type="submit">Add Course</button>
    </form>
    <a href="view_courses.php">Back to Courses</a>
</body>
</html>

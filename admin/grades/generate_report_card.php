<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if (!isset($_GET['student_id'])) {
    header('Location: view_grades.php');
    exit();
}

$student_id = $_GET['student_id'];
$student = $conn->query("SELECT * FROM students WHERE id = $student_id")->fetch(PDO::FETCH_ASSOC);
$grades = $conn->query("
    SELECT courses.course_name, grades.grade
    FROM grades
    JOIN courses ON grades.course_id = courses.id
    WHERE grades.student_id = $student_id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Card</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <h1>Report Card for <?php echo $student['name']; ?></h1>
    <table border="1">
        <tr>
            <th>Course</th>
            <th>Grade</th>
        </tr>
        <?php foreach ($grades as $grade): ?>
        <tr>
            <td><?php echo $grade['course_name']; ?></td>
            <td><?php echo $grade['grade']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <a href="view_grades.php">Back to Grades</a>
</body>
</html>
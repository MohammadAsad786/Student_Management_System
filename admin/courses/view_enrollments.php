<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

$enrollments = $conn->query("
    SELECT enrollments.id, students.name AS student_name, courses.course_name
    FROM enrollments
    JOIN students ON enrollments.student_id = students.id
    JOIN courses ON enrollments.course_id = courses.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Enrollments</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <h1>Course Enrollments</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Course Name</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($enrollments as $enrollment): ?>
        <tr>
            <td><?php echo $enrollment['id']; ?></td>
            <td><?php echo $enrollment['student_name']; ?></td>
            <td><?php echo $enrollment['course_name']; ?></td>
            <td>
                <a href="delete_enrollment.php?id=<?php echo $enrollment['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <a href="assign_course.php">Assign New Course</a> |
    <a href="view_courses.php">Back to Courses</a>
</body>
</html>
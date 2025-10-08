<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];

    $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
    $stmt->execute([$student_id, $course_id]);

    header('Location: view_courses.php');
    exit();
}

$students = $conn->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
$courses = $conn->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Course</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <h1>Assign Course</h1>
    <form method="POST">
        <label for="student_id">Student:</label>
        <select name="student_id" required>
            <?php foreach ($students as $student): ?>
            <option value="<?php echo $student['id']; ?>"><?php echo $student['name']; ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        <label for="course_id">Course:</label>
        <select name="course_id" required>
            <?php foreach ($courses as $course): ?>
            <option value="<?php echo $course['id']; ?>"><?php echo $course['course_name']; ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        <button type="submit">Assign Course</button>
    </form>
    <a href="view_courses.php">Back to Courses</a>
</body>
</html>

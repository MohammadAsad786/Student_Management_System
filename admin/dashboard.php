<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Fetch total counts
$total_students = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$total_attendance = $conn->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
$total_grades = $conn->query("SELECT COUNT(*) FROM grades")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: white;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        /* Dashboard Container */
        .dashboard-container {
            max-width: 900px;
            margin: 50px auto;
            background: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.3);
        }

        /* Heading */
        h1 {
            color: red;
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* Stats Section */
        .stats {
            margin-bottom: 20px;
            font-size: 18px;
            background: #222;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.3);
        }

        .stats p {
            margin: 8px 0;
            font-weight: bold;
            color: white;
        }

        /* Options Section */
        .options {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .option-box {
            width: 200px;
            padding: 15px;
            background: red;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.5);
        }

        .option-box:hover {
            background: darkred;
            transform: scale(1.05);
        }

        /* Logout Button */
        .logout {
            margin-top: 20px;
            display: inline-block;
            padding: 12px 20px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.5);
        }

        .logout:hover {
            background: darkred;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h1>Admin Dashboard</h1>

    <div class="stats">
        <p><strong>Total Students:</strong> <?php echo $total_students; ?></p>
        <p><strong>Total Courses:</strong> <?php echo $total_courses; ?></p>
        <p><strong>Total Attendance Records:</strong> <?php echo $total_attendance; ?></p>
        <p><strong>Total Grades Assigned:</strong> <?php echo $total_grades; ?></p>
    </div>

    <div class="options">
        <a href="students/view_students.php" class="option-box">Manage Students</a>
        <a href="students/add_student.php" class="option-box">Add Student</a>
        <a href="courses/view_courses.php" class="option-box">Manage Courses</a>
        <a href="courses/add_course.php" class="option-box">Add Course</a>
        <a href="attendance/mark_attendance.php" class="option-box">Mark Attendance</a>
        <a href="attendance/view_attendance.php" class="option-box">View Attendance</a>
        <a href="grades/assign_grades.php" class="option-box">Assign Grades</a>
        <a href="grades/view_grades.php" class="option-box">View Grades</a>
    </div>

    <a href="../logout.php" class="logout">Logout</a>
</div>

</body>
</html>

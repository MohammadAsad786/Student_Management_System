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
    $attendance_date = $_POST['attendance_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO attendance (student_id, course_id, attendance_date, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$student_id, $course_id, $attendance_date, $status]);

    header('Location: view_attendance.php');
    exit();
}

// Fetch students & courses
$students = $conn->query("SELECT id, first_name, last_name FROM students")->fetchAll(PDO::FETCH_ASSOC);
$courses = $conn->query("SELECT id, course_name FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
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

        /* Container */
        .container {
            max-width: 600px;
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

        /* Form Styles */
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            font-size: 16px;
            margin-top: 10px;
            color: white;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: none;
            background: #222;
            color: white;
        }

        select:focus, input:focus {
            outline: none;
            box-shadow: 0 0 5px rgba(255, 0, 0, 0.5);
        }

        /* Submit Button */
        button {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            background: red;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: darkred;
            transform: scale(1.05);
        }

        /* Navigation Links */
        .nav-links {
            margin-top: 20px;
        }

        .nav-links a {
            text-decoration: none;
            font-weight: bold;
            padding: 10px 15px;
            background: red;
            color: white;
            border-radius: 5px;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.5);
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: darkred;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Mark Attendance</h1>

    <form method="POST">
        <label for="student_id">Student:</label>
        <select name="student_id" required>
            <?php foreach ($students as $student): ?>
            <option value="<?php echo $student['id']; ?>">
                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
        
        <label for="course_id">Course:</label>
        <select name="course_id" required>
            <?php foreach ($courses as $course): ?>
            <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
            <?php endforeach; ?>
        </select>
        
        <label for="attendance_date">Date:</label>
        <input type="date" name="attendance_date" required>
        
        <label for="status">Status:</label>
        <select name="status" required>
            <option value="present">Present</option>
            <option value="absent">Absent</option>
        </select>
        
        <button type="submit">Mark Attendance</button>
    </form>

    <div class="nav-links">
        <a href="view_attendance.php">View Attendance</a>
    </div>
</div>

</body>
</html>

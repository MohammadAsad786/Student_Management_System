<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

// ✅ Fetch attendance records with correct student names
$attendance = $conn->query("
    SELECT attendance.id, 
           CONCAT(students.first_name, ' ', students.last_name) AS student_name, 
           courses.course_name, 
           attendance.attendance_date, 
           attendance.status
    FROM attendance
    JOIN students ON attendance.student_id = students.id
    JOIN courses ON attendance.course_id = courses.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Attendance</title>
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
            max-width: 800px;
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

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #333;
            text-align: center;
        }

        th {
            background: red;
            color: white;
        }

        td {
            background: #222;
        }

        /* Action Links */
        a {
            text-decoration: none;
            font-weight: bold;
            color: red;
            transition: 0.3s;
        }

        a:hover {
            color: darkred;
        }

        /* Delete Button */
        .delete-btn {
            background: red;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .delete-btn:hover {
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
    <h1>Attendance Records</h1>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Course Name</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($attendance as $record): ?>
        <tr>
            <td><?php echo $record['id']; ?></td>
            <td><?php echo htmlspecialchars($record['student_name']); ?></td>
            <td><?php echo htmlspecialchars($record['course_name']); ?></td>
            <td><?php echo htmlspecialchars($record['attendance_date']); ?></td>
            <td><?php echo ucfirst(htmlspecialchars($record['status'])); ?></td>
            <td>
                <a class="delete-btn" href="delete_attendance.php?id=<?php echo $record['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="nav-links">
        <a href="mark_attendance.php">Mark Attendance</a> 
        <a href="../dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>

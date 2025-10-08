<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

$courses = $conn->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Courses</title>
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

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #222;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.3);
        }

        th, td {
            padding: 12px;
            border: 1px solid #444;
            text-align: center;
            color: white;
        }

        th {
            background: red;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #333;
        }

        /* Action Links */
        a {
            text-decoration: none;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .edit-btn {
            background: #28a745;
            color: white;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
        }

        a:hover {
            opacity: 0.8;
        }

        /* Navigation Links */
        .nav-links {
            margin-top: 20px;
        }

        .nav-links a {
            margin: 0 10px;
            padding: 10px 15px;
            background: red;
            color: white;
            border-radius: 5px;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.5);
        }

        .nav-links a:hover {
            background: darkred;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Courses List</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Course Code</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($courses as $course): ?>
        <tr>
            <td><?php echo $course['id']; ?></td>
            <td><?php echo $course['course_name']; ?></td>
            <td><?php echo $course['course_code']; ?></td>
            <td>
                <a href="edit_course.php?id=<?php echo $course['id']; ?>" class="edit-btn">Edit</a>
                <a href="delete_course.php?id=<?php echo $course['id']; ?>" class="delete-btn">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="nav-links">
        <a href="add_course.php">Add New Course</a>
        <a href="../dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>

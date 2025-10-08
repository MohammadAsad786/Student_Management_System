<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

// ✅ Fetch grades with correct student name
$grades = $conn->query("
    SELECT grades.id, 
           CONCAT(students.first_name, ' ', students.last_name) AS student_name, 
           courses.course_name, 
           grades.grade
    FROM grades
    JOIN students ON grades.student_id = students.id
    JOIN courses ON grades.course_id = courses.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Grades</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
    <style>
        /* General Styling */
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
            max-width: 80%;
            margin: 50px auto;
            background: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.3);
        }

        /* Heading */
        h1 {
            color: red;
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #222;
            color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border: 1px solid #444;
            text-align: center;
        }

        th {
            background: red;
            color: white;
            font-size: 18px;
        }

        td {
            background: #1e1e1e;
            font-size: 16px;
        }

        /* Action Links */
        a {
            text-decoration: none;
            color: red;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            color: darkred;
            transform: scale(1.05);
        }

        /* Delete Button */
        .delete-btn {
            padding: 5px 10px;
            background: red;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: darkred;
        }

        /* Back to Dashboard */
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: red;
            color: white;
            border-radius: 5px;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.5);
            transition: 0.3s;
        }

        .back-btn:hover {
            background: darkred;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Grades</h1>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Course Name</th>
            <th>Grade</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($grades as $grade): ?>
        <tr>
            <td><?php echo $grade['id']; ?></td>
            <td><?php echo htmlspecialchars($grade['student_name']); ?></td>
            <td><?php echo htmlspecialchars($grade['course_name']); ?></td>
            <td><?php echo htmlspecialchars($grade['grade']); ?></td>
            <td>
                <a href="delete_grade.php?id=<?php echo $grade['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="../dashboard.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>

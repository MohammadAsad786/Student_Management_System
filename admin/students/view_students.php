<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

$students = $conn->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Students</title>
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

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #222;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0px 4px 8px rgba(255, 0, 0, 0.3);
            color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid red;
            text-align: center;
        }

        th {
            background: red;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #333;
        }

        /* Action Buttons */
        a {
            text-decoration: none;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: 0.3s;
            display: inline-block;
            margin: 3px;
        }

        a:hover {
            opacity: 0.8;
        }

        .edit-btn {
            background: #28a745;
            color: white;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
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
        }

        .nav-links a:hover {
            background: darkred;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Students List</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['first_name']; ?></td>
            <td><?php echo $student['last_name']; ?></td>
            <td><?php echo $student['email']; ?></td>
            <td><?php echo $student['phone']; ?></td>
            <td>
                <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="edit-btn">Edit</a>
                <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="delete-btn">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="nav-links">
        <a href="add_student.php">Add New Student</a>
        <a href="../dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>

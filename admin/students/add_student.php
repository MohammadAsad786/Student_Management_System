<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Prepare the SQL query with the correct column names
    $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$firstName, $lastName, $email, $phone]);

    header('Location: view_students.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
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
            max-width: 400px;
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

        /* Form Styles */
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            font-weight: bold;
            margin: 10px 0 5px;
            color: white;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid red;
            border-radius: 5px;
            background: #222;
            color: white;
        }

        input:focus {
            outline: none;
            border-color: darkred;
        }

        /* Submit Button */
        button {
            background: red;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }

        button:hover {
            background: darkred;
            transform: scale(1.05);
        }

        /* Back Link */
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: red;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-link:hover {
            color: darkred;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Add Student</h1>
    <form method="POST">
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" required>

        <label for="last_name">Last Name:</label>
        <input type="text" name="last_name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <label for="phone">Phone:</label>
        <input type="text" name="phone">

        <button type="submit">Add Student</button>
    </form>
    <a href="view_students.php" class="back-link">Back to Students</a>
</div>

</body>
</html>

<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? null;
    $course_id = $_POST['course_id'] ?? null;
    $grade = $_POST['grade'] ?? '';

    if ($student_id && $course_id && !empty($grade)) {
        $stmt = $conn->prepare("INSERT INTO grades (student_id, course_id, grade) VALUES (?, ?, ?)");
        $stmt->execute([$student_id, $course_id, $grade]);

        header('Location: view_grades.php');
        exit();
    } else {
        $error = "All fields are required!";
    }
}

// ✅ Fetch students and concatenate first_name & last_name
$students = $conn->query("SELECT id, CONCAT(first_name, ' ', last_name) AS full_name FROM students")->fetchAll(PDO::FETCH_ASSOC);
$courses = $conn->query("SELECT id, course_name FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Grades</title>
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
            max-width: 400px;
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

        /* Error Message */
        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* Form Styling */
        form {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
        }

        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: none;
            background: #222;
            color: white;
        }

        /* Submit Button */
        .submit-btn {
            margin-top: 20px;
            padding: 10px;
            background: red;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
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
    <h1>Assign Grades</h1>

    <?php if (isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="student_id">Student:</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php foreach ($students as $student): ?>
                <option value="<?php echo $student['id']; ?>">
                    <?php echo htmlspecialchars($student['full_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="course_id">Course:</label>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?php echo $course['id']; ?>">
                    <?php echo htmlspecialchars($course['course_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="grade">Grade:</label>
        <select name="grade" required>
            <option value="">Select Grade</option>
            <option value="A+">A+</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
            <option value="E">E</option>
            <option value="F">F</option>
        </select>

        <button type="submit" class="submit-btn">Assign Grade</button>
    </form>

    <div class="nav-links">
        <a href="view_grades.php">View Grades</a>
    </div>
</div>

</body>
</html>

<?php
session_start();

//Redirect to login if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Redirect to the admin dashboard
header('Location: admin/dashboard.php');
exit();
?>
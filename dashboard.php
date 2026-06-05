<?php
session_start();
if (!isset($_SESSION['role'])) { header("Location: login.php"); exit(); }

if ($_SESSION['role'] == 'admin') {
    header("Location: admin_dashboard.php");
} else {
    header("Location: student_dashboard.php");
}
exit();
?>
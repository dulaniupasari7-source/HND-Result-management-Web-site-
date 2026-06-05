<?php
session_start();

// 1. ඇඩ්මින් කෙනෙක් ලොග් වී ඇත්දැයි පරීක්ෂා කිරීම (ආරක්ෂාව සඳහා)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <title>HND Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root { --blue: #004488; --yellow: #ffcc00; }
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        
        /* Navbar සැලසුම */
        .navbar { background: var(--blue); border-bottom: 5px solid var(--yellow); padding: 15px; }
        
        /* ප්‍රධාන බොත්තම් (Cards) වල සැලසුම */
        .btn-main { 
            background: var(--blue); 
            color: white; 
            width: 220px; 
            height: 130px; 
            margin: 12px; 
            border-radius: 15px; 
            border: none; 
            transition: 0.3s; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            text-decoration: none; 
            font-weight: bold; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        /* බොත්තම මතට මවුසය ගෙන ගිය විට (Hover) වෙනස් වීම */
        .btn-main:hover { 
            background: var(--yellow); 
            color: var(--blue); 
            transform: translateY(-5px); 
            box-shadow: 0 8px 15px rgba(0,0,0,0.2); 
        }
        
        /* කොටස් වෙන් කිරීමේ මාතෘකා */
        .section-header { 
            border-left: 6px solid var(--yellow); 
            padding-left: 15px; 
            margin: 35px 0 20px; 
            color: var(--blue); 
            font-weight: bold; 
        }
        
        .admin-info { color: white; font-size: 0.9rem; }

        /* විශේෂ බොත්තම් (Calculate GPA & Excel) */
        .btn-action {
            min-width: 280px;
            padding: 20px;
            font-size: 1.1rem;
            border-radius: 12px;
            font-weight: bold;
            border: 4px solid var(--yellow);
            transition: 0.3s;
        }
        .btn-action:hover { transform: scale(1.02); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <img src="logo.jpg" height="50" class="me-3" style="background:white; padding:3px; border-radius:5px;" alt="Logo"> 
            HND ADMIN PANEL
        </a>
        <div class="d-flex align-items-center">
            <span class="admin-info me-3"><i class="fas fa-user-shield me-1"></i> Admin: <?php echo $_SESSION['username']; ?></span>
            <a href="logout.php" class="btn btn-danger fw-bold shadow-sm">LOGOUT</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    
    <h4 class="section-header">VIEW DATA </h4>
    <div class="d-flex flex-wrap justify-content-start">
        <a href="view_result.php" class="btn btn-main"><i class="fa-solid fa-list-check fa-2x mb-2"></i> View Result</a>
        <a href="view_student.php" class="btn btn-main"><i class="fa-solid fa-users fa-2x mb-2"></i> View Student</a>
        <a href="view_subject.php" class="btn btn-main"><i class="fa-solid fa-book fa-2x mb-2"></i> View Subject</a>
        <a href="view_student_gpa.php" class="btn btn-main"><i class="fa-solid fa-chart-line fa-2x mb-2"></i> View Student GPA</a>
    </div>

    <h4 class="section-header">DATA FORMS</h4>
    <div class="d-flex flex-wrap justify-content-start">
        <a href="result_form.php" class="btn btn-main"><i class="fa-solid fa-file-signature fa-2x mb-2"></i> Result Form</a>
        <a href="student_form.php" class="btn btn-main"><i class="fa-solid fa-user-plus fa-2x mb-2"></i> Student Form</a>
        <a href="subject_form.php" class="btn btn-main"><i class="fa-solid fa-folder-plus fa-2x mb-2"></i> Subject Form</a>
        <a href="gpa_form.php" class="btn btn-main"><i class="fa-solid fa-calculator fa-2x mb-2"></i> GPA Form</a>
        <a href="admin_form.php" class="btn btn-main"><i class="fa-solid fa-user-shield fa-2x mb-2"></i> Admin Form</a>
    </div>

    <h4 class="section-header">GPA CALCULATIONS & BULK DATA</h4>
    <div class="d-flex flex-wrap gap-4 mt-3">
        <a href="calculate_gpa_trigger.php" class="btn btn-primary btn-action shadow" style="background-color: var(--blue);">
            <i class="fa-solid fa-calculator fa-lg me-2"></i> CALCULATE GPA
        </a>

        <a href="excel_page.php" class="btn btn-success btn-action shadow">
            <i class="fa-solid fa-file-excel fa-lg me-2"></i> ADD EXCEL SHEET
        </a>
    </div>
</div>

<footer class="text-center py-4 text-muted">
    <small>HND Student Management System &copy; 2026</small>
</footer>

</body>
</html>
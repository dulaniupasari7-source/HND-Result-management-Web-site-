<?php
session_start();
include 'db_config.php';

// Security: ඇඩ්මින්වරයෙකුදැයි පරීක්ෂා කිරීම
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$search_query = "";
if (isset($_POST['search'])) {
    $search_query = trim(mysqli_real_escape_string($conn, $_POST['student_id']));
}

// Student ID අනුව සෙවීමට හෝ සියලුම GPA දත්ත පෙන්වීමට SQL Query එක
if (!empty($search_query)) {
    // ඔබගේ වගුවේ නම 'student_gpa' ලෙස භාවිතා කර ඇත
    $sql = "SELECT * FROM student_gpa WHERE student_id LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM student_gpa";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student GPA - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #004488; --accent-yellow: #ffcc00; }
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
        
        /* Header Section */
        .header-section { 
            background-color: var(--primary-blue); 
            color: white; 
            padding: 18px 0; 
            border-bottom: 5px solid var(--accent-yellow); 
            margin-bottom: 40px; 
        }

        /* Table Design */
        .table-container { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        .table thead { background-color: var(--primary-blue); color: white; }
        
        /* Search Box */
        .btn-search { background-color: var(--primary-blue); color: white; border-radius: 0 12px 12px 0; transition: 0.3s; }
        .btn-search:hover { background-color: #003366; color: white; }
        .form-control { border-radius: 12px 0 0 12px; padding: 12px; border: 2px solid #eee; }

        /* කහ පැහැති Back Button එක */
        .btn-back-yellow { 
            background-color: var(--accent-yellow); 
            color: var(--primary-blue); 
            font-weight: 800; 
            border-radius: 12px; 
            padding: 10px 22px; 
            text-decoration: none; 
            font-size: 13px; 
            transition: 0.3s;
            border: none;
        }
        .btn-back-yellow:hover { 
            background-color: #e6b800; 
            transform: scale(1.05);
            color: var(--primary-blue);
        }
    </style>
</head>
<body>

<div class="header-section shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <h3 class="m-0 fw-bold"><i class="fas fa-chart-line me-3"></i>STUDENT GPA INFORMATION</h3>
        <a href="dashboard.php" class="btn-back-yellow shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> BACK TO DASHBOARD
        </a>
    </div>
</div>

<div class="container mb-5">
    <div class="table-container">
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form method="POST" class="input-group shadow-sm">
                    <input type="text" name="student_id" class="form-control shadow-none" placeholder="Enter Student ID to Search..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button class="btn btn-search px-4 fw-bold" type="submit" name="search">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Total Points</th>
                        <th>Total Credits</th>
                        <th>GPA / SGPA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Column names
                            echo "<tr>
                                    <td class='fw-bold text-primary'>{$row['student_id']}</td>
                                    <td>{$row['total_points']}</td>
                                    <td>{$row['total_credits']}</td>
                                    <td><span class='badge bg-success px-3 py-2 fs-6'>".number_format($row['gpa'], 2)."</span></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='p-5 text-muted'>No GPA records found matching your search.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
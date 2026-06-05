<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$search_query = "";
if (isset($_POST['search'])) {
    $search_query = trim(mysqli_real_escape_string($conn, $_POST['student_id']));
}

// ඔබගේ වගුවේ නම 'student' ලෙස සලකා ඇත
if (!empty($search_query)) {
    $sql = "SELECT * FROM student WHERE student_id LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM student";
}

$result = $conn->query($sql);

// Query එකේ ගැටලුවක් ඇත්දැයි පරීක්ෂා කිරීම
if (!$result) {
    die("Database Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .header-section { background-color: #004488; color: white; padding: 15px 0; border-bottom: 5px solid #ffcc00; margin-bottom: 30px; }
        .table-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-back-yellow { background-color: #ffcc00; color: #004488; font-weight: bold; border-radius: 10px; padding: 10px 20px; text-decoration: none; border: 2px solid #ffcc00; display: inline-flex; align-items: center; }
        .btn-search { background-color: #004488; color: white; border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>

<div class="header-section shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <h3 class="m-0"><i class="fas fa-users me-2"></i> STUDENT INFORMATION</h3>
        <a href="dashboard.php" class="btn-back-yellow">
            <i class="fas fa-arrow-left me-2"></i> BACK TO DASHBOARD
        </a>
    </div>
</div>

<div class="container mb-5">
    <div class="table-container">
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form method="POST" class="input-group shadow-sm">
                    <input type="text" name="student_id" class="form-control shadow-none" placeholder="Enter Student ID" value="<?php echo htmlspecialchars($search_query); ?>">
                    <button class="btn btn-search px-4 fw-bold" type="submit" name="search">
                        <i class="fas fa-search me-1"></i> SEARCH
                    </button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered text-center align-middle">
                <thead style="background-color: #004488; color: white;">
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Phone Number</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Column names ඔබේ Database එකට අනුව නිවැරදි කර ඇත
                            echo "<tr>
                                    <td class='fw-bold text-primary'>{$row['student_id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['address']}</td>
                                    <td>{$row['phone_number']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='p-5 text-muted'>No student data found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
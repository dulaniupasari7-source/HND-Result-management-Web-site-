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
    $search_query = trim(mysqli_real_escape_string($conn, $_POST['subject_id']));
}

// Subject ID අනුව සෙවීමට හෝ සියලුම විෂයයන් පෙන්වීමට SQL Query එක
if (!empty($search_query)) {
    // ඔබගේ වගුවේ නම 'subject' ලෙස භාවිතා කර ඇත
    $sql = "SELECT * FROM subject WHERE subject_id LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM subject";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Subjects - HND System</title>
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

        /* ඔබ ඉල්ලූ කහ පැහැති Back Button එක */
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
        <h3 class="m-0 fw-bold"><i class="fas fa-book-open me-3"></i>SUBJECT INFORMATION</h3>
        <a href="dashboard.php" class="btn-back-yellow shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> BACK TO DASHBOARD
        </a>
    </div>
</div>

<div class="container mb-5">
    <div class="table-container">
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form method="POST" class="input-group shadow-sm" style="border-radius: 12px;">
                    <input type="text" name="subject_id" class="form-control shadow-none" placeholder="Search by Subject ID (e.g. IT1101)" value="<?php echo htmlspecialchars($search_query); ?>">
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
                        <th>Subject ID</th>
                        <th>Subject Name</th>
                        <th>Credits</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Column names
                            echo "<tr>
                                    <td class='fw-bold text-primary'>{$row['subject_id']}</td>
                                    <td class='text-start ps-4'>{$row['subject_name']}</td>
                                    <td><span class='badge bg-light text-dark border px-3'>{$row['credit']}</span></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='p-5 text-muted'>No subject records found.</td></tr>";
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
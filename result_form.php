<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

if (isset($_POST['add_result'])) {
    $student_id = trim(mysqli_real_escape_string($conn, $_POST['student_id']));
    $subject_id = trim(mysqli_real_escape_string($conn, $_POST['subject_id']));
    $mark = trim(mysqli_real_escape_string($conn, $_POST['mark']));
    $grade = trim(mysqli_real_escape_string($conn, $_POST['grade']));
    $grade_point = trim(mysqli_real_escape_string($conn, $_POST['grade_point']));
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO result (student_id, subject_id, mark, grade, grade_point, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssds", $student_id, $subject_id, $mark, $grade, $grade_point, $status);
    
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success border-0 shadow-sm fw-bold'><i class='fas fa-check-double me-2'></i> Result Saved Successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger border-0 shadow-sm fw-bold'><i class='fas fa-exclamation-circle me-2'></i> Error! Please check Student ID.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Entry - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #004488; --accent-yellow: #ffcc00; --danger-red: #d9534f; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); font-family: 'Poppins', sans-serif; min-height: 100vh; }
        .header-section { background-color: var(--primary-blue); color: white; padding: 18px 0; border-bottom: 5px solid var(--accent-yellow); margin-bottom: 40px; }
        .form-card { background: rgba(255, 255, 255, 0.95); padding: 45px; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); max-width: 800px; margin: auto; border: 1px solid rgba(255,255,255,0.3); }
        .form-label { font-weight: 600; color: var(--primary-blue); font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control, .form-select { border-radius: 12px; padding: 14px; border: 2px solid #eee; transition: 0.3s; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-blue); box-shadow: none; }
        .btn-submit { background-color: var(--primary-blue); color: white; font-weight: bold; padding: 15px; border-radius: 12px; border: none; transition: 0.3s; flex: 2; }
        .btn-submit:hover { background-color: #003366; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,68,136,0.3); }
        /* රතු පැහැති Clean Button */
        .btn-clean { background-color: var(--danger-red); color: white; font-weight: bold; padding: 15px; border-radius: 12px; border: none; transition: 0.3s; flex: 1; }
        .btn-clean:hover { background-color: #c9302c; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(217,83,79,0.3); }
        .btn-back-yellow { background-color: var(--accent-yellow); color: var(--primary-blue); font-weight: 800; border-radius: 12px; padding: 10px 22px; text-decoration: none; font-size: 13px; transition: 0.3s; border: none; }
        .btn-back-yellow:hover { background-color: #e6b800; transform: scale(1.05); }
    </style>
</head>
<body>

<div class="header-section shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <h3 class="m-0 fw-bold"><i class="fas fa-file-invoice me-3"></i>RESULT ENTRY FORM</h3>
        <a href="dashboard.php" class="btn-back-yellow shadow-sm"><i class="fas fa-arrow-left me-2"></i>BACK TO DASHBOARD</a>
    </div>
</div>

<div class="container mb-5">
    <div class="form-card">
        <?php echo $msg; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Student Registration No</label>
                <input type="text" name="student_id" class="form-control" placeholder="TAN/IT/2324/F/01" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Subject Code</label>
                <input type="text" name="subject_id" class="form-control" placeholder="IT1023" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Marks</label>
                    <input type="text" name="mark" class="form-control" placeholder="0-100" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Grade</label>
                    <input type="text" name="grade" class="form-control" placeholder="A+" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Grade Point (GP)</label>
                    <input type="text" name="grade_point" class="form-control" placeholder="4.00" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Result Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Pass">Pass</option>
                        <option value="Fail">Fail</option>
                        <option value="Absent">Absent</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" name="add_result" class="btn-submit"><i class="fas fa-save me-2"></i>SAVE RESULT</button>
                <button type="reset" class="btn-clean"><i class="fas fa-eraser me-2"></i>CLEAN</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
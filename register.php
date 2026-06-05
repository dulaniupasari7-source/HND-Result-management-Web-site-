<?php
include 'db_config.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']); // ශිෂ්‍ය අංකය (Verification සඳහා)
    $email = mysqli_real_escape_string($conn, $_POST['email']);           // ඊමේල් ලිපිනය
    $username = mysqli_real_escape_string($conn, $_POST['username']);     // ලොග් වීමට ගන්නා නම
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = 'student';

    // 1. මුලින්ම ලබාදුන් Student ID එක student table එකේ තිබේදැයි පරීක්ෂා කිරීම
    $check_student = "SELECT student_id FROM student WHERE student_id = ?";
    $stmt_check = $conn->prepare($check_student);
    $stmt_check->bind_param("s", $student_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // 2. මෙම Username එක හෝ Email එක කලින් භාවිතා කර ඇත්දැයි පරීක්ෂා කිරීම
        $check_user = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt_user = $conn->prepare($check_user);
        $stmt_user->bind_param("ss", $username, $email);
        $stmt_user->execute();
        $res_user = $stmt_user->get_result();

        if ($res_user->num_rows == 0) {
            // 3. සියල්ල නිවැරදි නම් Users වගුවට දත්ත ඇතුළත් කිරීම
            $sql = "INSERT INTO users (username, password, role, full_name, email) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $username, $password, $role, $full_name, $email);

            if ($stmt->execute()) {
                $msg = "<div class='alert alert-success shadow-sm'>Registration Successful! <a href='login.php' class='fw-bold'>Login Now</a></div>";
            } else {
                $msg = "<div class='alert alert-danger shadow-sm'>Error: Registration failed. Please try again.</div>";
            }
        } else {
            $msg = "<div class='alert alert-warning shadow-sm'>Error: Username or Email already registered!</div>";
        }
    } else {
        // Student ID එක student table එකේ නොමැති නම්
        $msg = "<div class='alert alert-danger shadow-sm'>Error: Invalid Student ID. Please check your ID and try again.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #004488; display: flex; align-items: center; justify-content: center; min-height: 100vh; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .card { background: white; padding: 35px; border-radius: 20px; border-top: 8px solid #ffcc00; width: 100%; max-width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .form-control { border-radius: 10px; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; }
        .form-control:focus { border-color: #004488; box-shadow: 0 0 5px rgba(0,68,136,0.2); }
        .btn-register { background: #004488; color: white; border: none; padding: 12px; border-radius: 10px; width: 100%; font-weight: bold; transition: 0.3s; }
        .btn-register:hover { background: #003366; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div class="card shadow-lg">
    <h3 class="text-center fw-bold mb-4" style="color: #004488;">STUDENT SIGN UP</h3>
    
    <?php echo $msg; ?>
    
    <form method="POST">
        <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
        
        <input type="text" name="student_id" class="form-control" placeholder="Valid Student ID (Verification)" required>

        <input type="email" name="email" class="form-control" placeholder="Email Address (For OTP)" required>

        <input type="text" name="username" class="form-control" placeholder="Choose a Username" required>
        
        <input type="password" name="password" class="form-control" placeholder="Create Password" required>
        
        <button type="submit" class="btn btn-register mt-2">REGISTER</button>
        
        <div class="text-center mt-4">
            <span class="text-muted small">Already have an account?</span> 
            <a href="login.php" class="text-decoration-none fw-bold small" style="color: #004488;">Back to Login</a>
        </div>
    </form>
</div>

</body>
</html>
<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['reset_email'])) { 
    header("Location: login.php"); 
    exit(); 
}

$msg = "";
if (isset($_POST['reset_pass'])) {
    $email = trim($_POST['email']);
    $new_pass = $_POST['new_pass'];

    // Session එකේ ඇති Email එක සමඟ සැසඳීම
    if ($email === $_SESSION['reset_email']) {
        // Users වගුවේ මුරපදය යාවත්කාලීන කිරීම (Admin හෝ Student දෙදෙනාටම)
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $new_pass, $email);
        
        if ($stmt->execute()) {
            session_destroy();
            $msg = "<div class='alert alert-success text-center'>Password updated successfully! <br><a href='login.php' class='fw-bold'>Login Now</a></div>";
        } else {
            $msg = "<div class='alert alert-danger'>System Error: Could not update password.</div>";
        }
    } else { 
        $msg = "<div class='alert alert-danger'>Confirmation failed: Email does not match!</div>"; 
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Password - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#004488; height:100vh; display:flex; align-items:center;">
<div class="card p-4 mx-auto shadow" style="width:420px; border-top:8px solid #ffcc00; border-radius:15px; background: white;">
    <h4 class="text-center text-primary fw-bold mb-4">SET NEW PASSWORD</h4>
    <?php echo $msg; ?>
    <form method="POST">
        <input type="email" name="email" class="form-control mb-3" placeholder="Confirm Your Email" required>
        <input type="password" name="new_pass" class="form-control mb-4" placeholder="Enter New Password" required>
        <button class="btn btn-primary w-100 fw-bold py-2" name="reset_pass" type="submit">Update Password</button>
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none small text-muted">Back to Login</a>
        </div>
    </form>
</div>
</body>
</html>
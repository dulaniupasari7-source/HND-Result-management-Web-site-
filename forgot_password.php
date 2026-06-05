<?php
session_start();
include 'db_config.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$msg = "";

if (isset($_POST['send_otp'])) {
    // trim() භාවිතා කර අනවශ්‍ය හිස්තැන් ඉවත් කරමු
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    
    // role එක කුමක් වුවත් email එක තිබේදැයි පරීක්ෂා කිරීම
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $check = $conn->query($sql);

    if ($check->num_rows > 0) {
        $otp = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['temp_otp'] = $otp;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'dulaniupasari7@gmail.com'; 
            $mail->Password = 'zxuf nokh pxnb fivz'; // ඔබේ App Password එක
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('dulaniupasari7@gmail.com', 'HND System');
            $mail->addAddress($email);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body = "Your Verification OTP is: <b>$otp</b>";
            $mail->isHTML(true);
            $mail->send();

            $msg = "<div class='alert alert-success'>OTP sent successfully to $email</div>";
        } catch (Exception $e) { 
            $msg = "<div class='alert alert-danger'>Mail Error: Please check internet or App Password.</div>"; 
        }
    } else { 
        $msg = "<div class='alert alert-danger'>The email '$email' is not registered in our system!</div>"; 
    }
}

if (isset($_POST['verify_otp'])) {
    if (isset($_SESSION['temp_otp']) && $_POST['otp'] == $_SESSION['temp_otp']) {
        header("Location: reset_password.php");
        exit();
    } else { 
        $msg = "<div class='alert alert-danger'>Invalid OTP code!</div>"; 
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #004488; height: 100vh; display: flex; align-items: center; }
        .card { border-top: 8px solid #ffcc00; border-radius: 15px; }
    </style>
</head>
<body>
<div class="card p-4 mx-auto shadow" style="width:420px;">
    <h4 class="text-center text-primary fw-bold mb-4">RESET PASSWORD (ADMIN/STUDENT)</h4>
    <?php echo $msg; ?>
    <form method="POST">
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Enter Registered Email" required>
            <button class="btn btn-primary fw-bold" name="send_otp" type="submit">Sent OTP</button>
        </div>
        <div class="input-group mb-4">
            <input type="text" name="otp" class="form-control" placeholder="Enter 6-Digit OTP">
            <button class="btn btn-success fw-bold" name="verify_otp" type="submit">Verify</button>
        </div>
        <a href="login.php" class="btn btn-secondary w-100 fw-bold">Back to Login</a>
    </form>
</div>
</body>
</html>
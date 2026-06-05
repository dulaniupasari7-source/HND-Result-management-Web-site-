<?php
session_start();
include 'db_config.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['full_name'] = $row['full_name'];
        header("Location: dashboard.php"); // පාලන පිටුවට යවයි
        exit();
    } else { $error = "Username හෝ Password වැරදියි!"; }
}
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <title>HND System Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #004488; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; padding: 40px; border-radius: 20px; border-top: 10px solid #ffcc00; width: 380px; text-align: center; }
        .btn-login { background: #004488; color: white; width: 100%; font-weight: bold; padding: 12px; }
        .btn-login:hover { background: #ffcc00; color: #004488; }
    </style>
</head>
<body>
    <div class="login-card shadow-lg">
        <img src="logo.jpg" height="100" class="mb-3">
        <h4 class="fw-bold mb-4" style="color:#004488;">HND SYSTEM LOGIN</h4>
        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
            <button type="submit" class="btn btn-login">LOGIN NOW</button>
        </form>
        <div class="mt-3">
            <span>Don't have an account? <a href="register.php" class="fw-bold text-decoration-none">Sign Up</a></span>
        </div>
        <div class="mt-2">
          <a href="forgot_password.php" class="text-danger fw-bold text-decoration-none small">Forgot Password?</a>
        </div>
    </div>
</body>
</html>
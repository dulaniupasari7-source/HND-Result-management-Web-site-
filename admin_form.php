<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = 'admin';

    $sql = "INSERT INTO users (username, password, role, full_name, email) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $username, $password, $role, $full_name, $email);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success border-0 shadow-sm fw-bold'>New Admin Registered Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger border-0 shadow-sm fw-bold'>Error: Registration Failed.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #004488; --accent-yellow: #ffcc00; --danger-red: #d9534f; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); font-family: 'Poppins', sans-serif; min-height: 100vh; }
        .header-section { background-color: var(--primary-blue); color: white; padding: 18px 0; border-bottom: 5px solid var(--accent-yellow); margin-bottom: 40px; }
        .form-card { background: rgba(255, 255, 255, 0.95); padding: 45px; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); max-width: 800px; margin: auto; }
        .form-label { font-weight: 600; color: var(--primary-blue); font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control { border-radius: 12px; padding: 14px; border: 2px solid #eee; transition: 0.3s; padding-right: 50px; } /* Padding for icon */
        
        .password-field { position: relative; }
        .eye-icon { 
            position: absolute; 
            right: 25px; /* ඔබ ඉල්ලූ පරිදි තව මදක් ඇතුළට */
            top: 45px; 
            cursor: pointer; 
            color: #6c757d; 
            font-size: 18px;
            z-index: 10;
        }

        .btn-submit { background-color: var(--primary-blue); color: white; font-weight: bold; padding: 15px; border-radius: 12px; border: none; flex: 2; }
        .btn-clean { background-color: var(--danger-red); color: white; font-weight: bold; padding: 15px; border-radius: 12px; border: none; flex: 1; }
        .btn-back-yellow { background-color: var(--accent-yellow); color: var(--primary-blue); font-weight: 800; border-radius: 12px; padding: 10px 22px; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="header-section shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <h3 class="m-0 fw-bold"><i class="fas fa-user-shield me-3"></i>ADMIN REGISTRATION</h3>
        <a href="dashboard.php" class="btn-back-yellow shadow-sm"><i class="fas fa-arrow-left me-2"></i>BACK TO DASHBOARD</a>
    </div>
</div>

<div class="container mb-5">
    <div class="form-card">
        <?php echo $message; ?>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Admin Username" required>
                </div>
                <div class="col-md-6 mb-4 password-field">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-eye-slash eye-icon" id="togglePassword"></i>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Enter Admin's Full Name" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn-submit shadow-sm"><i class="fas fa-user-plus me-2"></i>REGISTER ADMIN</button>
                <button type="reset" class="btn-clean shadow-sm"><i class="fas fa-eraser me-2"></i>CLEAN</button>
            </div>
        </form>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // අයිකනය මාරු කිරීම (Eye <-> Eye-slash)
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
<?php
session_start();
// Security Check: Redirect if not logged in as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Import Center - HND System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root { 
            --hnd-blue: #004488; 
            --hnd-yellow: #ffcc00; 
            --hnd-red: #d90429; 
        }
        
        body {
            background: linear-gradient(135deg, var(--hnd-blue) 0%, #002244 100%);
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0;
            padding: 40px 0;
        }

        .card {
            border: none; 
            border-radius: 20px; 
            border-top: 6px solid var(--hnd-yellow);
            box-shadow: 0 15px 45px rgba(0,0,0,0.6); 
            width: 100%; 
            max-width: 480px;
        }

        .card-header i { 
            font-size: 45px; 
            color: #1d6f42; 
            margin-bottom: 10px; 
        }
        
        .upload-section { 
            margin-bottom: 15px; 
            padding: 15px; 
            border: 1px dashed #ccc; 
            border-radius: 15px; 
            transition: 0.3s; 
            background: #ffffff;
        }

        .upload-section:hover { 
            background: #fdfdfd; 
            border-color: var(--hnd-blue); 
            transform: scale(1.02); 
        }
        
        .section-title { 
            font-size: 0.9rem; 
            font-weight: 800; 
            color: #444; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
        }

        .btn-upload { 
            background: white; 
            color: var(--hnd-blue); 
            border: 2px solid var(--hnd-blue);
            font-weight: 600; 
            padding: 10px; 
            border-radius: 10px; 
            width: 100%;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            transition: 0.3s;
            margin-bottom: 10px;
        }

        .btn-upload:hover { 
            background: var(--hnd-blue); 
            color: white; 
        }
        
        .btn-google {
            background: #fff; 
            color: #4285F4; 
            border: 2px solid #4285F4;
            font-size: 0.85rem; 
            font-weight: bold; 
            width: 100%; 
            border-radius: 10px;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 8px;
        }

        .btn-google:hover { 
            background: #4285F4; 
            color: white; 
        }
        
        .btn-back {
            background: var(--hnd-red); 
            color: white; 
            border: none; 
            padding: 15px;
            font-weight: bold; 
            border-radius: 12px; 
            transition: 0.3s; 
            box-shadow: 0 5px 15px rgba(217, 4, 41, 0.4); 
            text-transform: uppercase;
            width: 100%;
            display: block;
            text-align: center;
            text-decoration: none;
        }

        .btn-back:hover { 
            background: #b90422; 
            transform: translateY(-2px); 
            color: white; 
        }
        
        input[type="file"] { display: none; }
        .hidden-form { display: none; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card p-3 shadow-lg">
        <div class="card-header text-center bg-white border-0">
            <i class="fas fa-file-excel"></i>
            <h4 class="text-primary fw-bold mb-1">Data Import Center</h4>
            <p class="text-muted small">Upload CSV/Excel to MySQL Database</p>
        </div>
        
        <div class="card-body p-2">

            <div class="upload-section text-center">
                <p class="section-title mb-2">Student Information</p>
                <button class="btn btn-upload" onclick="document.getElementById('file_student').click()">
                    <i class="fas fa-user-graduate me-2"></i> Local Excel File
                </button>
                <button class="btn btn-google" onclick="promptGoogleSheet('student')">
                    <i class="fab fa-google-drive me-2"></i> Google Sheet Link
                </button>
                <form action="imp_student.php" method="POST" enctype="multipart/form-data" class="hidden-form">
                    <input type="file" id="file_student" name="excel_file" onchange="this.form.submit()" accept=".csv, .xlsx, .xls">
                </form>
            </div>
            
            <div class="upload-section text-center">
                <p class="section-title mb-2">Exam Results</p>
                <button class="btn btn-upload" onclick="document.getElementById('file_result').click()">
                    <i class="fas fa-upload me-2"></i> Local Excel File
                </button>
                <button class="btn btn-google" onclick="promptGoogleSheet('result')">
                    <i class="fab fa-google-drive me-2"></i> Google Sheet Link
                </button>
                <form action="imp_result.php" method="POST" enctype="multipart/form-data" class="hidden-form">
                    <input type="file" id="file_result" name="excel_file" onchange="this.form.submit()" accept=".csv, .xlsx, .xls">
                </form>
            </div>

            <div class="upload-section text-center">
                <p class="section-title mb-2">Student GPA</p>
                <button class="btn btn-upload" onclick="document.getElementById('file_gpa').click()">
                    <i class="fas fa-graduation-cap me-2"></i> Local Excel File
                </button>
                <button class="btn btn-google" onclick="promptGoogleSheet('gpa')">
                    <i class="fab fa-google-drive me-2"></i> Google Sheet Link
                </button>
                <form action="imp_gpa.php" method="POST" enctype="multipart/form-data" class="hidden-form">
                    <input type="file" id="file_gpa" name="excel_file" onchange="this.form.submit()" accept=".csv, .xlsx, .xls">
                </form>
            </div>

            <div class="upload-section text-center">
                <p class="section-title mb-2">Subject Details</p>
                <button class="btn btn-upload" onclick="document.getElementById('file_subject').click()">
                    <i class="fas fa-book me-2"></i> Local Excel File
                </button>
                <button class="btn btn-google" onclick="promptGoogleSheet('subject')">
                    <i class="fab fa-google-drive me-2"></i> Google Sheet Link
                </button>
                <form action="imp_subject.php" method="POST" enctype="multipart/form-data" class="hidden-form">
                    <input type="file" id="file_subject" name="excel_file" onchange="this.form.submit()" accept=".csv, .xlsx, .xls">
                </form>
            </div>

            <div class="upload-section text-center">
                <p class="section-title mb-2">Admin & User Data</p>
                <button class="btn btn-upload" onclick="document.getElementById('file_admin').click()">
                    <i class="fas fa-user-shield me-2"></i> Local Excel File
                </button>
                <form action="imp_admin.php" method="POST" enctype="multipart/form-data" class="hidden-form">
                    <input type="file" id="file_admin" name="excel_file" onchange="this.form.submit()" accept=".csv, .xlsx, .xls">
                </form>
            </div>

            <a href="dashboard.php" class="btn btn-back mt-3">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
            
            <div class="text-center mt-3">
                <small class="text-muted">© 2026 HND Student Management System</small>
            </div>
        </div>
    </div>
</div>

<script>
    function promptGoogleSheet(type) {
        let url = prompt("Please enter your Public Google Sheet URL for " + type + " data:");
        if (url && url.startsWith("https://")) {
            window.location.href = "import_google.php?type=" + type + "&url=" + encodeURIComponent(url);
        } else if (url) {
            alert("Invalid URL! Please provide a valid Google Sheet link.");
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
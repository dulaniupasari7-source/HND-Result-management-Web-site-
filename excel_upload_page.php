<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <title>Excel Data Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #004488; color: white; display: flex; align-items: center; min-height: 100vh; }
        .card { background: white; color: #333; border-radius: 20px; padding: 40px; border-top: 10px solid #ffcc00; }
        .btn-excel-sub { width: 100%; margin: 10px 0; padding: 15px; font-weight: bold; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container text-center">
        <div class="card shadow-lg mx-auto" style="max-width: 500px;">
            <h2 class="mb-4 text-primary">Excel Data Import</h2>
            <p class="text-muted">කරුණාකර අදාළ වගුව තෝරන්න</p>
            
            <a href="import_result.php" class="btn btn-outline-primary btn-excel-sub">Result Excel Sheet</a>
            <a href="import_gpa.php" class="btn btn-outline-primary btn-excel-sub">Student GPA Excel Sheet</a>
            <a href="import_admin.php" class="btn btn-outline-primary btn-excel-sub">Admin Excel Sheet</a>
            <a href="import_subject.php" class="btn btn-outline-primary btn-excel-sub">Subject Excel Sheet</a>
            
            <hr>
            <a href="dashboard.php" class="btn btn-secondary w-100">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
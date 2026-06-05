<?php
session_start();
include 'db_config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .header { background: #004488; color: white; padding: 15px; border-bottom: 5px solid #ffcc00; }
    </style>
</head>
<body>
<div class="header d-flex justify-content-between px-5 shadow">
    <h4><i class="fa-solid fa-graduation-cap"></i> STUDENT DASHBOARD</h4>
    <span>Welcome, <?php echo $_SESSION['full_name']; ?> | <a href="logout.php" class="text-warning fw-bold">Logout</a></span>
</div>

<div class="container mt-5">
    <div class="card p-4 shadow-sm mx-auto" style="max-width: 700px; border-top: 5px solid #004488;">
        <h5 class="text-primary fw-bold mb-4">View My Exam Results</h5>
        <div class="input-group mb-4">
            <input type="text" id="stuId" class="form-control" placeholder="Enter Your Student ID">
            <button class="btn btn-primary px-4 fw-bold" onclick="showData()">SHOW</button>
        </div>

        <div id="resDisplay" style="display:none;">
            <table class="table table-bordered table-hover">
                <thead class="table-dark"><tr><th>Subject ID</th><th>Marks</th><th>Grade</th><th>GPA</th><th>Status</th></tr></thead>
                <tbody id="resBody"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
function showData() {
    let id = document.getElementById('stuId').value;
    fetch('get_json.php?id=' + id)
    .then(r => r.json())
    .then(data => {
        let body = document.getElementById('resBody');
        body.innerHTML = "";
        if(data.length > 0) {
            document.getElementById('resDisplay').style.display = "block";
            data.forEach(r => {
                body.innerHTML += `<tr><td>${r.subject_id}</td><td>${r.mark}</td><td><span class="badge bg-warning text-dark">${r.grade}</span></td><td>${r.grade_point}</td><td class="fw-bold">${r.status}</td></tr>`;
            });
        } else { alert("දත්ත හමු නොවීය!"); }
    });
}
</script>
</body>
</html>
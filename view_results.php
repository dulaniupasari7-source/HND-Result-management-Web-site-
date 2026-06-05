<?php include 'db_config.php'; session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-bar { background: #004488; color: white; padding: 20px; border-bottom: 5px solid #ffcc00; }
        .search-box { background: white; padding: 25px; border-radius: 15px; border-top: 5px solid #ffcc00; margin-top: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        #singleResult { display: none; background: #fff9db; padding: 20px; border: 2px solid #ffcc00; border-radius: 10px; margin-top: 20px; }
    </style>
</head>
<body class="bg-light">
<div class="header-bar d-flex justify-content-between align-items-center px-5 shadow">
    <h3><img src="logo.png" height="40" style="background:white;"> VIEW STUDENT RESULTS</h3>
    <a href="dashboard.php" class="btn btn-warning fw-bold">BACK TO DASHBOARD</a>
</div>

<div class="container">
    <div class="search-box">
        <h5 class="text-primary mb-3">ශිෂ්‍ය අංකය මගින් සොයන්න</h5>
        <div class="input-group">
            <input type="text" id="stuId" class="form-control form-control-lg" placeholder="උදා: TAN/IT/23/45">
            <button class="btn btn-primary px-5" onclick="searchData()">SEARCH</button>
        </div>
    </div>

    <div id="singleResult" class="shadow-sm">
        <h5 class="text-dark fw-bold mb-3">සොයාගත් දත්තය:</h5>
        <table class="table table-bordered bg-white">
            <thead class="table-dark"><tr><th>Student ID</th><th>Subject ID</th><th>Mark</th><th>Grade</th><th>GP</th><th>Status</th></tr></thead>
            <tbody id="resBody"></tbody>
        </table>
    </div>

    <h4 class="mt-5 text-primary fw-bold">සියලුම ප්‍රතිඵල ලේඛනය</h4>
    <div class="table-responsive bg-white shadow p-3 rounded">
        <table class="table table-striped">
            <thead style="background:#004488; color:white;">
                <tr><th>Student ID</th><th>Subject ID</th><th>Mark</th><th>Grade</th><th>GP</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php
                $q = $conn->query("SELECT * FROM result ORDER BY result_id DESC");
                while($r = $q->fetch_assoc()) {
                    echo "<tr><td>{$r['student_id']}</td><td>{$r['subject_id']}</td><td>{$r['mark']}</td><td>{$r['grade']}</td><td>{$r['grade_point']}</td><td>{$r['status']}</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function searchData() {
    let id = document.getElementById('stuId').value;
    if(!id) return alert("අංකයක් ඇතුළත් කරන්න");
    fetch('get_json.php?id=' + id)
    .then(res => res.json())
    .then(data => {
        let body = document.getElementById('resBody');
        body.innerHTML = "";
        if(data.length > 0) {
            document.getElementById('singleResult').style.display = "block";
            data.forEach(r => { body.innerHTML += `<tr><td>${r.student_id}</td><td>${r.subject_id}</td><td>${r.mark}</td><td>${r.grade}</td><td>${r.grade_point}</td><td>${r.status}</td></tr>`; });
        } else { alert("දත්ත හමු නොවීය!"); }
    });
}
</script>
</body>
</html>
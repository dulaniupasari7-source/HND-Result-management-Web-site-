
<?php
session_start();
include 'db_config.php';

$results_data = [];
$subjects = [];
$student_id = "";
$overall_gpa = "0.00";

if (isset($_POST['show_results'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);

    // 1. ශිෂ්‍යයාට අදාළ සියලුම ප්‍රතිඵල ලබා ගැනීම
    $sql_results = "SELECT * FROM result WHERE student_id = '$student_id'";
    $res = $conn->query($sql_results);
    
    while($row = $res->fetch_assoc()){
        $results_data[] = $row;
        // විෂය කේතයන් පමණක් වෙනම Array එකකට එකතු කිරීම
        $subjects[] = $row['subject_id']; 
    }

    // 2. ශිෂ්‍යයාගේ SGPA/GPA අගය student_gpa වගුවෙන් ලබා ගැනීම
    $sql_gpa = "SELECT gpa FROM student_gpa WHERE student_id = '$student_id'";
    $gpa_res = $conn->query($sql_gpa);
    if ($gpa_res->num_rows > 0) {
        $overall_gpa = $gpa_res->fetch_assoc()['gpa'];
    }
}
?>

<!DOCTYPE html>
<html lang="si">
<head>
    <title>Student Result Sheet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .result-table { font-size: 13px; text-align: center; vertical-align: middle; }
        .table-header { background-color: #f8f9fa; font-weight: bold; }
        /* විෂය නාමයන් සිරස් අතට හැරවීම (Image එකේ ඇති පරිදි) */
        .vertical-text { 
            writing-mode: vertical-rl; 
            transform: rotate(180deg); 
            padding: 10px;
            white-space: nowrap;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h4 class="text-center fw-bold mb-4">Higher National Diploma in Information Technology - Result Sheet</h4>
    
    <form method="POST" class="input-group mb-4 mx-auto" style="max-width: 500px;">
        <input type="text" name="student_id" class="form-control" placeholder="Enter Index Number" value="<?php echo $student_id; ?>" required>
        <button name="show_results" class="btn btn-primary">SHOW RESULTS</button>
    </form>

    <?php if (!empty($results_data)): ?>
    <div class="table-responsive">
        <table class="table table-bordered result-table">
            <thead>
                <tr class="table-header">
                    <th rowspan="2">INDEX NUMBER</th>
                    <?php foreach($results_data as $data): ?>
                        <th class="vertical-text"><?php echo $data['subject_id']; ?></th>
                    <?php endforeach; ?>
                    <th rowspan="2">SGPA / GPA</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold"><?php echo $student_id; ?></td>
                    
                    <?php foreach($results_data as $data): ?>
                        <td>
                            <div class="fw-bold"><?php echo $data['grade']; ?></div>
                            <small class="text-muted"><?php echo $data['mark']; ?></small>
                        </td>
                    <?php endforeach; ?>

                    <td class="fw-bold text-primary"><?php echo number_format($overall_gpa, 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php elseif(isset($_POST['show_results'])): ?>
        <div class="alert alert-warning text-center">No records found for this ID.</div>
    <?php endif; ?>
</div>

</body>
</html>
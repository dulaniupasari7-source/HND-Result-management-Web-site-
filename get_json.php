<?php
include 'db_config.php';
$id = $_GET['id'];
$sql = "SELECT * FROM result WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while($row = $res->fetch_assoc()) { $data[] = $row; }
echo json_encode($data);
?>
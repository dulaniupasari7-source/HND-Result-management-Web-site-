<?php
include 'db_config.php';
$id = $_GET['id'];

$sql = "SELECT * FROM result WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

$data = array();
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data); // JSON ලෙස දත්ත පිට කරයි
?>
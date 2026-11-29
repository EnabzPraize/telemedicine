<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$appointment_id = $data['appointment_id'];

$get = $conn->query("SELECT MAX(queue_no) as max_queue FROM appointments");
$row = $get->fetch_assoc();

$queue_no = $row['max_queue'] + 1;

$stmt = $conn->prepare("
UPDATE appointments 
SET queue_no=?, consultation_status='queued'
WHERE id=?
");

$stmt->bind_param("ii", $queue_no, $appointment_id);
$stmt->execute();

echo json_encode([
    "status" => "success",
    "queue_no" => $queue_no
]);
?>
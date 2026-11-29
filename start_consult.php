<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$doctor = $data['doctor_name'];
$notes = $data['notes'];

$stmt = $conn->prepare("
UPDATE appointments
SET 
doctor_name=?,
consultation_notes=?,
consultation_status='active'
WHERE id=?
");

$stmt->bind_param("ssi", $doctor, $notes, $id);
$stmt->execute();

echo json_encode(["status" => "success"]);
?>
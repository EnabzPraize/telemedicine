<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$fullname = $data['fullname'];
$age = $data['age'];
$dept = $data['department'];
$symptoms = $data['symptoms'];

$stmt = $conn->prepare("INSERT INTO users (fullname, age) VALUES (?, ?)");
$stmt->bind_param("si", $fullname, $age);
$stmt->execute();
$user_id = $stmt->insert_id;

$stmt2 = $conn->prepare("INSERT INTO appointments (user_id, department, symptoms) VALUES (?, ?, ?)");
$stmt2->bind_param("iss", $user_id, $dept, $symptoms);
$stmt2->execute();

echo json_encode(["status" => "success"]);
?>
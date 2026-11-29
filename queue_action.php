<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$action = $data['action'];
$id = $data['id'];

if ($action == "start") {

    $stmt = $conn->prepare("
    UPDATE appointments 
    SET consult_status='active', status='in_consult'
    WHERE id=?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo json_encode(["status" => "started"]);
}

if ($action == "complete") {

    $stmt = $conn->prepare("
    UPDATE appointments 
    SET consult_status='completed', status='done'
    WHERE id=?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo json_encode(["status" => "completed"]);
}
?>
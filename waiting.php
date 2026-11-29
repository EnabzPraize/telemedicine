<?php
include "db.php";

$result = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE status='waiting'");

$row = $result->fetch_assoc();

echo json_encode($row);
?>
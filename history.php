<?php
include "db.php";

$result = $conn->query("
SELECT a.id, u.fullname, a.department, a.symptoms, a.status, a.created_at
FROM appointments a
ORDER BY a.id DESC
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
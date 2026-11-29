<?php
include "db.php";

$result = $conn->query("
SELECT 
a.id,
u.fullname,
u.age,
a.department,
a.doctor_name,
a.consultation_notes,
a.consultation_status
FROM appointments a
WHERE a.consultation_status='active'
ORDER BY a.id DESC
");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>
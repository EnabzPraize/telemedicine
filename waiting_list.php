<?php
include "db.php";

$result = $conn->query("
SELECT 
a.id,
u.fullname,
a.department,
a.queue_no,
a.consultation_status
FROM appointments a
WHERE a.consultation_status='waiting'
OR a.consultation_status='queued'
ORDER BY a.queue_no ASC
");

$data = [];

while($row = $result->fetch_assoc()){

    $data[] = $row;

}

echo json_encode($data);
?>
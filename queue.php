<?php
include "db.php";

$result = $conn->query("
SELECT 
a.id,
a.queue_no,
u.fullname,
u.age,
a.user_id,
a.department,
a.symptoms,
a.consult_status,
a.created_at
FROM appointments a
JOIN users u ON a.user_id = u.id
ORDER BY a.id DESC
");

$data = [];

$count = 1;

while($row = $result->fetch_assoc()) {

    if ($row['queue_no'] == 0) {

        $update = $conn->prepare("
        UPDATE appointments 
        SET queue_no=? 
        WHERE id=?
        ");

        $update->bind_param("ii", $count, $row['id']);
        $update->execute();

        $row['queue_no'] = $count;
    }

    $data[] = $row;
    $count++;
}

echo json_encode($data);
?>
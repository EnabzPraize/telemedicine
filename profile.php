<?php
include "db.php";

$result = $conn->query("
SELECT fullname, age FROM users ORDER BY id DESC LIMIT 1
");

echo json_encode($result->fetch_assoc());
?>
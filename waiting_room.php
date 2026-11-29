<?php
session_start();
include "db.php";

$user_id = $_SESSION['patient_id'];

$query = mysqli_query($conn, "SELECT * FROM appointments 
WHERE user_id='$user_id' 
ORDER BY id DESC LIMIT 1");

if(mysqli_num_rows($query) > 0){

    $row = mysqli_fetch_assoc($query);

    echo "
    <h4>Queue Number: ".$row['queue_no']."</h4>

    <p>
        Department: ".$row['department']."
    </p>

    <p>
        Status: ".$row['consult_status']."
    </p>

    <p>
        Appointment Date: ".$row['created_at']."
    </p>
    ";

}else{

    echo "No active appointment.";
}
?>
<?php
session_start();
include "db.php";

if(isset($_POST['department']) && isset($_POST['symptoms'])){

    $user_id = $_SESSION['patient_id'];

    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $symptoms = mysqli_real_escape_string($conn, $_POST['symptoms']);

    $status = "pending";
    $consult_status = "waiting";

    $queueQuery = mysqli_query($conn, "SELECT queue_no FROM appointments WHERE status='pending'");
    $queueData = mysqli_num_rows($queueQuery);

    $queue_no = intval($queueData) + 1;

$insert = mysqli_query($conn, "INSERT INTO appointments(user_id,department,symptoms,status,queue_no,consult_status) VALUES('$user_id','$department','$symptoms','$status','$queue_no','$consult_status')");

    if($insert){

        echo "
        <div class='alert alert-success'>
            Appointment Booked Successfully.<br>
            Your Queue Number is <strong>$queue_no</strong>
        </div>
        ";

    }else{

        echo "
        <div class='alert alert-danger'>
            Failed to book appointment.
        </div>
        ";
    }

}
?>
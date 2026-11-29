<?php session_start();

include "db.php";

$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];

$query = mysqli_query($conn,"
SELECT * FROM patients
WHERE email='$email'
");

if(mysqli_num_rows($query) == 0){
    echo "Invalid email or password";
    exit;
}

$row = mysqli_fetch_assoc($query);

if($row['password'] == $password && $row['email'] != 'admin@sparklyn.com.ng'){

    $_SESSION['patient_id'] = $row['id'];
    $_SESSION['patient_name'] = $row['fullname'];

    echo "patient-success";

}
else if($row['email'] === $email && $row['email'] == 'admin@sparklyn.com.ng'){

    $_SESSION['doctor_id'] = $row['id'];
    $_SESSION['patient_name'] = $row['fullname'];

    echo "doctor-success";

}
else{
    echo "Invalid email or password";
}
?>
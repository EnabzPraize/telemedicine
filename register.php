<?php include "db.php";
$fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$gender = mysqli_real_escape_string($conn,$_POST['gender']);
$dob = mysqli_real_escape_string($conn,$_POST['dob']);
$marital_status = mysqli_real_escape_string($conn,$_POST['marital_status']);
$blood_group = mysqli_real_escape_string($conn,$_POST['blood_group']);
$genotype = mysqli_real_escape_string($conn,$_POST['genotype']);
$height = mysqli_real_escape_string($conn,$_POST['height']);
$weight = mysqli_real_escape_string($conn,$_POST['weight']);
$address = mysqli_real_escape_string($conn,$_POST['address']);
$allergies = mysqli_real_escape_string($conn,$_POST['allergies']);
$medical_condition = mysqli_real_escape_string($conn,$_POST['medical_condition']);
$password = $_POST['password'];

$imageName = "";

if(isset($_FILES['photo']) && $_FILES['photo']['name']!=""){

    $folder = "uploads/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $imageName = time()."_".$_FILES['photo']['name'];

    $tmpName = $_FILES['photo']['tmp_name'];

    move_uploaded_file($tmpName,$folder.$imageName);
}

if(empty($fullname) || empty($phone) || empty($email) || empty($password)){
    echo "Required fields are missing";
    exit;
}

$check = mysqli_query($conn,"SELECT * FROM patients WHERE email='$email'");

if(mysqli_num_rows($check) > 0){
    echo "Email already exists";
    exit;
}

$hashed = $password;

$query = mysqli_query($conn,"INSERT INTO patients(fullname,phone,email,gender,dob,marital_status,blood_group,genotype,height,weight,address,allergies,medical_condition,photo,password) VALUES('$fullname','$phone','$email','$gender','$dob','$marital_status','$blood_group','$genotype','$height','$weight','$address','$allergies','$medical_condition','$imageName','$hashed')");

if($query){
    echo "success";
}else{
    echo "Registration failed";
}
?>
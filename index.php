<?php session_start();
include "db.php";

if(isset($_SESSION['patient_id'])){
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Portal - Telemedicine</title>

<link rel="stylesheet" href="../telemedicine/bootstrap/css/bootstrap.min.css">
<script src="../telemedicine/bootstrap/js/jquery.min.js"></script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(-45deg,#1e88e5,#8e24aa,#00acc1,#43a047);
    background-size:400% 400%;
    animation:gradientBG 12s ease infinite;
    overflow-x:hidden;
}

@keyframes gradientBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

header{
    width:100%;
    padding:18px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
    color:white;
    background:rgba(0,0,0,0.25);
    backdrop-filter:blur(10px);
    box-shadow:0 4px 20px rgba(0,0,0,0.2);
}

.auth-container{
    width:100%;
    min-height:90vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.auth-card{
    width:450px;
    max-width:95%;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:20px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    color:white;
}

.register-card{
    width:900px;
}

.auth-title{
    text-align:center;
    margin-bottom:25px;
    font-size:28px;
    font-weight:bold;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
}

.form-control{
    width:100%;
    padding:13px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.2);
    color:white;
    font-size:15px;
}

.form-control option{
    color:black;
}

.form-control::placeholder{
    color:#eee;
}

textarea.form-control{
    resize:none;
}

.btn-main{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#1e88e5,#8e24aa);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn-main:hover{
    transform:translateY(-2px);
}

.switch-text{
    text-align:center;
    margin-top:15px;
}

.switch-text a{
    color:white;
    font-weight:bold;
    text-decoration:none;
}

.hidden{
    display:none;
}

/* DIALOG */
.dialog-box{
    position:fixed;
    top:20px;
    right:20px;
    min-width:300px;
    max-width:400px;
    padding:18px;
    border-radius:12px;
    color:white;
    z-index:9999;
    display:none;
    animation:slideIn 0.4s ease;
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

.success{
    background:#2e7d32;
}

.error{
    background:#c62828;
}

.info{
    background:#1565c0;
}

@keyframes slideIn{
    from{
        opacity:0;
        transform:translateX(100%);
    }
    to{
        opacity:1;
        transform:translateX(0);
    }
}

/* LOADER */
.loader{
    display:none;
    width:25px;
    height:25px;
    border:3px solid #fff;
    border-top:3px solid transparent;
    border-radius:50%;
    margin:auto;
    animation:spin 1s linear infinite;
}

@keyframes spin{
    100%{
        transform:rotate(360deg);
    }
}

/* IMAGE */
.upload-box{
    text-align:center;
}

.upload-btn{
    display:inline-block;
    padding:12px 18px;
    background:linear-gradient(90deg,#1e88e5,#8e24aa);
    color:white;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    margin-bottom:15px;
}

#photo{
    display:none;
}

.image-preview{
    width:140px;
    height:140px;
    margin:auto;
    border-radius:50%;
    overflow:hidden;
    border:4px solid rgba(255,255,255,0.3);
}

.image-preview img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.section-title{
    margin:20px 0 15px;
    color:white;
    font-weight:bold;
    border-bottom:1px solid rgba(255,255,255,0.2);
    padding-bottom:8px;
}

@media(max-width:768px){

    .register-card{
        width:100%;
    }

    .auth-card{
        padding:25px;
    }
}
</style>
</head>

<body>

<header>
MEDICAL CONSULTATION AND PRESCRIPTION SERVICES SYSTEM
</header>

<div id="dialog" class="dialog-box"></div>

<div class="auth-container">

<!-- LOGIN -->
<div class="auth-card" id="loginBox">

<div class="auth-title">
Patient Login
</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" id="login_email" class="form-control" placeholder="Enter email">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" id="login_password" class="form-control" placeholder="Enter password">
</div>

<button class="btn-main" onclick="loginUser()">
<span id="loginText">Login</span>
<div class="loader" id="loginLoader"></div>
</button>

<div class="switch-text">
Don't have an account?
<a href="#" onclick="showRegister()">Create Account</a>
</div>

</div>

<!-- REGISTER -->
<div class="auth-card register-card hidden" id="registerBox">

<div class="auth-title">
Patient Registration
</div>

<h4 class="section-title">
<span class="glyphicon glyphicon-user"></span>
Personal Information
</h4>

<div class="row">

<div class="col-md-12">

<div class="form-group">

<div class="upload-box">

<label for="photo" class="upload-btn">
<span class="glyphicon glyphicon-camera"></span>
Choose Profile Picture
</label>

<input type="file" id="photo" accept="image/*" onchange="previewImage(event)">

<div class="image-preview">
<img id="preview" src="../telemedicine/image/blank_photo.png">
</div>

</div>

</div>

</div>

<div class="col-md-6">
<div class="form-group">
<label>Full Name</label>
<input type="text" id="fullname" class="form-control" placeholder="Enter full name">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Phone Number</label>
<input type="text" id="phone" class="form-control" placeholder="Enter phone number">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Email Address</label>
<input type="email" id="email" class="form-control" placeholder="Enter email">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Gender</label>

<select id="gender" class="form-control">
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
</select>

</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Date of Birth</label>
<input type="date" id="dob" class="form-control">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Marital Status</label>

<select id="marital_status" class="form-control">
<option value="">Select Status</option>
<option>Single</option>
<option>Married</option>
<option>Divorced</option>
<option>Widowed</option>
</select>

</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Blood Group</label>

<select id="blood_group" class="form-control">
<option value="">Select Blood Group</option>
<option>O+</option>
<option>O-</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>
</select>

</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Genotype</label>

<select id="genotype" class="form-control">
<option value="">Select Genotype</option>
<option>AA</option>
<option>AS</option>
<option>SS</option>
<option>AC</option>
<option>SC</option>
</select>

</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Height</label>
<input type="text" id="height" class="form-control" placeholder="e.g. 175 cm">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Weight</label>
<input type="text" id="weight" class="form-control" placeholder="e.g. 70 kg">
</div>
</div>

<div class="col-md-12">
<div class="form-group">
<label>Home Address</label>
<textarea id="address" class="form-control" rows="3" placeholder="Enter home address"></textarea>
</div>
</div>

</div>

<h4 class="section-title">
<span class="glyphicon glyphicon-heart"></span>
Medical Information
</h4>

<div class="row">

<div class="col-md-6">
<div class="form-group">
<label>Allergies</label>
<textarea id="allergies" class="form-control" rows="3"></textarea>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Medical Condition</label>
<textarea id="medical_condition" class="form-control" rows="3"></textarea>
</div>
</div>

</div>

<h4 class="section-title">
<span class="glyphicon glyphicon-lock"></span>
Account Information
</h4>

<div class="row">

<div class="col-md-6">
<div class="form-group">
<label>Password</label>
<input type="password" id="password" class="form-control" placeholder="Create password">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Confirm Password</label>
<input type="password" id="confirm_password" class="form-control" placeholder="Confirm password">
</div>
</div>

</div>

<button class="btn-main" onclick="registerUser()">
<span id="registerText">Register</span>
<div class="loader" id="registerLoader"></div>
</button>

<div class="switch-text">
Already have an account?
<a href="#" onclick="showLogin()">Login</a>
</div>

</div>

</div>

<script>
function showDialog(message,type="info"){

    $("#dialog")
    .removeClass("success error info")
    .addClass(type)
    .html(message)
    .fadeIn();

    setTimeout(function(){
        $("#dialog").fadeOut();
    },4000);
}

function showRegister(){

    $("#loginBox").addClass("hidden");
    $("#registerBox").removeClass("hidden");
}

function showLogin(){

    $("#registerBox").addClass("hidden");
    $("#loginBox").removeClass("hidden");
}

function previewImage(event){

    let reader = new FileReader();

    reader.onload = function(){

        $("#preview").attr("src",reader.result);

    };

    reader.readAsDataURL(event.target.files[0]);
}

function registerUser(){

    let fullname = $("#fullname").val();
    let phone = $("#phone").val();
    let email = $("#email").val();
    let gender = $("#gender").val();
    let dob = $("#dob").val();
    let marital_status = $("#marital_status").val();
    let blood_group = $("#blood_group").val();
    let genotype = $("#genotype").val();
    let height = $("#height").val();
    let weight = $("#weight").val();
    let address = $("#address").val();
    let allergies = $("#allergies").val();
    let medical_condition = $("#medical_condition").val();
    let password = $("#password").val();
    let confirm = $("#confirm_password").val();

    let photo = $("#photo")[0].files[0];

    if(
        fullname=="" ||
        phone=="" ||
        email=="" ||
        gender=="" ||
        dob=="" ||
        password==""
    ){
        showDialog("Please complete required fields","error");
        return;
    }

    if(password !== confirm){
        showDialog("Passwords do not match","error");
        return;
    }

    let formData = new FormData();

    formData.append("fullname",fullname);
    formData.append("phone",phone);
    formData.append("email",email);
    formData.append("gender",gender);
    formData.append("dob",dob);
    formData.append("marital_status",marital_status);
    formData.append("blood_group",blood_group);
    formData.append("genotype",genotype);
    formData.append("height",height);
    formData.append("weight",weight);
    formData.append("address",address);
    formData.append("allergies",allergies);
    formData.append("medical_condition",medical_condition);
    formData.append("password",password);

    if(photo){
        formData.append("photo",photo);
    }

    $("#registerText").hide();
    $("#registerLoader").show();

    $.ajax({
        url:"register.php",
        type:"POST",
        data:formData,
        processData:false,
        contentType:false,

        success:function(response){

            $("#registerText").show();
            $("#registerLoader").hide();

            if(response.trim()=="success"){

                showDialog("Registration successful","success");

                setTimeout(function(){
                    showLogin();
                },1500);

            }else{

                showDialog(response,"error");
            }
        },

        error:function(){

            $("#registerText").show();
            $("#registerLoader").hide();

            showDialog("Server error occurred","error");
        }
    });
}

function loginUser(){

    let email = $("#login_email").val();
    let password = $("#login_password").val();

    if(email=="" || password==""){

        showDialog("Enter email and password","error");
        return;
    }

    $("#loginText").hide();
    $("#loginLoader").show();

    $.ajax({

        url:"login.php",
        type:"POST",

        data:{
            email:email,
            password:password
        },

        success:function(response){

            $("#loginText").show();
            $("#loginLoader").hide();

            response = response.trim();
			
            if(response=="patient-success"){

                showDialog("Login successful","success");

                setTimeout(function(){
                    window.location="dashboard.php";
                },1000);

            }else if(response=="doctor-success"){

                showDialog("Doctor login successful","success");

                setTimeout(function(){
                    window.location="doctor.php";
                },1000);

            }else{

                showDialog(response,"error");
            }
        },

        error:function(){

            $("#loginText").show();
            $("#loginLoader").hide();

            showDialog("Login failed","error");
        }
    });
}
</script>
<script src="app.js"></script>
</body>
</html>
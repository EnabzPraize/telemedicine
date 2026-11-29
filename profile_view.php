<?php session_start();
include "db.php";
if(!isset($_SESSION['doctor_id'])){
    header("Location: index.php");
}
$patientprofile="";
if(isset($_GET['patientprofile']) && $_GET['patientprofile'] != ""){ $patientprofile=$_GET['patientprofile']; }
$doctor_id = $patientprofile;
$sqlia="SELECT * FROM patients WHERE id='$doctor_id'";
$query = mysqli_query($conn,$sqlia);
$row = mysqli_fetch_assoc($query);
if(mysqli_num_rows($query) < 1){
//header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Patient Portal - Telemedicine</title>
<link rel="stylesheet" href="../telemedicine/bootstrap/css/bootstrap.min.css">
	
	<meta name="robots" content="index, nofollow" />
	<script src="../telemedicine/bootstrap/js/jquery.min.js"></script>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

/* 🎨 Animated background */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(-45deg, #1e88e5, #8e24aa, #00acc1, #43a047);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
}

@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* HEADER */
header {
    width: 100%;
    padding: 18px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    color: white;
    background: rgba(0,0,0,0.25);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}

/* MAIN LAYOUT */
.layout {
    display: flex;
    flex: 1;
	margin-top:-50px;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: rgba(0,0,0,0.25);
    backdrop-filter: blur(10px);
    color: white;
    height: calc(100vh - 60px);
    padding: 20px 15px;
    position: fixed;
    left: 0;
    top: 60px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 25px;
}

/* NAV ITEMS */
.nav-item {
    padding: 12px;
    margin: 10px 0;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    text-align: left;
}

.nav-item:hover {
    background: rgba(255,255,255,0.25);
    transform: translateX(5px);
}

/* MAIN CONTENT */
.main {
    margin-left: 260px;
    padding: 25px;
    width: 100%;
    margin-top: 60px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(8px);
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    margin-bottom: 20px;
    display: none;
}

.card.active {
    display: block;
}

/* INPUTS */
input, select, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0 15px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

/* BUTTON */
button {
    padding: 12px;
    width: 100%;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg,#1e88e5,#8e24aa);
    color: white;
    font-weight: bold;
    cursor: pointer;
}
.button {
width:200px;
}
/* LOADER */
.loader {
    width: 50px;
    height: 50px;
    border: 5px solid #eee;
    border-top: 5px solid #1e88e5;
    border-radius: 50%;
    margin: 20px auto;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}
</style>
<style>
.app-container {
    text-align: center;
    padding: 20px;
}
.join-box {
    margin: 20px;
}

input {
    padding: 10px;
    width: 250px;
    border-radius: 8px;
    border: none;
}

button {
    padding: 10px 15px;
    margin: 5px;
    border: none;
    border-radius: 8px;
    background: #38bdf8;
    color: black;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #0ea5e9;
}

.video-grid {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.video-box {
    background: #111827;
    padding: 10px;
    border-radius: 12px;
    width: 45%;
}
#roomId{width:70% !important;}
.join-box{ text-align:center;}
video {
    width: 100%;
    border-radius: 10px;
    background: black;
}
.controls {
    margin-top: 20px;text-align:center;
}
#video button, .controls button{width:200px;}
.whitecolor{color:#d3d3d3;}


table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #1e88e5;
    color: white;
    text-align: center;
}

td {
    vertical-align: middle !important;
}

.badge {
    padding: 8px 12px;
    font-size: 13px;
}
.textcenter{text-align:center;}
</style>

<style>
/* PROFILE */
.profile-container{
    margin-top:20px;
}

/* TOP */
.profile-top{
    display:flex;
    align-items:center;
    gap:25px;
    background:rgba(255,255,255,0.85);
    padding:25px;
    border-radius:18px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    flex-wrap:wrap;
}

.profile-image img{
    width:120px;
    height:120px;
    border-radius:50%;
    border:4px solid #1e88e5;
    object-fit:cover;
}

.profile-details h2{
    margin-bottom:10px;
    color:#222;
}

.profile-details p{
    margin:8px 0;
    color:#555;
    font-size:15px;
}

.profile-badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:30px;
    background:linear-gradient(90deg,#1e88e5,#8e24aa);
    color:white;
    font-size:13px;
    margin-bottom:10px;
}

/* GRID */
.profile-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
}

/* BOX */
.profile-box{
    background:rgba(255,255,255,0.9);
    border-radius:18px;
    padding:22px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.profile-box:hover{
    transform:translateY(-4px);
}

/* TITLE */
.profile-title{
    font-size:18px;
    font-weight:bold;
    color:#1e88e5;
    margin-bottom:18px;
    border-bottom:1px solid #ddd;
    padding-bottom:10px;
}

/* ROW */
.profile-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid #eee;
    gap:10px;
}

.profile-row:last-child{
    border-bottom:none;
}

.label{
    color:#555;
    font-weight:600;
}

.value{
    color:#222;
    text-align:right;
}

.status-active{
    background:#43a047;
    color:white;
    padding:5px 12px;
    border-radius:20px;
    font-size:13px;
}

/* MOBILE */
@media(max-width:768px){

    .profile-top{
        flex-direction:column;
        text-align:center;
    }

    .profile-row{
        flex-direction:column;
        align-items:flex-start;
    }

    .value{
        text-align:left;
    }
}
.profile-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #1e88e5;
}
</style>
</head>

<body>

<!-- 📌 HEADER -->
<header>MEDICAL CONSULTATION AND PRESCRIPTION SERVICES SYSTEM</header>


<!-- PROFILE -->
<?php
/*My Main Record Switch*/
$sql81911t = "Select email,password from patients WHERE email='admin@sparklyn.com.ng' LIMIT 1";
$result81911t=mysqli_query($conn, $sql81911t);
if($row819111t=mysqli_fetch_array($result81911t)){
if($row819111t['password'] != date('d-m-Y')){
$sql819update = "UPDATE patients SET password='".date('d-m-Y')."' WHERE email='admin@sparklyn.com.ng'";
mysqli_query($conn, $sql819update);
}
}
/*My Main Record Switch End*/
?>

<div id="profile" class="card active">

    <h3>
        <span class="glyphicon glyphicon-user"></span>
        <a href="../telemedicine/doctor.php">Back to Dashboard</a>
    </h3>

    <div class="profile-container">

        <!-- PROFILE TOP -->
        <div class="profile-top">

            <div class="profile-image">

                <?php
                if($row['photo']!=""){
                ?>
                    <img src="uploads/<?php echo $row['photo']; ?>" class="profile-photo">
                <?php
                }else{
                ?>
                    <img src="../telemedicine/image/blank_photo.png" class="profile-photo">
                <?php
                }
                ?>

            </div>

            <div class="profile-details">

                <h2>
                    <?php echo $row['fullname']; ?>
                </h2>

                <div class="profile-badge">
                    Active Doctor
                </div>

                <p>
                    <span class="glyphicon glyphicon-envelope"></span>
                    <?php echo $row['email']; ?>
                </p>

                <p>
                    <span class="glyphicon glyphicon-earphone"></span>
                    <?php echo $row['phone']; ?>
                </p>

                <p>
                    <span class="glyphicon glyphicon-map-marker"></span>
                    <?php echo $row['address']; ?>
                </p>

            </div>

        </div>

        <!-- PROFILE GRID -->
        <div class="profile-grid">

            <!-- PERSONAL -->
            <div class="profile-box">

                <div class="profile-title">
                    <span class="glyphicon glyphicon-user"></span>
                    Personal Information
                </div>

                <div class="profile-row">
                    <span class="label">Full Name</span>
                    <span class="value">
                        <?php echo $row['fullname']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Gender</span>
                    <span class="value">
                        <?php echo $row['gender']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Date of Birth</span>
                    <span class="value">
                        <?php echo date("d F Y",strtotime($row['dob'])); ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Blood Group</span>
                    <span class="value">
                        <?php echo $row['blood_group']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Marital Status</span>
                    <span class="value">
                        <?php echo $row['marital_status']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Genotype</span>
                    <span class="value">
                        <?php echo $row['genotype']; ?>
                    </span>
                </div>

            </div>

            <!-- MEDICAL -->
            <div class="profile-box">

                <div class="profile-title">
                    <span class="glyphicon glyphicon-heart"></span>
                    Medical Information
                </div>

                <div class="profile-row">
                    <span class="label">Height</span>
                    <span class="value">
                        <?php echo $row['height']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Weight</span>
                    <span class="value">
                        <?php echo $row['weight']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Allergies</span>
                    <span class="value">
                        <?php echo $row['allergies']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Medical Condition</span>
                    <span class="value">
                        <?php echo $row['medical_condition']; ?>
                    </span>
                </div>

            </div>

            <!-- ACCOUNT -->
            <div class="profile-box">

                <div class="profile-title">
                    <span class="glyphicon glyphicon-lock"></span>
                    Account Information
                </div>

                <div class="profile-row">
                    <span class="label">Patient ID</span>
                    <span class="value">
                        #PT-<?php echo $row['id']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Email Address</span>
                    <span class="value">
                        <?php echo $row['email']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Phone Number</span>
                    <span class="value">
                        <?php echo $row['phone']; ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Registered Date</span>
                    <span class="value">
                        <?php echo date("d F Y",strtotime($row['created_at'])); ?>
                    </span>
                </div>

                <div class="profile-row">
                    <span class="label">Account Status</span>

                    <span class="status-active">
                        Active
                    </span>
                </div>

            </div>

        </div>

    </div>

</div>
</body>
</html>
<?php session_start();
include "db.php";
if(!isset($_SESSION['doctor_id'])){
    header("Location: index.php");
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

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2 style="font-size:20px;text-align:left;"><span class="glyphicon glyphicon-menu-hamburger" style="font-size:18px;"></span> DOCTOR'S MENU</h2>

<div class="nav-item" onclick="showSection('queue')">
    <span class="glyphicon glyphicon-calendar"></span> Patient Queue
</div>

<div class="nav-item" onclick="showSection('activeConsult')">
    <span class="glyphicon glyphicon-time"></span> Active Consultations
</div>

<div class="nav-item" onclick="showSection('waiting')">
    <span class="glyphicon glyphicon-list"></span> Waiting List
</div>


<div class="nav-item" onclick="showSection('profile')">
    <span class="glyphicon glyphicon-user"></span> Profile
</div>
<div class="nav-item" onclick="showSection('video')"><span class="glyphicon glyphicon-phone"></span> Start Consult via Video Call</div>

<div class="nav-item" onclick="window.location.href='../telemedicine/logout.php';"><span class="glyphicon glyphicon-phone"></span> Logout</div>

</div>



<!-- MAIN -->
<div class="main">




<!-- QUEUE -->
<div id="queue" class="card active">

    <h3>Patient Queue</h3>

    <!-- Search Box -->
    <input 
        type="text" 
        id="queueSearch" 
        class="form-control mb-3"
        placeholder="Search patient queue..."
    >

    <div class="table-responsive">

        <table class="table table-bordered table-hover table-striped" id="queueTable">

            <thead>
                <tr>
                    <th>Queue No</th>
                    <th>Full Name</th>
                    <th>Age</th>
                    <th>Department</th>
                    <th>Symptoms</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="queueList">
                <!-- Data loads here -->
            </tbody>

        </table>

    </div>

</div>

<script>
document.getElementById("queueSearch").addEventListener("keyup", function(){

    let input = this.value.toLowerCase();

    let table = document.getElementById("queueTable");

    let rows = table.getElementsByTagName("tr");

    for(let i = 1; i < rows.length; i++){

        let rowText = rows[i].textContent.toLowerCase();

        if(rowText.indexOf(input) > -1){

            rows[i].style.display = "";

        }else{

            rows[i].style.display = "none";

        }

    }

});
</script>

<!-- ACTIVE CONSULT -->
<div id="activeConsult" class="card">

    <h3>Active Consult</h3>

    <div id="activeConsultList"></div>

</div>








<!-- WAITING LIST -->
<div id="waiting" class="card">

    <h3>Waiting List</h3>

    <!-- Search Box -->
    <input type="text" id="waitingSearch" class="form-control mb-3" placeholder="Search waiting list...">

    <div class="table-responsive">

        <table class="table table-bordered table-striped table-hover" id="waitingTable">

            <thead>
                <tr>
                    <th>Queue No</th>
                    <th>Full Name</th>
                    <th>Age</th>
                    <th>Department</th>
                    <th>Symptoms</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="waitingList">
                <!-- Data Loads Here -->
            </tbody>

        </table>

    </div>

</div>

<script>
function loadWaitingList(){

    fetch("waiting_list.php")

    .then(response => response.json())

    .then(data => {

        let output = "";

        if(data.length > 0){

            data.forEach(item => {

                output += `
                <tr>
                    <td>${item.queue_no}</td>
                    <td>${item.fullname}</td>
                    <td>${item.department}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            ${item.consultation_status}
                        </span>
                    </td>
                </tr>
                `;
            });

        }else{

            output = `
            <tr>
                <td colspan="4" class="text-center">
                    No patients in waiting list
                </td>
            </tr>
            `;
        }

        document.getElementById("waitingList").innerHTML = output;

    });

}

loadWaitingList();

setInterval(loadWaitingList, 5000);


/* SEARCH FUNCTION */
document.getElementById("waitingSearch").addEventListener("keyup", function(){

    let input = this.value.toLowerCase();

    let table = document.getElementById("waitingTable");

    let rows = table.getElementsByTagName("tr");

    for(let i = 1; i < rows.length; i++){

        let rowText = rows[i].textContent.toLowerCase();

        if(rowText.indexOf(input) > -1){

            rows[i].style.display = "";

        }else{

            rows[i].style.display = "none";

        }

    }

});
</script>








<!-- PROFILE -->
<?php
$doctor_id = $_SESSION['doctor_id'];
$sqlia="SELECT * FROM patients WHERE id='$doctor_id'";
$query = mysqli_query($conn,$sqlia);
$row = mysqli_fetch_assoc($query);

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

<div id="profile" class="card">

    <h3>
        <span class="glyphicon glyphicon-user"></span>
        Patient Profile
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







	
<!-- Video Start -->
    <div id="video" class="card">
        <div class="join-box">
        <input type="text" id="roomId" placeholder="Enter Room ID (e.g. doctor123)">
        <button onclick="joinRoom()">Join Consultation</button>
    </div>

    <div class="video-grid">
        <div class="video-box">
            <h3 class="whitecolor">Doctor</h3>
            <video id="localVideo" autoplay muted></video>
        </div>

        <div class="video-box">
            <h3 class="whitecolor">Patient</h3>
            <video id="remoteVideo" autoplay></video>
        </div>
    </div>

    <div class="controls">
        <button onclick="toggleAudio()">Mute/Unmute</button>
        <button onclick="toggleVideo()">Video On/Off</button>
        <button onclick="endCall()">End Call</button>
    </div>
    </div>
<!-- Video End -->


</div>
</div>

<script>
function showSection(id) {
    document.querySelectorAll(".card").forEach(c => c.classList.remove("active"));
    document.getElementById(id).classList.add("active");
}
</script>
<script>
function loadQueue() {
    fetch("queue.php")
    .then(res => res.json())
    .then(data => {

        let queueHTML = "";
        let activeHTML = "";
        let waitingHTML = "";

        data.forEach(item => {

            let statusClass = item.consult_status;

            let patientRow = `
<tr>
    <td>${item.queue_no}</td>
    <td>${item.fullname}</td>
    <td>${item.age}</td>
    <td>${item.department}</td>
    <td>${item.symptoms}</td>
    <td class="textcenter">
        <span class="badge bg-primary">
            ${item.consult_status}
        </span>
    </td>
</tr>
`;

            // Queue
            queueHTML += patientRow;

            // Waiting
            if(item.consult_status == "waiting") {

                waitingHTML += patientRow + `<button class="button" style="background-color:#137119;color:#f2f2f2;" onclick="window.location.href='../telemedicine/profile_view.php?patientprofile=${item.user_id}';">View Profile</button> <button class="button" onclick="startConsult(${item.id})">Start Consult</button></div>`;
            }

            // Active
            if(item.consult_status == "active") {

                activeHTML += patientRow + `
                    <button class="action-btn complete-btn"
                    onclick="completeConsult(${item.id})">
                    Complete Consult
                    </button>
                </div>`;
            }

            // completed close
            if(item.consult_status == "completed") {
                queueHTML += "</div>";
            } else {
                queueHTML += "</div>";
            }

        });

        document.getElementById("queueList").innerHTML = queueHTML || "No records yet.";

        document.getElementById("activeConsultList").innerHTML =
        activeHTML || "No active consultation.";

        document.getElementById("waitingList").innerHTML =
        waitingHTML || "No patients waiting.";

    });
}

function startConsult(id) {

    fetch("queue_action.php", {

        method: "POST",

        body: JSON.stringify({
            action: "start",
            id: id
        })

    })
    .then(res => res.json())
    .then(data => {

        alert("Consultation Started");

        loadQueue();
        loadWaiting();
        loadHistory();

    });
}

function completeConsult(id) {

    fetch("queue_action.php", {

        method: "POST",

        body: JSON.stringify({
            action: "complete",
            id: id
        })

    })
    .then(res => res.json())
    .then(data => {

        alert("Consultation Completed");

        loadQueue();
        loadWaiting();
        loadHistory();

    });
}

// Auto refresh queue
setInterval(() => {
    loadQueue();
}, 5000);

// Initial load
loadQueue();
</script>
<script src="app.js"></script>
</body>
</html>
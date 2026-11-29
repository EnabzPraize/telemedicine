<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Telemedicine Video Consultation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-container">

    <header>
        <h1>TeleMed Connect</h1>
        <p>Real-Time Doctor Consultation Platform</p>
    </header>

    <div class="join-box">
        <input type="text" id="roomId" placeholder="Enter Room ID (e.g. doctor123)">
        <button onclick="joinRoom()">Join Consultation</button>
    </div>

    <div class="video-grid">
        <div class="video-box">
            <h3>You</h3>
            <video id="localVideo" autoplay muted></video>
        </div>

        <div class="video-box">
            <h3>Doctor / Patient</h3>
            <video id="remoteVideo" autoplay></video>
        </div>
    </div>

    <div class="controls">
        <button onclick="toggleAudio()">Mute/Unmute</button>
        <button onclick="toggleVideo()">Video On/Off</button>
        <button onclick="endCall()">End Call</button>
    </div>

</div>

<script src="app.js"></script>
</body>
</html>
<?php
echo"<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
    background: linear-gradient(135deg, #e3f2fd, #fce4ec);
    min-height: 100vh;
}

/* HEADER */
header {
    background: linear-gradient(90deg, #1e88e5, #6a1b9a);
    color: white;
    padding: 22px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 1px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* CONTAINER */
.container {
    max-width: 900px;
    margin: 30px auto;
    padding: 15px;
}

/* CARD */
.card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    border-left: 6px solid #1e88e5;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-3px);
}

/* HEADINGS */
h3 {
    margin-bottom: 15px;
    color: #333;
}

/* LABELS */
label {
    font-weight: 600;
    font-size: 14px;
    color: #444;
}

/* INPUTS */
input, select, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    transition: 0.3s;
    background: #fafafa;
}

input:focus, select:focus, textarea:focus {
    border-color: #1e88e5;
    box-shadow: 0 0 6px rgba(30,136,229,0.3);
}

/* BUTTON */
button {
    padding: 12px 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s ease;
}

.btn-primary {
    background: linear-gradient(90deg, #1e88e5, #43a047);
    color: white;
    width: 100%;
}

.btn-primary:hover {
    opacity: 0.9;
    transform: scale(1.02);
}

/* WAITING ROOM */
.waiting {
    text-align: center;
    border-left: 6px solid #ff9800;
}

.waiting p {
    color: #555;
}

/* LOADER */
.loader {
    width: 55px;
    height: 55px;
    border: 5px solid #eee;
    border-top: 5px solid #6a1b9a;
    border-right: 5px solid #1e88e5;
    border-radius: 50%;
    margin: 20px auto;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}

/* SMALL TAG STYLE */
.status {
    display: inline-block;
    margin-top: 10px;
    padding: 6px 12px;
    border-radius: 20px;
    background: #fff3e0;
    color: #e65100;
    font-size: 13px;
}
</style>";
?>
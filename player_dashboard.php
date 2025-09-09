<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Player Dashboard</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body {
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
    min-height:100vh;
    display:flex;
    background:url('images/poolbackground.jpg') no-repeat center center fixed;
    background-size:cover;
    transition: background-color 0.3s ease, color 0.3s ease;
}
body::before {
    content:"";position:fixed;inset:0;
    background:rgba(0,0,0,0.35);
    z-index:-1;
}
body.light-mode {
    background-color: #f4f4f4;
    color: #000;
    background: none;
}
body.light-mode::before {
    background: rgba(255,255,255,0.7);
}
.sidebar {
    width:250px;background:#1c1c1cdd;
    color:#fff;padding-top:10px;position:fixed;height:100vh;
    display:flex;flex-direction:column;align-items:center;
}
body.light-mode .sidebar {
    background: #ffffffcc;
    color: #000;
}
.sidebar .logo {
    width:100px;margin-bottom:10px
}
.sidebar h2 {
    font-size:1.4em;margin-bottom:10px;text-align:center
}
.sidebar-links {
    width:100%;display:flex;flex-direction:column
}
.sidebar-links a {
    padding:15px 30px;color:#fff;text-decoration:none;
    border-top:1px solid #333;transition:.3s
}
.sidebar-links a:hover {
    background:#004c99
}
body.light-mode .sidebar-links a {
    color: #000;
    border-top: 1px solid #ccc;
}
body.light-mode .sidebar-links a:hover {
    background: #ddd;
}
.main-content {
    margin-left:250px;padding:40px;
    max-width:1000px;width:calc(100% - 250px);
    margin-right:auto;color:#fff;
}
body.light-mode .main-content {
    color: #000;
}
.main-content h1 {
    color:#66b3ff;margin-bottom:20px
}
@media(max-width:768px){
    .sidebar{width:100%;height:auto;position:relative;align-items:flex-start}
    .main-content{margin-left:0;width:100%;max-width:none;margin-right:0;padding:20px}
}

/* Theme Toggle Styles */
.theme-toggle-container {
    position: fixed;
    top: 10px;
    right: 10px;
    z-index: 999;
}
.theme-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
}
.theme-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0;
    right: 0; bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 25px;
}
.slider:before {
    position: absolute;
    content: "";
    height: 19px;
    width: 19px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}
input:checked + .slider {
    background-color: #2196F3;
}
input:checked + .slider:before {
    transform: translateX(24px);
}
</style>
</head>
<body>

<!-- Theme Toggle Switch -->
<div class="theme-toggle-container">
  <label class="theme-switch">
    <input type="checkbox" id="theme-toggle">
    <span class="slider"></span>
  </label>
</div>

<div class="sidebar">
    <img src="images/logo.png" class="logo" alt="Logo">
    <h2>Player Panel</h2>
    <div class="sidebar-links">
        <a href="#" onclick="loadContent('view_tables.php')">View Tables</a>
        <a href="#" onclick="loadContent('my_bookings.php')">My Bookings</a>
        <a href="#" onclick="loadContent('make_payment.php')">Make Payment</a>
        <a href="#" onclick="loadContent('profile_settings.php')">Settings</a>
        <a href="player_logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <div id="dynamicContent">
        <h1>Welcome, Player</h1>
        <p>Select an option from the sidebar to begin.</p>
    </div>
</div>

<script>
function loadContent(page) {
    fetch(page)
        .then(response => response.text())
        .then(data => {
            document.getElementById('dynamicContent').innerHTML = data;
        })
        .catch(error => {
            document.getElementById('dynamicContent').innerHTML = '<p style="color:red;">Failed to load content.</p>';
            console.error('Error loading content:', error);
        });
}

// Theme Toggle
const toggle = document.getElementById('theme-toggle');
const body = document.body;

// Load saved theme preference
if (localStorage.getItem('theme') === 'light') {
    body.classList.add('light-mode');
    toggle.checked = true;
}

toggle.addEventListener('change', () => {
    body.classList.toggle('light-mode');
    if (body.classList.contains('light-mode')) {
        localStorage.setItem('theme', 'light');
    } else {
        localStorage.setItem('theme', 'dark');
    }
});
</script>

</body>
</html>

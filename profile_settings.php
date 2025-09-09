<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

require_once "db_connect.php";

$player_id = $_SESSION['player_id'];

$name = "";
$email = "";

// Fetch the user's name and email
$sql = "SELECT name, email FROM players WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $player_id);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Profile Settings</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        background: #111 url('images/poolbackground.jpg') no-repeat center center fixed;
        background-size: cover;
        color: white;
    }
    .container {
        max-width: 600px;
        margin: 80px auto;
        background: rgba(0,0,0,0.7);
        padding: 30px;
        border-radius: 12px;
    }
    h2, h3 {
        text-align: center;
        color: #66b3ff;
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-top: 15px;
        color: #ddd;
    }
    input[type="text"], input[type="email"], input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: none;
        border-radius: 6px;
        background: #222;
        color: white;
        box-sizing: border-box;
    }
    .btn {
        margin-top: 25px;
        background-color: #007bff;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }
    .btn:hover {
        background-color: #0056b3;
    }
    .back-link {
        text-align: center;
        margin-top: 15px;
    }
    .back-link a {
        color: #66b3ff;
        text-decoration: none;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Profile Settings</h2>
    <!--<form method="post" action="update_profile.php" autocomplete="off" novalidate>
        <label for="name">Name</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="<?= htmlspecialchars($name, ENT_QUOTES) ?>" 
            required 
            minlength="2" 
            maxlength="100"
        >

        <label for="email">Email</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="<?= htmlspecialchars($email, ENT_QUOTES) ?>" 
            required
            maxlength="255"
        >

        <button type="submit" class="btn">Update Profile</button>
    </form>-->

    <hr style="margin: 30px 0; border-color: #333;">

    <h3>Change Password</h3>
    <form method="post" action="change_password.php" autocomplete="off" novalidate>
        <label for="current_password">Current Password</label>
        <input 
            type="password" 
            id="current_password" 
            name="current_password" 
            required 
            minlength="6"
        >

        <label for="new_password">New Password</label>
        <input 
            type="password" 
            id="new_password" 
            name="new_password" 
            required 
            minlength="6"
        >

        <label for="confirm_password">Confirm New Password</label>
        <input 
            type="password" 
            id="confirm_password" 
            name="confirm_password" 
            required 
            minlength="6"
        >

        <button type="submit" class="btn">Change Password</button>
    </form>

    <div class="back-link">
        <a href="player_dashboard.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>

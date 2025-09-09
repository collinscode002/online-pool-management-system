<?php
session_start();
require 'db_connect.php'; // Adjust to your actual DB connection file

if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

$player_id = $_SESSION['player_id'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM players WHERE id = ?");
        $stmt->bind_param("i", $player_id);
        $stmt->execute();
        $stmt->bind_result($hashed);
        $stmt->fetch();
        $stmt->close();

        if (!password_verify($current, $hashed)) {
            $error = "Current password is incorrect.";
        } else {
            $new_hashed = password_hash($new, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE players SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hashed, $player_id);
            $update->execute();
            $update->close();

            $success = "Password successfully updated.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Change Password</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('images/poolbackground.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: -1;
}

.container {
    background: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 12px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
    color: #333;
}

.container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #007bff;
}

form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

form input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

form button {
    width: 100%;
    padding: 10px;
    background: #007bff;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

form button:hover {
    background: #0056b3;
}

.message {
    text-align: center;
    margin-bottom: 15px;
    font-weight: bold;
}

.success {
    color: green;
}

.error {
    color: red;
}

.back-link {
    text-align: center;
    margin-top: 15px;
}
.back-link a {
    color: #007bff;
    text-decoration: none;
}
.back-link a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Change Password</h2>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="current_password">Current Password</label>
        <input type="password" name="current_password" required>

        <label for="new_password">New Password</label>
        <input type="password" name="new_password" required>

        <label for="confirm_password">Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Update Password</button>
    </form>

    <div class="back-link">
        <a href="player_dashboard.php">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>

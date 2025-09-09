<?php
$msg = "";  // Initialize the variable here

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password FROM players WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $player = $result->fetch_assoc();
        if (password_verify($password, $player['password'])) {
            session_start();
            $_SESSION['player_id'] = $player['id'];
            $_SESSION['player_name'] = $player['name'];
            header("Location: player_dashboard.php");
            exit();
        } else {
            $msg = "Incorrect password.";
        }
    } else {
        $msg = "No account found with that name.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Player Login</title>
    <style>
        body {
            background: url('images/poolbackground.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        /* Optional dark overlay for readability */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: -1;
        }
        form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.2);
            width: 300px;
            text-align: center;
        }
        img.logo {
            max-width: 100px;
            margin-bottom: 15px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: red;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: darkred;
        }
        p {
            color: red;
            margin-top: 10px;
            min-height: 20px;
        }
    </style>
</head>
<body>
    <form method="post" action="">
        <!-- Logo -->
        <img src="images/logo.png" alt="Logo" class="logo">
        <h2>Player Login</h2>
        <input type="text" name="name" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <p><?php echo htmlspecialchars($msg); ?></p>
    </form>
</body>
</html>

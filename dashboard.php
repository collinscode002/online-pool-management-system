<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pool_table_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #333;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar img.logo {
            width: 120px;
            height: auto;
            margin-bottom: 15px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .sidebar button {
            width: 90%;
            padding: 12px;
            margin: 5px 0;
            border: none;
            background-color: #444;
            color: white;
            cursor: pointer;
            text-align: left;
            padding-left: 20px;
            border-radius: 4px;
        }

        .sidebar button:hover {
            background-color: #555;
        }

        .content {
            margin-left: 240px;
            padding: 20px;
        }

        iframe {
            width: 100%;
            height: 80vh;
            border: none;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
    <script>
        function loadSection(page) {
            document.getElementById("mainFrame").src = page;
        }

        window.onload = function() {
            loadSection('add_table.php'); // Load add_table.php by default
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <img src="images/logo.png" alt="Logo" class="logo">
        <h2>Admin Panel</h2>
        <button onclick="loadSection('add_table.php')">Add Table</button>
        <button onclick="loadSection('admin_view_tables.php')">View Tables</button>
        <button onclick="loadSection('view_payments.php')">View Payments</button>
        <button onclick="loadSection('update_table_status.php')">Update Table Status</button>
          <button onclick="loadSection('generate_payments_pdf.php')">download All payment pdf</button>
        

        <button onclick="loadSection('settings.php')">Settings</button>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>

    <div class="content">
        <iframe id="mainFrame" src="add_table.php"></iframe>
    </div>
</body>
</html>

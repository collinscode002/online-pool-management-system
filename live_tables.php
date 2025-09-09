<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}
require 'db_connect.php';
$result = $conn->query("SELECT * FROM tables");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Table Availability</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        h2 {
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }
        .available {
            color: green;
            font-weight: bold;
        }
        .occupied {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Live Table Availability</h2>
    <table>
        <thead>
            <tr>
                <th>Table Name</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['table_name']) ?></td>
                <td class="<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

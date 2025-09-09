<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "pool_table_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch report data: player name + total payments
$sql = "SELECT 
            players.id, 
            players.name, 
            players.contact, 
            COUNT(payments.id) AS payment_count,
            SUM(payments.amount) AS total_paid
        FROM players
        LEFT JOIN payments ON players.id = payments.player_id
        GROUP BY players.id
        ORDER BY players.name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Player Payment Report</title>
    <style>
        body {
            background-color: #f0f9ff;
            font-family: Arial, sans-serif;
            padding: 40px;
            text-align: center;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 90%;
            background-color: white;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #3333cc;
            color: white;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        h1 {
            margin-bottom: 30px;
        }

        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #0055cc;
        }
    </style>
</head>
<body>
    <h1>Player Payment Report (Table View)</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Player Name</th>
            <th>Contact</th>
            <th># of Payments</th>
            <th>Total Paid</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td><?= $row['payment_count'] ?></td>
            <td>$<?= number_format($row['total_paid'], 2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a class="back" href="admin_dashboard.php">← Back to Dashboard</a>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

require 'db_connect.php';

$msg = "";

// Handle booking request
if (isset($_GET['book'])) {
    $tid = (int)$_GET['book'];

    $checkSql = "SELECT rate_per_hour FROM pool_tables WHERE id = $tid AND status = 'available'";
    $checkRes = mysqli_query($conn, $checkSql);
    
    if (!$checkRes) {
        die("Error checking availability: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($checkRes) === 1) {
        $rateRow = mysqli_fetch_assoc($checkRes);
        $rate = (float)$rateRow['rate_per_hour'];

        $player_id = (int)$_SESSION['player_id'];
        $duration = 1;
        $total_cost = $rate * $duration;

        $insertSql = "INSERT INTO bookings (player_id, table_id, duration_hours, total_cost, booking_time, paid)
                      VALUES ($player_id, $tid, $duration, $total_cost, NOW(), 0)";
        
        if (!mysqli_query($conn, $insertSql)) {
            die("Booking insert failed: " . mysqli_error($conn));
        }

        $updateSql = "UPDATE pool_tables SET status = 'booked' WHERE id = $tid";
        if (!mysqli_query($conn, $updateSql)) {
            die("Failed to update table status: " . mysqli_error($conn));
        }

        $msg = "Table booked successfully!";
    } else {
        $msg = "Table is already booked or does not exist.";
    }
}

$sql = "SELECT id, name, rate_per_hour, status FROM pool_tables ORDER BY id";
$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Pool Tables</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            color: #00c0ff;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(219, 205, 205, 0.71)), url('poolbackground.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #00c0ff;
            margin-bottom: 20px;
        }

        .msg, .error-msg {
            text-align: center;
            padding: 10px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .msg {
            color: #28a745;
        }

        .error-msg {
            color: #ff4d4d;
        }

        .back-button {
            display: block;
            width: fit-content;
            margin: 0 auto 20px auto;
            padding: 10px 20px;
            background-color: #00c0ff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #0091b6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: auto;
            max-width: 900px;
            background-color: #001a33;
            color: #00c0ff;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
            border-radius: 12px;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #00334d;
        }

        th {
            background-color: #00c0ff;
            color: #fff;
            font-size: 1em;
        }

        tr:nth-child(even) {
            background-color: #002244;
        }

        tr:hover {
            background-color: #003355;
        }

        .status-available {
            color: #28a745;
            font-weight: bold;
        }

        .status-booked {
            color: #ff4d4d;
            font-weight: bold;
        }

        .btn-book {
            background-color: #28a745;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-book:hover {
            background-color: #218838;
        }

        .btn-book.disabled, .btn-book[disabled] {
            background-color: #aaa;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            td {
                padding: 12px;
                position: relative;
                padding-left: 50%;
                text-align: left;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 20px;
                top: 12px;
                font-weight: bold;
                color: #00c0ff;
            }
        }
    </style>
</head>
<body>

<div class="content-wrapper">
    <h1>Available Pool Tables</h1>

    <?php if ($msg): ?>
        <div class="<?= strpos($msg, 'successfully') !== false ? 'msg' : 'error-msg' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <a href="player_dashboard.php" class="back-button">← Back to Dashboard</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Table Name</th>
                <th>Rate per Hour (Ksh)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td data-label="ID"><?= $row['id'] ?></td>
                <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                <td data-label="Rate"><?= number_format((float)$row['rate_per_hour'], 2) ?></td>
                <td data-label="Status" class="status-<?= $row['status'] ?>">
                    <?= ucfirst(htmlspecialchars($row['status'])) ?>
                </td>
                <td data-label="Action">
                    <?php if ($row['status'] === 'available'): ?>
                        <a class="btn-book" href="view_tables.php?book=<?= $row['id'] ?>">Book Now</a>
                    <?php else: ?>
                        <button class="btn-book disabled" disabled>Booked</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

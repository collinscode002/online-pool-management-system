<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

require 'db_connect.php';

$pid = (int)$_SESSION['player_id'];

$sql = "SELECT b.id,
               t.name AS table_name,
               t.rate_per_hour,
               TIMESTAMPDIFF(HOUR, b.start_time, b.end_time) AS duration_hours,
               b.start_time,
               b.end_time,
               b.status
        FROM bookings AS b
        JOIN pool_tables t ON t.id = b.table_id
        WHERE b.player_id = $pid
        ORDER BY b.start_time DESC";

$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/poolbackground.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 64, 0.65);
            z-index: -1;
        }
        main {
            margin: 40px auto;
            max-width: 1000px;
            padding: 40px;
            min-height: 100vh;
            background-color: rgba(0, 0, 0, 0.4);
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.5);
        }
        h1 {
            color: #66b3ff;
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(0, 51, 102, 0.9);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
        th, td {
            padding: 14px;
            text-align: center;
            border: 1px solid #0077cc;
        }
        th {
            background-color: #0059b3;
            color: #cce6ff;
            font-weight: bold;
        }
        td {
            color: #e6f2ff;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn-pay {
            background-color: #28a745;
            color: #fff;
        }
        .btn-pay:hover {
            background-color: #1e7e34;
        }
        .empty {
            text-align: center;
            font-size: 1.2em;
            margin-top: 50px;
            background-color: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 10px;
        }
        form {
            display: inline-block;
            margin: 2px;
        }
        .alert-success {
            background: #28a745;
            color: white;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            main {
                margin: 20px;
                padding: 20px;
            }
            table, th, td {
                font-size: 14px;
            }
        }
        .back-button {
  display: inline-block;
  background-color: #007BFF; /* Bootstrap blue */
  color: #fff;
  padding: 10px 20px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

.back-button:hover {
  background-color: #0056b3; /* Darker blue on hover */
}

    </style>
</head>
<body>

<main>
    <h1>My Bookings</h1>

    <?php if (isset($_GET['session_ended'])): ?>
        <div class="alert-success">Session ended successfully.</div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($res) === 0): ?>
        <div class="empty">You have no bookings yet.</div>
    <?php else: ?>
        <a href="player_dashboard.php" class="back-button">← Back to Dashboard</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Table</th>
                    <th>Hours</th>
                    <th>Rate/Hour (Ksh)</th>
                    <th>Total Cost (Ksh)</th>
                    <th>Booked Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)):
                    $duration_hours = max(1, (int)$row['duration_hours']);
                    $rate = (float)$row['rate_per_hour'];
                    $cost = $rate * $duration_hours;
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['table_name']) ?></td>
                        <td><?= $duration_hours ?></td>
                        <td><?= number_format($rate, 2) ?></td>
                        <td><?= number_format($cost, 2) ?></td>
                        <td><?= date('d M Y H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?></td>
                        <td><?= ucfirst($row['status']) ?></td>
                        <td>
                            <?php if ($row['status'] === 'active'): ?>
                                <form action="end_session.php" method="post">
                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                    <button class="btn btn-pay" type="submit">End Session</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #ccc; font-style: italic;">Session Ended</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

</body>
</html>

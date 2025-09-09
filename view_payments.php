<?php
require 'db_connect.php';

$bookings = [];

$sql = "SELECT b.id, p.name AS player_name, t.name AS table_name, b.booking_time, b.duration_hours, b.total_cost, b.payment_status
        FROM bookings b
        JOIN players p ON b.player_id = p.id
        JOIN pool_tables t ON b.table_id = t.id
        ORDER BY b.booking_time DESC";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Bookings</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #000;
            color: #00c0ff;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.8), rgba(0, 26, 51, 0.95));
            z-index: -1;
        }

        h1 {
            text-align: center;
            color: #00c0ff;
            margin: 40px 0 20px;
        }

        table {
            width: 90%;
            max-width: 1000px;
            margin: 0 auto 50px;
            border-collapse: collapse;
            background: #001a33;
            box-shadow: 0 0 20px rgba(0,192,255,0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 10px;
            border-bottom: 1px solid #00334d;
            text-align: center;
        }

        th {
            background-color: #00c0ff;
            color: white;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #002244;
        }

        tr:hover {
            background-color: #003355;
        }

        .paid, .unpaid {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
        }

        .paid {
            background-color: #28a745;
            color: #fff;
        }

        .unpaid {
            background-color: #dc3545;
            color: #fff;
        }

        /* Optional: future button styling */
        .btn {
            background-color: #00c0ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #0099cc;
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                background-color: #001a33;
                border-radius: 10px;
                padding: 10px;
            }

            td {
                padding: 12px 50% 12px 10px;
                position: relative;
                text-align: left;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                top: 12px;
                font-weight: bold;
                color: #00c0ff;
            }
        }
    </style>
</head>
<body>

<h1>All Bookings</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Player</th>
        <th>Table</th>
        <th>Booking Time</th>
        <th>Duration</th>
        <th>Total Cost</th>
        <th>Payment Status</th>
    </tr>
    <?php foreach ($bookings as $b): ?>
        <tr>
            <td data-label="ID"><?= $b['id'] ?></td>
            <td data-label="Player"><?= htmlspecialchars($b['player_name']) ?></td>
            <td data-label="Table"><?= htmlspecialchars($b['table_name']) ?></td>
            <td data-label="Booking Time"><?= $b['booking_time'] ?></td>
            <td data-label="Duration"><?= $b['duration_hours'] ?> hour(s)</td>
            <td data-label="Total Cost">ksh<?= number_format($b['total_cost'], 2) ?></td>
            <td data-label="Payment Status" class="<?= $b['payment_status'] === 'paid' ? 'paid' : 'unpaid' ?>">
                <?= ucfirst($b['payment_status']) ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

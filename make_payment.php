<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

require 'db_connect.php';

$player_id = $_SESSION['player_id'];
$bookings = [];

// Fetch player's unpaid bookings
$sql = "SELECT b.id, b.table_id, b.booking_time, b.duration_hours, b.total_cost, b.payment_status, t.name AS table_name
        FROM bookings b
        JOIN pool_tables t ON b.table_id = t.id
        WHERE b.player_id = $player_id AND b.payment_status = 'unpaid'";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
} else {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make Payment</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/poolbackground.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #003366;
            padding: 40px;
        }

        h1 {
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 40px;
            color: #ffffff;
            text-shadow: 1px 1px 3px #000;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .booking {
            background: rgba(255, 255, 255, 0.92);
            padding: 20px;
            border-left: 4px solid #007bff;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
            transition: transform 0.2s ease;
        }

        .booking:hover {
            transform: translateY(-3px);
        }

        .booking h3 {
            font-size: 1.2em;
            margin-bottom: 8px;
            color: #003366;
        }

        .booking p {
            font-size: 0.95em;
            line-height: 1.5;
            margin: 4px 0;
            color: #003366;
        }

        .label {
            font-weight: bold;
            color: #0056b3;
        }

        .no-bookings {
            text-align: center;
            padding: 30px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            font-size: 1.1em;
            color: #003366;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .pay-form {
            margin-top: 10px;
            text-align: center;
        }

        .pay-form button {
            background-color: #28a745;
            color: white;
            padding: 8px 18px;
            border: none;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .pay-form button:hover {
            background-color: #218838;
            transform: scale(1.03);
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            h1 {
                font-size: 2em;
            }

            .booking h3 {
                font-size: 1.1em;
            }

            .pay-form {
                text-align: center;
            }
        }
        .back-button {
    display: inline-block;
    margin-bottom: 30px;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 8px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-button:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

    </style>
</head>
<body>

<div class="container">
    <a href="player_dashboard.php" class="back-button">← Go Back to Dashboard</a>

    <h1>Make a Payment</h1>

    <?php if (count($bookings) === 0): ?>
        <div class="no-bookings">You have no unpaid bookings at the moment.</div>
    <?php else: ?>
        <?php foreach ($bookings as $booking): ?>
            <div class="booking">
                <h3>Booking #<?= $booking['id'] ?> — <span class="label"><?= htmlspecialchars($booking['table_name']) ?></span></h3>
                <p><span class="label">Table ID:</span> <?= $booking['table_id'] ?></p>
                <p><span class="label">Booking Time:</span> <?= date("d M Y, H:i", strtotime($booking['booking_time'])) ?></p>
                <p><span class="label">Duration:</span> <?= $booking['duration_hours'] ?> hour(s)</p>
                <p><span class="label">Total Cost:</span> Ksh <?= number_format($booking['total_cost'], 2) ?></p>
                <form method="GET" action="payment_options.php" class="pay-form">
                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                    <button type="submit">Pay Now</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

require 'db_connect.php';

if (!isset($_GET['booking_id'])) {
    die("Invalid request: Booking ID is missing.");
}

$booking_id = intval($_GET['booking_id']);
$player_id = $_SESSION['player_id'];

// Fetch booking info for verification
$sql = "SELECT b.id, b.total_cost, t.name AS table_name
        FROM bookings b
        JOIN pool_tables t ON b.table_id = t.id
        WHERE b.id = $booking_id AND b.player_id = $player_id AND b.payment_status = 'unpaid'";

$result = $conn->query($sql);
if ($result->num_rows === 0) {
    die("Booking not found or already paid.");
}

$booking = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Select Payment Method</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/poolbackground.jpg') no-repeat center center fixed;
            background-size: cover;
            padding: 40px;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #003366;
        }

        .details {
            margin-bottom: 30px;
            padding: 15px;
            background: #eef5fb;
            border-left: 5px solid #007bff;
            border-radius: 8px;
        }

        .payment-option {
            margin-bottom: 20px;
            padding: 20px;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .payment-option form button {
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .payment-option form button:hover {
            background-color: #0056b3;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Choose Payment Method</h2>

    <div class="details">
        <p><span class="label">Booking ID:</span> <?= $booking['id'] ?></p>
        <p><span class="label">Table:</span> <?= htmlspecialchars($booking['table_name']) ?></p>
        <p><span class="label">Amount:</span> Ksh <?= number_format($booking['total_cost'], 2) ?></p>
    </div>

    <div class="payment-option">
        <form method="POST" action="process_payment.php">
            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
            <input type="hidden" name="method" value="mpesa">
            <button type="submit">Pay with M-Pesa</button>
        </form>
    </div>

    <div class="payment-option">
        <form method="POST" action="process_payment.php">
            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
            <input type="hidden" name="method" value="bank">
            <button type="submit">Pay with Bank</button>
        </form>
    </div>

    <div class="payment-option">
        <form method="POST" action="process_payment.php">
            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
            <input type="hidden" name="method" value="paypal">
            <button type="submit">Pay with PayPal</button>
        </form>
    </div>
</div>

</body>
</html>

<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pool_table_system");

if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $player_id = $_SESSION['player_id'];
    $table_id = $_POST['table_id'];
    $booking_time = date("Y-m-d H:i:s");

    // 1. Insert into bookings table
    $stmt = $conn->prepare("INSERT INTO bookings (player_id, table_id, booking_time) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $player_id, $table_id, $booking_time);

    if ($stmt->execute()) {
        // 2. Update table status
        $conn->query("UPDATE pool_tables SET status = 'occupied' WHERE id = $table_id");

        echo "Table booked successfully!";
        // header("Location: my_bookings.php"); // Uncomment if redirecting
    } else {
        echo "Booking failed: " . $stmt->error;
    }
}
?>

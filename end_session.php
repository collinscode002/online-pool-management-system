<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: player_login.php");
    exit();
}

require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];
    $player_id = (int)$_SESSION['player_id'];

    // Check if the booking belongs to the logged-in player and is still active
    $check_sql = "SELECT * FROM bookings WHERE id = ? AND player_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, 'ii', $booking_id, $player_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Update end_time to now and set status to 'unpaid'
        $update_sql = "UPDATE bookings SET end_time = NOW(), status = 'unpaid' WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, 'i', $booking_id);
        if (mysqli_stmt_execute($update_stmt)) {
            header("Location: my_bookings.php?session_ended=1");
            exit();
        } else {
            echo "Error updating session.";
        }
    } else {
        echo "Invalid booking or unauthorized access.";
    }
} else {
    echo "Invalid request.";
}
?>

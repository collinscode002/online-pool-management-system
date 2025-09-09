<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['table_id'])) {
    $table_id = intval($_POST['table_id']);

    $stmt = $conn->prepare("DELETE FROM pool_tables WHERE id = ?");
    $stmt->bind_param("i", $table_id);

    if ($stmt->execute()) {
        header("Location: view_tables.php?deleted=1");
    } else {
        echo "Error deleting table: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: view_tables.php");
    exit();
}

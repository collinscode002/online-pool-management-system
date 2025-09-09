<?php
$servername = "localhost";
$username = "root"; // default XAMPP user
$password = "";     // default is empty in XAMPP
$dbname = "pool_table_system"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//echo "Connected successfully";
?>

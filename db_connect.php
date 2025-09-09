<?php
$host = 'localhost';
$user = 'root';
$password = ''; // default is empty in XAMPP
$database = 'pool_table_system'; // change this to your actual database name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

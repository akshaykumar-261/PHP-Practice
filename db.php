<?php
$servername = "localhost";
$username = "root";
$password = ""; // blank password
$database = "employee_db";
$port = 3307; // agar aapka MySQL 3307 pe hai

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
$servername = "dukabora";
$username = "dukabora";
$password = "Admin@12345";
$dbname = "dukabora";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
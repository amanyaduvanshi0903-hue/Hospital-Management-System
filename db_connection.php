<?php
$servername = "localhost";
$username = "root"; // Default XAMPP/WAMP username
$password = "";     // Default XAMPP/WAMP password (often blank)
$dbname = "hms_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Optionally set character set
$conn->set_charset("utf8");
?>
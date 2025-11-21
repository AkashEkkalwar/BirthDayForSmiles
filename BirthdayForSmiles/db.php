<?php
$host = "localhost";
$db_user = "root";       // XAMPP default username
$db_pass = "";           // XAMPP default password is empty
$db_name = "birthday_db";

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

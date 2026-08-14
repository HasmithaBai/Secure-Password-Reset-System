<?php

$servername = "localhost";
$username = "phpuser";
$password = "Php@12345";
$database = "password_reset_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>
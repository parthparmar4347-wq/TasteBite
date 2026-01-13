<?php
// db.php

$host     = "localhost";       // or 127.0.0.1
$username = "root";            // your MySQL username
$password = "Warrior@2008";   // your MySQL password
$database = "savory";          // your database name

$mysqli = new mysqli($host, $username, $password, $database);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>

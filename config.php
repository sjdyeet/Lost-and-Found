<?php
$host = "localhost";
$user = "np03cs4a240265";
$pass = "bsBIGt8A7h";
$db   = "np03cs4a240265";

// Create connection
$con = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

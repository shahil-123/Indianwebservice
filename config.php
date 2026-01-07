<!-- <?php

// $con = mysqli_connect("localhost","u587410620_admin","Ssshahil1234567890@","u587410620_myweb_DB");




?> -->
<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default password for root is usually blank
$dbname = "indianwebadmin"; // Replace with your actual database name

// Create connection
$con = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// echo "Connected successfully";
?>

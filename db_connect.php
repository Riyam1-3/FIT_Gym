<?php
//  Connect website to MySQL database
$con = mysqli_connect("localhost", "root", "", "fit_gym");

// Check database connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Support Arabic and English text
mysqli_set_charset($con, "utf8mb4");
?>

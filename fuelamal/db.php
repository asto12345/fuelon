<?php
$host = "localhost";
$user = "root";      // default for XAMPP
$pass = "";          // leave empty if no password
$dbname = "fuelon";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

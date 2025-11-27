<?php
$host = "localhost";
$user = "root";
$pass = ""; // default in Laragon
$db = "fola_form";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

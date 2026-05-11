<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "studiolink";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Konekcija neuspešna");
}

?>
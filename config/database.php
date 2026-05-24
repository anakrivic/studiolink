<?php

$host = "sql102.infinityfree.com";
$username = "if0_41893846";
$password = "SDyDRbcy6axkKI";
$database = "if0_41893846_studiolink";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Konekcija neuspešna");
}

?>
<?php
$host = "localhost";
$user = "";
$password = "";
$dbName = "";

$conn = new mysqli($host, $user, $password, $dbName);


if (!$conn) {
    die("error connection" . mysqli_connect_error());
}

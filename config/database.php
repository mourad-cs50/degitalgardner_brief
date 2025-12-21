<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$port = "3308";
$db = "digigardner";

$conn = mysqli_connect($servername, $username, $password, $db, $port);


if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}












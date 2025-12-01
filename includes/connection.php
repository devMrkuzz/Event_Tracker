<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_tracker";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

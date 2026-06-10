<?php
$servername = "localhost: 3307";
$name = "root";
$password = "";
$dbname = "student_portal";

$conn = new mysqli($servername, $name, $password, $dbname);
if ($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);
}
?>
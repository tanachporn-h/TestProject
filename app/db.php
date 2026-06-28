<?php
$conn = new mysqli("db", "root", "root", "tododb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
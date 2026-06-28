<?php
include 'db.php';

$task = $_POST['task'];

$sql = "INSERT INTO tasks (task_name) VALUES ('$task')";
$conn->query($sql);

header("Location: index.php");
?>
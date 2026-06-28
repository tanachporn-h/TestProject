<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
</head>
<body>

<h2>Todo List</h2>

<form action="add.php" method="POST">
    <input type="text" name="task" required>
    <button type="submit">Add</button>
</form>

<hr>

<?php
$result = $conn->query("SELECT * FROM tasks");

while($row = $result->fetch_assoc()) {
    echo $row['task_name'];
    echo " <a href='delete.php?id=".$row['id']."'>Delete</a><br>";
}
?>

</body>
</html>
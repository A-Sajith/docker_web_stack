<?php

$conn = new mysqli("mysql", "root", "root", "todolist");

$task = $_POST['task'];

$conn->query("INSERT INTO tasks (task) VALUES ('$task')");

header("Location: index.php");
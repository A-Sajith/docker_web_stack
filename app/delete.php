<?php

$conn = new mysqli("mysql", "root", "root", "todolist");

$id = $_GET['id'];

$conn->query("DELETE FROM tasks WHERE id=$id");

header("Location: index.php");
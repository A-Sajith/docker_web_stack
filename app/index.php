<?php

$conn = new mysqli("mysql", "root", "root", "todolist");

$result = $conn->query("SELECT * FROM tasks");

?>

<h1>Todo List</h1>

<form action="add.php" method="post">
    <input type="text" name="task" placeholder="Nouvelle tâche">
    <button type="submit">Ajouter</button>
</form>

<ul>

<?php
while($row = $result->fetch_assoc()){
    echo "<li>".$row['task']." <a href='delete.php?id=".$row['id']."'><button>Supprimer</button></a></li>";
}
?>

</ul>
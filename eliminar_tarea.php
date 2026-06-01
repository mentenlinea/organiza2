<?php

include('db.php');

$id = $_POST['id'];

mysqli_query($conexion, "DELETE FROM tareas WHERE id='$id'");

header("Location: tareas.php");

?>
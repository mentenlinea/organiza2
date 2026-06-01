<?php
include('db.php');

$id = $_POST['id'];

$sql = "SELECT estado FROM tareas WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);

$tarea = mysqli_fetch_assoc($resultado);

if($tarea['estado'] == 'Pendiente'){
    $nuevoEstado = 'Completada';
}else{
    $nuevoEstado = 'Pendiente';
}

mysqli_query($conexion, "UPDATE tareas SET estado='$nuevoEstado' WHERE id=$id");

header("Location: tareas.php");
exit();
?>
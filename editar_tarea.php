<?php
include('db.php');

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$descripcion = $_POST['descripcion'];
$fecha = $_POST['fecha'];
$prioridad = $_POST['prioridad'];

mysqli_query($conexion, "
UPDATE tareas SET
titulo='$titulo',
descripcion='$descripcion',
fecha_entrega='$fecha',
prioridad='$prioridad'
WHERE id='$id'
");

header("Location: tareas.php");
?>
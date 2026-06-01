<?php

include('db.php');

echo "Conexión correcta <br>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $prioridad = $_POST['prioridad'];

    $query = "INSERT INTO tareas
    (id_usuario, titulo, descripcion, fecha_entrega, prioridad, estado)

    VALUES

    ('1', '$titulo', '$descripcion', '$fecha', '$prioridad', 'Pendiente')";

    echo $query;

    $resultado = mysqli_query($conexion, $query);

    if($resultado){

        echo "Tarea guardada";

    }else{

        echo "ERROR MYSQL: " . mysqli_error($conexion);

    }

}

?>
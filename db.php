<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "organiza2";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>
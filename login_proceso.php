<?php

session_start();

include('db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $correo = mysqli_real_escape_string(
        $conexion,
        $_POST['correo']
    );

    $password = $_POST['password'];

    $query = "SELECT * FROM usuarios
    WHERE correo = '$correo'";

    $resultado = mysqli_query($conexion, $query);

    if($resultado && mysqli_num_rows($resultado) > 0){

        $usuario = mysqli_fetch_assoc($resultado);

        if(
            password_verify($password, $usuario['password'])
            || $password === $usuario['password']
        ){

            $_SESSION['usuario_id'] = $usuario['id'];

            $_SESSION['usuario_nombre'] = $usuario['nombre'];

            header("Location: principal.php");

            exit();

        }else{

            die("
            <div class='mensaje-error'>

                <h2>❌ Contraseña incorrecta</h2>

                <p>
                    La contraseña ingresada no es correcta.
                </p>

                <a href='iniciar_sesion.php' class='btn-volver'>
                    Intentar de nuevo
                </a>

            </div>
            ");

        }

    }else{

        die("
        <div class='mensaje-error'>

            <h2>⚠ Correo no registrado</h2>

            <p>
                Este correo no está registrado en Organiza2.
            </p>

            <a href='iniciar_sesion.php' class='btn-volver'>
                Volver
            </a>

        </div>
        ");

    }

}else{

    header("Location: iniciar_sesion.php");

    exit();

}

?>
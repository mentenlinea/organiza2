<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $password = $_POST['contraseña'];

    // Buscar al usuario por correo
    $query = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = mysqli_query($conexion, $query);

    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        
        // Verificar la contraseña (asumiendo que usaste password_hash al registrar)
        if (password_verify($password, $usuario['contraseña'])) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            
            // Si todo está bien, mandarlo al Inicio
            header("Location: Organiza2.php");
        } else {
            echo "Contraseña incorrecta. <a href='iniciar_sesion.php'>Volver</a>";
        }
    } else {
        echo "El correo no está registrado. <a href='iniciar_sesion.php'>Volver</a>";
    }
}
?>
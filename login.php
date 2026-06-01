<?php

include('db.php');

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Organiza2 - Iniciar Sesión</title>

    <style>

        :root{

            --purple:#5e5ce6;
            --bg:#f8f9fb;
            --card:#ffffff;
            --text:#1d1d1f;
            --border:#eeeeee;

        }

        body.dark-mode{

            --bg:#1c1c1e;
            --card:#2c2c2e;
            --text:#ffffff;
            --border:#3a3a3c;

        }

        body{

            margin:0;

            display:flex;

            height:100vh;

            font-family:sans-serif;

            background:var(--bg);

            color:var(--text);

        }

        /* SIDEBAR */

        .sidebar{

            width:220px;

            height:100vh;

            background:var(--card);

            padding:30px 20px;

            position:fixed;

            border-right:1px solid var(--border);

        }

        .nav-item{

            display:block;

            padding:12px;

            margin-bottom:5px;

            text-decoration:none;

            color:var(--text);

            border-radius:10px;

        }

        .nav-item.active{

            background:var(--purple);

            color:white;

        }

        /* LOGIN */

        .login-container{

            margin-left:260px;

            width:calc(100% - 260px);

            display:flex;

            justify-content:center;

            align-items:center;

        }

        .login-card{

            width:400px;

            background:var(--card);

            padding:40px;

            border-radius:25px;

            box-shadow:0 10px 30px rgba(0,0,0,0.05);

        }

        .login-card h1{

            margin-top:0;

        }

        .login-card p{

            color:#888;

            margin-bottom:25px;

        }

        input{

            width:100%;

            padding:12px;

            margin-bottom:20px;

            border:1px solid var(--border);

            border-radius:12px;

            background:var(--bg);

            color:var(--text);

            box-sizing:border-box;

        }

        .btn{

            width:100%;

            padding:14px;

            border:none;

            border-radius:12px;

            background:var(--purple);

            color:white;

            font-weight:bold;

            cursor:pointer;

        }

        .registro{

            margin-top:20px;

            text-align:center;

            font-size:14px;

        }

        .registro a{

            color:var(--purple);

            text-decoration:none;

            font-weight:bold;

        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <h2 style="color:var(--purple)">
            ✓ Organiza2
        </h2>

        <nav>

            <a href="Organiza2.php" class="nav-item">
                🏠 Inicio
            </a>

            <a href="tareas.php" class="nav-item">
                📋 Tareas
            </a>

            <a href="calendario.php" class="nav-item">
                📅 Calendario
            </a>

            <a href="prioridades.php" class="nav-item">
                🔔 Prioridades
            </a>

            <hr>

            <a href="iniciar_sesion.php" class="nav-item active">
                👤 Iniciar sesión
            </a>

            <a href="#" class="nav-item" onclick="toggleDarkMode()">
                🌙 Modo oscuro
            </a>

        </nav>

    </aside>

    <!-- LOGIN -->

    <div class="login-container">

        <div class="login-card">

            <h1>

                Iniciar sesión

            </h1>

            <p>

                Accede a tus tareas y organiza tu tiempo

            </p>

            <form action="login_proceso.php" method="POST">

                <input
                    type="email"
                    name="correo"
                    placeholder="Correo electrónico"
                    required
                >

                <input
                    type="password"
                    name="password"
                    placeholder="Contraseña"
                    required
                >

                <button type="submit" class="btn">

                    Entrar

                </button>

            </form>

            <div class="registro">

                ¿No tienes cuenta?

                <a href="registro.php">

                    Regístrate

                </a>

            </div>

        </div>

    </div>

    <script>

        function toggleDarkMode(){

            document.body.classList.toggle('dark-mode');

            localStorage.setItem(
                'theme',
                document.body.classList.contains('dark-mode')
                ? 'dark'
                : 'light'
            );

        }

        if(localStorage.getItem('theme') === 'dark'){

            document.body.classList.add('dark-mode');

        }

    </script>

</body>

</html>
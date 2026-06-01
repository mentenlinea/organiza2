<?php
include('db.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Organiza2 - Dashboard</title>
</head>
<body>

    <!-- RELOJ -->
    <div id="reloj">00:00:00</div>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <h2 style="color:var(--purple)">
            ✓ Organiza2
        </h2>

        <nav>
            <a href="principal.php" class="nav-item active">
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
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">
        <div class="banner">
            <h2>
                ¡Qué onda!
            </h2>
            <p>
                Tienes tareas pendientes para hoy.
            </p>
        </div>
    </main>

    <style>
        :root{
            --purple:#5e5ce6;
            --bg:#f8f9fa;
            --card:#ffffff;
            --text:#1d1d1f;
            --border:#eeeeee;
        }

        body{
            margin:0;
            display:flex;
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

        /* CONTENIDO */
        .content{
            margin-left:260px;
            width:calc(100% - 260px);
            padding:40px;
        }

        /* BANNER */
        .banner{
            background:var(--purple);
            color:white;
            padding:40px;
            border-radius:25px;
        }

        .banner h2{
            margin-top:0;
        }

        /* RELOJ */
        #reloj{

            font-size: 30px;
            color: black;
            display: inline-block;
            padding: 20px 40px;
            border-radius: 12px;
            text-align: center;

            background-color: #f0f0f0;
            border: 3px solid #000000;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.3);

            position: fixed;
            top: 20px;
            right: 20px;

        }

    </style>

    <script>

function actualizarReloj(){/*No recibe parametro por que no tiene nada dentro del parentesis*/
    const ahora = new Date();/*El date toma la hora del sistema con todo y fecha*/
    let horas = ahora.getHours().toString().padStart(2, '0');/*Variable de tipo privado que va a contener la hora del sistema*/
    /*el padStart va a tomar los dos digitos, va a rellenar a la izquierda con un cero*/
    let minutos = ahora.getMinutes().toString().padStart(2, '0');/*variable que toma los minutos del sistema y los pone en el cuadro*/
    let segundos = ahora.getSeconds().toString().padStart(2, '0');/*variable que toma los segundos del sistema y los pone en el cuadro*/

    const reloj = document.getElementById('reloj'); /*sirve para escoger un elemento del html*/
    reloj.textContent = `${horas}:${minutos}:${segundos}`; /*sirve para actualizar la horas, minutos y segundos*/
}

//Actualizar cada segundo
setInterval(actualizarReloj, 1000);

//Mostrar hora al cargar la pagina
actualizarReloj();

    </script>

</body>
</html>
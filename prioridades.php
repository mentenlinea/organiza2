<?php

include('db.php');

/* ======================================
   CONTAR PRIORIDADES
====================================== */

$alta = mysqli_fetch_assoc(

    mysqli_query(
        $conexion,
        "SELECT COUNT(*) AS total
        FROM tareas
        WHERE prioridad='Alta'"
    )

)['total'];

$media = mysqli_fetch_assoc(

    mysqli_query(
        $conexion,
        "SELECT COUNT(*) AS total
        FROM tareas
        WHERE prioridad='Media'"
    )

)['total'];

$baja = mysqli_fetch_assoc(

    mysqli_query(
        $conexion,
        "SELECT COUNT(*) AS total
        FROM tareas
        WHERE prioridad='Baja'"
    )

)['total'];

/* ======================================
   TAREAS DE ALTA PRIORIDAD
====================================== */

$tareasAlta = mysqli_query(

    $conexion,

    "SELECT *
    FROM tareas
    WHERE prioridad='Alta'
    ORDER BY fecha_entrega ASC
    LIMIT 5"

);

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Organiza2 - Prioridades</title>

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

        *{
            box-sizing:border-box;
        }

        body{

            margin:0;

            display:flex;

            font-family:sans-serif;

            background:var(--bg);

            color:var(--text);

            transition:0.3s;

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

        /* GRID */

        .p-grid{

            display:grid;

            grid-template-columns:repeat(3, 1fr);

            gap:20px;

            margin-bottom:30px;

        }

        /* TARJETAS */

        .p-card{

            background:var(--card);

            padding:25px;

            border-radius:20px;

            border-bottom:5px solid #eee;

            box-shadow:0 4px 10px rgba(0,0,0,0.05);

        }

        .p-card h3{

            margin:0;

            font-size:35px;

        }

        .p-card p{

            margin-top:10px;

            color:#777;

        }

        /* LISTA */

        .lista{

            background:var(--card);

            padding:25px;

            border-radius:20px;

            box-shadow:0 4px 10px rgba(0,0,0,0.05);

        }

        .tarea{

            padding:15px;

            border-bottom:1px solid var(--border);

        }

        .tarea:last-child{

            border:none;

        }

        .fecha{

            font-size:13px;

            color:#888;

            margin-top:5px;

        }

        /* RELOJ */

        #reloj{

            position:fixed;

            top:20px;
            right:20px;

            background:white;

            padding:15px 25px;

            border-radius:15px;

            border:3px solid black;

            font-size:25px;

            font-weight:bold;

            z-index:9999;

        }

        body.dark-mode #reloj{

            background:#2c2c2e;

            color:white;

            border:3px solid white;

        }

    </style>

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

            <a href="Organiza2.php" class="nav-item">
                🏠 Inicio
            </a>

            <a href="tareas.php" class="nav-item">
                📋 Tareas
            </a>

            <a href="calendario.php" class="nav-item">
                📅 Calendario
            </a>

            <a href="prioridades.php" class="nav-item active">
                🔔 Prioridades
            </a>

            <hr>

            <?php if(isset($_SESSION['usuario_id'])): ?>

                <a href="logout.php" class="nav-item" style="color:#ff3b30;">

                    🚪 Cerrar sesión

                </a>

            <?php else: ?>

                <a href="iniciar_sesion.php" class="nav-item">

                    👤 Iniciar sesión

                </a>

            <?php endif; ?>

            <a href="#" class="nav-item" onclick="toggleDarkMode()">

                🌙 Modo oscuro

            </a>

        </nav>

    </aside>

    <!-- CONTENIDO -->

    <main class="content">

        <h2>

            Prioridades Reales

        </h2>

        <!-- TARJETAS -->

        <div class="p-grid">

            <div class="p-card" style="border-color:#ff3b30;">

                <h3>

                    <?php echo $alta; ?>

                </h3>

                <p>

                    Alta prioridad

                </p>

            </div>

            <div class="p-card" style="border-color:#ff9500;">

                <h3>

                    <?php echo $media; ?>

                </h3>

                <p>

                    Media prioridad

                </p>

            </div>

            <div class="p-card" style="border-color:#34c759;">

                <h3>

                    <?php echo $baja; ?>

                </h3>

                <p>

                    Baja prioridad

                </p>

            </div>

        </div>

        <!-- LISTA -->

        <div class="lista">

            <h3>

                Lista de Alta Prioridad

            </h3>

            <?php while($tarea = mysqli_fetch_assoc($tareasAlta)) { ?>

                <div class="tarea">

                    <strong>

                        <?php echo $tarea['titulo']; ?>

                    </strong>

                    <div class="fecha">

                        📅 <?php echo $tarea['fecha_entrega']; ?>

                    </div>

                </div>

            <?php } ?>

        </div>

    </main>

    <script>

        /* DARK MODE */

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

        /* RELOJ */

        const reloj = document.getElementById("reloj");

        function actualizarReloj(){

            const ahora = new Date();

            let horas = ahora.getHours()
                .toString()
                .padStart(2, '0');

            let minutos = ahora.getMinutes()
                .toString()
                .padStart(2, '0');

            let segundos = ahora.getSeconds()
                .toString()
                .padStart(2, '0');

            reloj.innerHTML =
                horas + ":" + minutos + ":" + segundos;

        }

        setInterval(actualizarReloj, 1000);

        actualizarReloj();

    </script>

</body>

</html>
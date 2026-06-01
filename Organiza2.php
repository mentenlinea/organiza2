<?php

include('db.php');

/* CONTADORES */

$p = mysqli_fetch_assoc(
    mysqli_query(
        $conexion,
        "SELECT COUNT(*) AS total
        FROM tareas
        WHERE estado='Pendiente'"
    )
)['total'];

$v = mysqli_fetch_assoc(
    mysqli_query(
        $conexion,
        "SELECT COUNT(*) AS total
        FROM tareas
        WHERE estado='Pendiente'
        AND fecha_entrega = CURDATE()"
    )
)['total'];

$c = mysqli_fetch_assoc(
    mysqli_query(
        $conexion,
        "SELECT COUNT(*) AS total
        FROM tareas
        WHERE estado='Completada'"
    )
)['total'];

/* TAREAS */

$prios = mysqli_query(
    $conexion,
    "SELECT *
    FROM tareas
    WHERE estado='Pendiente'
    ORDER BY prioridad DESC
    LIMIT 3"
);

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Organiza2 - Dashboard</title>

    <style>

        :root{

            --purple:#5e5ce6;
            --bg:#f3f5f9;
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

            background:#7c73ff;

            color:white;

            padding:30px;

            border-radius:25px;

            margin-bottom:25px;

        }

        .banner h1{

            margin:0;

        }

        .banner p{

            margin-top:10px;

        }

        /* TARJETAS */

        .stats{

            display:grid;

            grid-template-columns:repeat(3,1fr);

            gap:20px;

            margin-bottom:25px;

        }

        .stat-card{

            background:var(--card);

            padding:25px;

            border-radius:20px;

            border:1px solid var(--border);

            text-align:center;

        }

        .stat-card h2{

            margin:0;

            font-size:40px;

            color:var(--purple);

        }

        /* PRIORIDADES */

        .priority-section{

            background:var(--card);

            padding:25px;

            border-radius:20px;

        }

        .task-row{

            display:flex;

            justify-content:space-between;

            padding:15px 0;

            border-bottom:1px solid var(--border);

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

            <a href="Organiza2.php" class="nav-item active">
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

            <a href="#" class="nav-item" onclick="toggleDarkMode()">
                🌙 Modo oscuro
            </a>

        </nav>

    </aside>

    <!-- CONTENIDO -->

    <main class="content">

        <!-- BANNER -->

        <div class="banner">

            <h1>

                Organiza y relájate

            </h1>

            <p>

                Las tareas se actualizan solas al guardarlas.

            </p>

        </div>

        <!-- ESTADÍSTICAS -->

        <div class="stats">

            <div class="stat-card">

                <h2>

                    <?php echo $p; ?>

                </h2>

                <p>

                    Pendientes

                </p>

            </div>

            <div class="stat-card">

                <h2>

                    <?php echo $v; ?>

                </h2>

                <p>

                    Por vencer

                </p>

            </div>

            <div class="stat-card">

                <h2>

                    <?php echo $c; ?>

                </h2>

                <p>

                    Completadas

                </p>

            </div>

        </div>

        <!-- TAREAS -->

        <div class="priority-section">

            <h3>

                Tareas prioritarias

            </h3>

            <?php while($r = mysqli_fetch_assoc($prios)) { ?>

                <div class="task-row">

                    <span>

                        <?php echo $r['titulo']; ?>

                    </span>

                    <span>

                        <?php echo $r['fecha_entrega']; ?>

                    </span>

                </div>

            <?php } ?>

        </div>

    </main>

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
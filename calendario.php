<?php 
include('db.php'); 

// 1. Lógica para cambiar de mes
$mes = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');
$anio = isset($_GET['anio']) ? (int)$_GET['anio'] : (int)date('Y');

// Ajustar si nos pasamos de diciembre o bajamos de enero
if ($mes > 12) { $mes = 1; $anio++; }
if ($mes < 1) { $mes = 12; $anio--; }

// Nombres de meses en español
$meses_es = [1=>"Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
$nombreMes = $meses_es[$mes] . " " . $anio;

// 2. Consultar tareas SOLO del mes y año seleccionados
$query_tareas = mysqli_query($conexion, "SELECT titulo, fecha_entrega FROM tareas WHERE MONTH(fecha_entrega) = '$mes' AND YEAR(fecha_entrega) = '$anio'");

$eventos = [];
while($t = mysqli_fetch_assoc($query_tareas)) {
    $dia = (int)date('j', strtotime($t['fecha_entrega']));
    $eventos[$dia][] = $t;
}

// 3. Calcular fechas para los botones de navegación
$prev_mes = $mes - 1; $prev_anio = $anio;
$next_mes = $mes + 1; $next_anio = $anio;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Organiza2 - Calendario Dinámico</title>
    <style>
        :root { --purple: #5e5ce6; --bg: #f8f9fb; --card: #ffffff; --text: #1d1d1f; --border: #eeeeee; }
        body.dark-mode { --bg: #1c1c1e; --card: #2c2c2e; --text: #ffffff; --border: #3a3a3c; }
        body { font-family: sans-serif; margin: 0; display: flex; background: var(--bg); color: var(--text); transition: 0.3s; }
        
        .sidebar { width: 220px; background: var(--card); height: 100vh; padding: 30px 20px; position: fixed; border-right: 1px solid var(--border); }
        .nav-item { display: block; padding: 12px; color: var(--text); text-decoration: none; border-radius: 10px; margin-bottom: 5px; opacity: 0.8; }
        .nav-item.active { background: var(--purple); color: white; opacity: 1; }

        .content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .calendar-card { background: var(--card); border-radius: 20px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        
        .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-nav { background: none; border: 1px solid var(--border); color: var(--text); padding: 8px 15px; border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .btn-nav:hover { background: var(--purple); color: white; }

        .calendar-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .calendar-table th { padding: 15px; color: #888; border-bottom: 1px solid var(--border); }
        .calendar-table td { border: 1px solid var(--border); height: 100px; vertical-align: top; padding: 8px; }
        
        .day-num { font-weight: bold; font-size: 0.85rem; margin-bottom: 5px; display: block; }
        .event { font-size: 0.7rem; padding: 3px 6px; border-radius: 4px; background: #f0f0ff; color: var(--purple); margin-bottom: 2px; border-left: 3px solid var(--purple); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        body.dark-mode .event { background: #3a3a4c; color: #a2a1ff; }
        #reloj{ font-size: 20px; color: black; display: inline-block; padding: 20px 40px; border-radius: 12px; text-align: center;     position: fixed; top: 30px; right: 100px;}
        body.dark-mode #reloj{ color: white;}
    </style>
</head>
<body>

    <p id="reloj"></p>

    <aside class="sidebar">
    <h2 style="color:var(--purple)">✓ Organiza2</h2>
    <nav>
        <a href="Organiza2.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'principal.php') ? 'active' : ''; ?>">🏠 Inicio</a>
        <a href="tareas.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'tareas.php') ? 'active' : ''; ?>">📋 Tareas</a>
        <a href="calendario.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'calendario.php') ? 'active' : ''; ?>">📅 Calendario</a>
        <a href="prioridades.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'prioridades.php') ? 'active' : ''; ?>">🔔 Prioridades</a>
        
        <hr style="border: 0; border-top: 1px solid var(--border); margin: 20px 0;">

        <?php if(isset($_SESSION['usuario_id'])): ?>
            <a href="logout.php" class="nav-item" style="color: #ff3b30;">🚪 Cerrar sesión</a>
        <?php else: ?>
            <a href="iniciar_sesion.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'active' : ''; ?>">
                👤 Iniciar sesión
            </a>
        <?php endif; ?>

        <a href="#" class="nav-item" onclick="toggleDarkMode()">
            🌙 <span id="modeText">Modo oscuro</span>
        </a>
    </nav>
</aside>
    <main class="content">
        <div class="calendar-card">
            <div class="calendar-header">
                <div>
                    <a href="?mes=<?php echo $prev_mes; ?>&anio=<?php echo $prev_anio; ?>" class="btn-nav">< Anterior</a>
                    <a href="?mes=<?php echo $next_mes; ?>&anio=<?php echo $next_anio; ?>" class="btn-nav">Siguiente ></a>
                </div>

                <h2 style="margin:0;"><?php echo $nombreMes; ?></h2>
                <a href="calendario.php" class="btn-nav">Hoy</a>
            </div>

            <table class="calendar-table">
                <thead>
                    <tr><th>Lun</th><th>Mar</th><th>Mié</th><th>Jue</th><th>Vie</th><th>Sáb</th><th>Dom</th></tr>
                </thead>
                <tbody>
                    <?php
                    $primerDia = date('N', strtotime("$anio-$mes-01"));
                    $diasEnMes = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
                    $diaActual = 1;

                    for ($i = 0; $i < 6; $i++) {
                        echo "<tr>";
                        for ($j = 1; $j <= 7; $j++) {
                            echo "<td>";
                            if (($i == 0 && $j < $primerDia) || $diaActual > $diasEnMes) {
                                // Vacío
                            } else {
                                echo "<span class='day-num'>$diaActual</span>";
                                if (isset($eventos[$diaActual])) {
                                    foreach ($eventos[$diaActual] as $tarea) {
                                        echo "<div class='event' title='{$tarea['titulo']}'>{$tarea['titulo']}</div>";
                                    }
                                }
                                $diaActual++;
                            }
                            echo "</td>";
                        }
                        echo "</tr>";
                        if ($diaActual > $diasEnMes) break;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>



    <script>
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        }
        if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');

        function actualizarReloj(){
        const ahora = new Date();
        let horas = ahora.getHours().toString().padStart(2, '0');
        let minutos = ahora.getMinutes().toString().padStart(2, '0');
        let segundos = ahora.getSeconds().toString().padStart(2, '0');

        const reloj = document.getElementById('reloj');
        reloj.textContent = `${horas}:${minutos}:${segundos}`;
    }

        //Actualizar cada segundo
        setInterval(actualizarReloj, 1000);

        //Mostrar hora al cargar la pagina
        actualizarReloj();
    </script>
</body>
</html>
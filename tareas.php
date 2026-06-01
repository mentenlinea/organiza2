<?php  
include('db.php'); 

$res = mysqli_query($conexion, "SELECT * FROM tareas ORDER BY id_tarea DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organiza2 - Mis Tareas</title>

    <link rel="stylesheet" href="tareas.css">
</head>

<body>

    <aside class="sidebar">

        <h2 style="color:var(--purple)">✓ Organiza2</h2>

        <nav>

            <a href="Organiza2.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'Organiza2.php') ? 'active' : ''; ?>">
                🏠 Inicio
            </a>

            <a href="tareas.php" class="nav-item active">
                📋 Tareas
            </a>

            <a href="calendario.php" class="nav-item">
                📅 Calendario
            </a>

            <a href="prioridades.php" class="nav-item">
                🔔 Prioridades
            </a>

            <hr>

            <?php if(isset($_SESSION['usuario_id'])): ?>

                <a href="logout.php" class="nav-item cerrar">
                    🚪 Cerrar sesión
                </a>

            <?php else: ?>

                <a href="iniciar_sesion.php" class="nav-item">
                    👤 Iniciar sesión
                </a>

            <?php endif; ?>

            <a href="#" class="nav-item" onclick="toggleDarkMode()">
                🌙 <span id="modeText">Modo oscuro</span>
            </a>

        </nav>

    </aside>

    <main class="content">

        <div class="header-flex">

            <h2>Mis Tareas</h2>

            <button class="btn-add" onclick="openModal()">
                + Nueva Tarea
            </button>

        </div>

        <div id="taskList">

            <?php while($tarea = mysqli_fetch_assoc($res)) { ?>

                <div class="task-card">

                    <div class="task-info">

                        <h4>
                            <?php echo htmlspecialchars($tarea['titulo']); ?>
                        </h4>

                        <p class="descripcion">
                            <?php echo htmlspecialchars($tarea['descripcion']); ?>
                        </p>

                        <p class="datos">

                            📅 <?php echo $tarea['fecha_entrega']; ?>

                            |

                            🔔 <?php echo $tarea['prioridad']; ?>

                            |

                            ⚠️ <?php echo $tarea['advertencia']; ?>

                        </p>

                    </div>

                    <div class="task-buttons">

                        <form action="cambiar_estado.php" method="POST">

                            <input type="hidden" name="id" value="<?php echo $tarea['id_tarea']; ?>">

                            <button 
                                type="submit"
                                class="status-badge"
                                style="background:
                                <?php echo ($tarea['estado'] == 'Pendiente') ? '#ff9500' : '#34c759'; ?>;"
                            >

                                <?php echo $tarea['estado']; ?>

                            </button>

                        </form>

                        <button 
                            class="btn-add"

                            onclick="editarTarea(
                                '<?php echo $tarea['id_tarea']; ?>',
                                '<?php echo htmlspecialchars($tarea['titulo']); ?>',
                                '<?php echo htmlspecialchars($tarea['descripcion']); ?>',
                                '<?php echo $tarea['fecha_entrega']; ?>',
                                '<?php echo $tarea['prioridad']; ?>',
                                '<?php echo $tarea['advertencia']; ?>'
                            )"
                        >

                            ✏️ Editar

                        </button>

                        <form action="eliminar_tarea.php" method="POST">

                            <input type="hidden" name="id" value="<?php echo $tarea['id_tarea']; ?>">

                            <button type="submit" class="btn-delete">

                                🗑 Eliminar

                            </button>

                        </form>

                    </div>

                </div>

            <?php } ?>

        </div>

    </main>

    <!-- MODAL NUEVA -->
    <div id="taskModal" class="modal">

        <div class="modal-content">

            <h3>Nueva Tarea</h3>

            <form action="guardar_tarea.php" method="POST">

                <input type="text" name="titulo" placeholder="Título" required>

                <input type="text" name="descripcion" placeholder="Descripción">

                <input type="date" name="fecha" required>

                <select name="prioridad">

                    <option value="Baja">Baja</option>
                    <option value="Media">Media</option>
                    <option value="Alta">Alta</option>
                    <option value="Urgente">Urgente</option>

                </select>

                <input type="text" name="advertencia" placeholder="Advertencia">

                <button type="submit" class="btn-add full">
                    Guardar tarea
                </button>

            </form>

            <button onclick="closeModal()" class="btn-cancel">
                Cancelar
            </button>

        </div>

    </div>

    <!-- MODAL EDITAR -->
    <div id="editModal" class="modal">

        <div class="modal-content">

            <h3>Editar tarea</h3>

            <form action="actualizar_tarea.php" method="POST">

                <input type="hidden" name="id" id="edit_id">

                <input type="text" name="titulo" id="edit_titulo" required>

                <input type="text" name="descripcion" id="edit_descripcion">

                <input type="date" name="fecha" id="edit_fecha" required>

                <select name="prioridad" id="edit_prioridad">

                    <option value="Baja">Baja</option>
                    <option value="Media">Media</option>
                    <option value="Alta">Alta</option>
                    <option value="Urgente">Urgente</option>

                </select>

                <input type="text" name="advertencia" id="edit_advertencia">

                <button type="submit" class="btn-add full">
                    Guardar cambios
                </button>

            </form>

            <button onclick="cerrarEditar()" class="btn-cancel">
                Cancelar
            </button>

        </div>

    </div>

    <div id="reloj">00:00:00</div>

    <script>

        function openModal(){

            document.getElementById('taskModal').style.display = 'block';

        }

        function closeModal(){

            document.getElementById('taskModal').style.display = 'none';

        }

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


        function editarTarea(id, titulo, descripcion, fecha, prioridad, advertencia){

            document.getElementById("edit_id").value = id;
            document.getElementById("edit_titulo").value = titulo;
            document.getElementById("edit_descripcion").value = descripcion;
            document.getElementById("edit_fecha").value = fecha;
            document.getElementById("edit_prioridad").value = prioridad;
            document.getElementById("edit_advertencia").value = advertencia;

            document.getElementById("editModal").style.display = "block";

        }

        function cerrarEditar(){

            document.getElementById("editModal").style.display = "none";

        }

        function actualizarReloj(){

            const ahora = new Date();

            let horas = ahora.getHours().toString().padStart(2, '0');
            let minutos = ahora.getMinutes().toString().padStart(2, '0');
            let segundos = ahora.getSeconds().toString().padStart(2, '0');

            document.getElementById('reloj').textContent =
                `${horas}:${minutos}:${segundos}`;

        }

        setInterval(actualizarReloj, 1000);

        actualizarReloj();

    </script>

</body>
</html>
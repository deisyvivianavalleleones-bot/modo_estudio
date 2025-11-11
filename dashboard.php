<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// 🚨 Si no hay sesión activa, redirige al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

// Si hay usuario logueado, mostramos su nombre
$nombre = $_SESSION['nombre'];

// Cargar las tareas del usuario
$tareas = obtenerTareas($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Estudio - Panel</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="js/todo.js"></script>
<script src="js/schedule.js"></script>

</head>
<body>

<header>
    <nav class="menu">
  <a href="dashboard.php" class="activo">📝 Tareas</a>
  <a href="horario.php">📅 Horario</a>
</nav>

    <h1>📘 Modo Estudio</h1>
    <div class="usuario">
        <span>👋 Hola, <strong><?= htmlspecialchars($nombre) ?></strong></span>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="logout.php" class="logout">Cerrar sesión</a>
        <?php endif; ?>
    </div>
</header>


 <main id="panel-estudio">

    <!-- ===================== TO-DO LIST ===================== -->
    <section id="seccion-tareas" class="panel visible">
        <h2>🗒️ Mis Tareas</h2>

        <form method="POST" action="tareas.php" class="form-tarea">
            <input type="text" name="titulo" placeholder="Nueva tarea..." required>
            <textarea name="descripcion" placeholder="Descripción (opcional)"></textarea>
            <input type="date" name="fecha_entrega" required>
            <input type="time" name="hora_entrega" placeholder="Hora (opcional)">
            <button type="submit" name="agregar">Agregar</button>
        </form>

 <div class="notas-container">
    <?php if (empty($tareas)): ?>
        <p>No hay tareas todavía ✨</p>
    <?php else: ?>
        <?php foreach ($tareas as $t): ?>
            <div class="tarea-linea <?= $t['completada'] ? 'completada' : '' ?>">
                <form method="POST" action="tareas.php" class="form-check">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <input type="checkbox" name="completada" onchange="this.form.submit()" <?= $t['completada'] ? 'checked' : '' ?>>
                </form>

                <div class="nota" data-id="<?= $t['id'] ?>" data-descripcion="<?= htmlspecialchars($t['descripcion']) ?>" data-fecha="<?= htmlspecialchars($t['fecha_entrega']) ?>">
                    <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                    <?php if (!empty($t['descripcion'])): ?>
                        <p class="descripcion"><?= htmlspecialchars($t['descripcion']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>



        <!-- Panel lateral de detalle -->
        <aside id="detalle-tarea" class="oculto">
            <h3 id="detalle-titulo"></h3>
            <p id="detalle-descripcion"></p>
            <p><strong>Entrega:</strong> <span id="detalle-fecha"></span></p>
        </aside>
    </section>

  
</main>

<script src="js/app.js"></script>
<script src="js/notificaciones.js"></script>
</body>
</html>

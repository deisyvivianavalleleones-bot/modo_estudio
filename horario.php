<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (!isset($_SESSION['usuario_id'])) header("Location: index.php");

$usuario_id = $_SESSION['usuario_id'];
$tareas = obtenerTareas($usuario_id);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Horario - Modo Estudio</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
    .vista-selector { display:flex; gap:10px; margin:10px 0; }
    .calendario { display:grid; grid-template-columns: repeat(7,1fr); gap:5px; }
    .dia { background:#e0f2fe; border-radius:8px; padding:10px; min-height:100px; position:relative; }
    .tarea-mini { font-size:0.8em; background:#fff; border-radius:6px; margin:2px 0; padding:2px 5px; }
    .punto { width:6px; height:6px; background:#2563eb; border-radius:50%; position:absolute; bottom:5px; left:50%; transform:translateX(-50%); }
  </style>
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

<main>
  <div class="vista-selector">
    <button id="btn-semanal">Semanal</button>
    <button id="btn-mensual">Mensual</button>
  </div>

  <section id="vista-semanal" class="calendario">
    <?php
    $dias = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
    foreach ($dias as $d) {
        echo "<div class='dia'><strong>$d</strong>";
        foreach ($tareas as $t) {
            $fecha = date('l', strtotime($t['fecha_entrega']));
            if (strcasecmp($d, strftime('%A', strtotime($t['fecha_entrega']))) == 0) {
                echo "<div class='tarea-mini'>" . htmlspecialchars($t['titulo']) . "</div>";
            }
        }
        echo "</div>";
    }
    ?>
  </section>

  <section id="vista-mensual" class="calendario" style="display:none;">
    <?php
    $diasMes = date('t');
    for ($i = 1; $i <= $diasMes; $i++) {
        $fechaDia = date('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
        echo "<div class='dia'><small>$i</small>";
        foreach ($tareas as $t) {
            if ($t['fecha_entrega'] == $fechaDia) echo "<div class='punto'></div>";
        }
        echo "</div>";
    }
    ?>
  </section>
</main>

<script>
document.getElementById("btn-semanal").onclick = () => {
  document.getElementById("vista-semanal").style.display = "grid";
  document.getElementById("vista-mensual").style.display = "none";
};
document.getElementById("btn-mensual").onclick = () => {
  document.getElementById("vista-semanal").style.display = "none";
  document.getElementById("vista-mensual").style.display = "grid";
};
</script>

</body>
</html>
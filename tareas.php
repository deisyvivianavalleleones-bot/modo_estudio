<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';
verificarSesion();

// Agregar tarea
if (isset($_POST['agregar'])) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $fecha = $_POST['fecha_entrega'];

    agregarTarea($_SESSION['usuario_id'], $titulo, $descripcion, $fecha);
    header("Location: dashboard.php");
    exit;
}

// Marcar o desmarcar tarea
if (isset($_POST['id']) && isset($_POST['completada'])) {
    $id = (int)$_POST['id'];
    actualizarEstadoTarea($id, 1);
    marcarParaEliminacion($id); // 👈 nueva función
    header("Location: dashboard.php");
    exit;
}

// Desmarcar
if (isset($_POST['id']) && !isset($_POST['completada'])) {
    $id = (int)$_POST['id'];
    actualizarEstadoTarea($id, 0);
    cancelarEliminacion($id); // 👈 nueva función
    header("Location: dashboard.php");
    exit;
}

// Limpieza automática (cada carga elimina completadas con +24h)
eliminarTareasAntiguas($_SESSION['usuario_id']);
?>

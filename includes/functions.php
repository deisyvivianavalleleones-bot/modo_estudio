<?php
require_once 'db.php';

/**
 * Obtiene todas las tareas del usuario logueado
 */
function obtenerTareas($usuario_id) {
    global $conn;
    $sql = "SELECT * FROM tareas WHERE usuario_id = ? ORDER BY fecha_entrega ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Agrega una nueva tarea
 */
function agregarTarea($usuario_id, $titulo, $descripcion, $fecha_entrega) {
    global $conn;
    $sql = "INSERT INTO tareas (usuario_id, titulo, descripcion, fecha_entrega) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $usuario_id, $titulo, $descripcion, $fecha_entrega);
    return $stmt->execute();
}

/**
 * Marca una tarea como completada o no completada
 */
function actualizarEstadoTarea($id_tarea, $completada) {
    global $conn;
    $sql = "UPDATE tareas SET completada = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $completada, $id_tarea);
    return $stmt->execute();
}

/**
 * Elimina una tarea
 */
function eliminarTarea($id_tarea) {
    global $conn;
    $sql = "DELETE FROM tareas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_tarea);
    return $stmt->execute();
}/**
 * Marca la hora de completado para futura eliminación
 */
function marcarParaEliminacion($id_tarea) {
    global $conn;
    $sql = "UPDATE tareas SET fecha_completada = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_tarea);
    $stmt->execute();
}

/**
 * Si se desmarca, borramos la fecha de completado
 */
function cancelarEliminacion($id_tarea) {
    global $conn;
    $sql = "UPDATE tareas SET fecha_completada = NULL WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_tarea);
    $stmt->execute();
}

/**
 * Elimina las tareas completadas hace más de 24 horas
 */
function eliminarTareasAntiguas($usuario_id) {
    global $conn;
    $sql = "DELETE FROM tareas WHERE usuario_id = ? AND completada = 1 AND fecha_completada < (NOW() - INTERVAL 1 DAY)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
}

?>

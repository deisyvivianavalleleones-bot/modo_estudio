<?php
session_start();

// Verifica si el usuario está logueado
function verificarSesion() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: index.php");
        exit;
    }
}

// Cierra la sesión del usuario
function cerrarSesion() {
    session_unset(); // Limpia variables
    session_destroy(); // Destruye la sesión
    header("Location: index.php");
    exit;
}

?>

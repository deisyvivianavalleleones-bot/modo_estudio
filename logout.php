<?php
session_start();

// Elimina todas las variables de sesión
$_SESSION = array();

// Si existe una cookie de sesión, la elimina también
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruye completamente la sesión
session_destroy();

// 🔁 Redirige a la página principal (index.php)
header("Location: index.php");
exit();
?>

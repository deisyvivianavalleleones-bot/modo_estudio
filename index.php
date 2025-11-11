<?php
session_start();
require_once 'includes/db.php'; // conexión a la base de datos

// Si ya hay sesión iniciada, redirige al panel
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

// --- REGISTRO DE USUARIO ---
if (isset($_POST['registro'])) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "⚠️ Ese correo ya está registrado.";
    } else {
        $sql = "INSERT INTO usuarios (nombre, correo, clave) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $correo, $clave);

        if ($stmt->execute()) {
            $_SESSION['usuario_id'] = $stmt->insert_id;
            $_SESSION['nombre'] = $nombre;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "⚠️ Ocurrió un error al registrarse.";
        }
    }
}

// --- INICIO DE SESIÓN ---
if (isset($_POST['login'])) {
    $correo = trim($_POST['correo']);
    $clave = $_POST['clave'];

    $sql = "SELECT id, nombre, clave FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $nombre, $hash);
        $stmt->fetch();

        if (password_verify($clave, $hash)) {
            $_SESSION['usuario_id'] = $id;
            $_SESSION['nombre'] = $nombre;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "❌ Contraseña incorrecta.";
        }
    } else {
        $error = "❌ No existe una cuenta con ese correo.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Estudio - Iniciar sesión</title>
   <link rel="stylesheet" href="css/estilo.css">
   
</head>

<body>

<div class="container">
    <h1>📚 Modo Estudio</h1>
    <p class="subtitulo">Organiza tus clases, tareas y recordatorios.</p>

    <?php if (isset($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <div class="formulario">
        <form method="POST" class="login">
            <h2>Iniciar sesión</h2>
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <button type="submit" name="login">Entrar</button>
        </form>

        <form method="POST" class="registro">
            <h2>Registrarse</h2>
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="password" name="clave" placeholder="Crea una contraseña" required>
            <button type="submit" name="registro">Crear cuenta</button>
        </form>
    </div>

    <div class="explorar">
        <p>¿Solo quieres probar?</p>
        <a href="dashboard.php" class="btn-explorar">Entrar sin cuenta</a>
    </div>
</div>

</body>
</html>

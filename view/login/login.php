<?php
// view/login/login.php
include_once( __DIR__ . '/../../config/config.php');
include_once(BASE_PATH . 'view/header/header.php'); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>view/login/style.css">
</head>
<body>

<!-- Fondo interactivo -->
<div id="particles-js"></div>

<!-- Contenedor del formulario -->
<div class="login-container">
    <h2>Iniciar Sesión</h2>
    <form id="loginForm">
        <div class="input-group">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required autocomplete="off">
        </div>

        <div class="input-group">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required autocomplete="off">
        </div>

        <button type="button" id="loginButton" class="btn-login">Acceder</button>

        <p class="register-link">
            ¿No tienes cuenta? <a href="<?= BASE_URL ?>view/login/register.php">Regístrate aquí</a>
        </p>
    </form>

    <br>
        <div id="errorMessages" class="alert alert-danger" style="display: none;"></div> <!-- Contenedor de errores -->
    </div>

</div>



<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<!-- Script del fondo interactivo -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script src="<?= BASE_URL ?>view/login/particles-config.js"></script>

<!-- Script para validación y fetch -->
<script src="<?= BASE_URL ?>view/login/login_script.js"></script>

</body>
</html>

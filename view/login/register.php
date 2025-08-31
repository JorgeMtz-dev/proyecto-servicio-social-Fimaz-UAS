<?php
// view/login/register.php
include_once(__DIR__ . '/../../config/config.php');
include_once(BASE_PATH . 'view/header/header.php'); 
//session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>view/login/style.css">
</head>
<body>

<!-- Fondo interactivo -->
<div id="particles-js"></div>

<!-- Contenedor del formulario -->
<div class="login-container">
    <h2>Registrarse</h2>
    <!-- Contenedor del formulario -->

    <!-- Campos del formulario aquí... -->
</form>

<form id="registerForm">
    <div class="input-group input-group-half">
        <label for="first_name">Nombre(s):</label>
        <input type="text" id="first_name" name="first_name" required autocomplete="off">
    </div>
    
    <div class="input-group input-group-half">
        <label for="last_name">Apellido(s):</label>
        <input type="text" id="last_name" name="last_name" required autocomplete="off">
    </div>
    
    <div class="input-group">
        <label for="username">Usuario:</label>
        <input type="text" id="username" name="username" required autocomplete="off">
    </div>
    
    <div class="input-group">
        <label for="email">Correo:</label>
        <input type="email" id="email" name="email" required autocomplete="off">
    </div>
    
    <div class="input-group">
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required autocomplete="off">
    </div>
    
    <div class="input-group">
        <label for="confirm_password">Confirmar Contraseña:</label>
        <input type="password" id="confirm_password" name="confirm_password" required autocomplete="off">
    </div>
    
    <button type="button" class="btn-login" onclick="registerUser('<?= BASE_URL ?>')">
        Registrar
    </button>

    
    <p class="register-link">
        ¿Ya tienes cuenta? <a href="<?= BASE_URL ?>view/login/login.php">Inicia sesión aquí</a>
    </p>
</form>

<br>
<div id="errorMessages" class="alert alert-danger" style="display: none;"></div> <!-- Contenedor de errores -->
</div>

<!-- Scripts -->
<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script src="<?= BASE_URL ?>view/login/particles-config.js"></script>
<script src="<?= BASE_URL ?>view/login/register_script.js"></script>

</body>
</html>

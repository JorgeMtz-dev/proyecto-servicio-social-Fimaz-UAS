<?php
// controller/logout.php

require_once __DIR__ . '/../config/config.php';
session_start();

// Eliminar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Redireccionar al login
header("Location: " . BASE_URL . "view/login/login.php");
exit;
?>

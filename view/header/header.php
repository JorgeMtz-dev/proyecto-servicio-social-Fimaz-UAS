<?php
// view/header/header.php
include_once( __DIR__ . '/../../config/config.php');
//
session_start();

// Obtener la página actual
$current_page_name = basename($_SERVER['PHP_SELF']);
$login_filename = 'login.php';
$register_filename = 'register.php';

if(!isset($_SESSION['id_usuario']))
    if ($current_page_name !== $login_filename && $current_page_name !== $register_filename) {
        header("Location: " . BASE_URL . "view/login/" . $login_filename);
        exit(); 
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicacion</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>view/header/style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <!-- <img src="<?= BASE_URL ?>view/img/logo.png" alt="Logo"> -->
        <span class="app-name">Aplicacion</span>
    </div>
    <nav class="nav">
        <ul>
            <li><a href="<?= BASE_URL ?>index.php" class="<?= $pagina == 'index' ? 'active' : '' ?>">Inicio</a></li>
            <li><a href="<?= BASE_URL ?>view/ranking/ranking.php" class="<?= $pagina == 'ranking' ? 'active' : '' ?>">Ranking</a></li>
            <li><a href="<?= BASE_URL ?>view/tienda/tienda.php" class="<?= $pagina == 'tienda' ? 'active' : '' ?>">Tienda</a></li>
            <li>
                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <div class="logo">
                        <img src="<?= BASE_URL . 'view/' . $_SESSION['icono'] ?>" alt="Logo">
                        <a href="<?= BASE_URL ?>view/perfil/perfil.php" class="<?= $pagina == 'perfil' ? 'active' : '' ?>"> <?=$_SESSION['usuario']?> </a>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>view/login/login.php" class="<?= ($pagina == 'login' || $pagina == 'register') ? 'active' : '' ?>">Iniciar sesión</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>
</header>

</body>
</html>

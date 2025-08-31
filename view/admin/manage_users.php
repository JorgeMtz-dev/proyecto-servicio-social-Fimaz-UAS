<?php
// view/admin/manage_users.php
require_once(__DIR__ . '/../../config/config.php');
// No es necesario incluir header.php aquí si esta vista se carga dentro del #content-area del dashboard.php
// Si se carga de forma independiente, sí necesitarías:
// require_once(BASE_PATH . 'view/header/header.php');
require_once(BASE_PATH . 'model/userModel.php');

// Verificar si el usuario es administrador (si se carga independientemente)
// if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
//     echo "<p class='error-message'>Acceso denegado.</p>";
//     exit();
// }

$database = new Database();
$userModel = new UserModel($database);

$usersWithProgress = $userModel->getUsersWithProgressDetails();
?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/admin/style-manage-users.css">
<!-- Font Awesome para iconos (opcional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="manage-users-container">
    <h2><i class="fas fa-users-cog"></i> Administrar Progreso de Usuarios</h2>

    <?php if (empty($usersWithProgress)): ?>
        <p class="no-users-message">No hay usuarios (o usuarios con progreso) para mostrar.</p>
    <?php else: ?>
        <div class="user-cards-grid">
            <?php foreach ($usersWithProgress as $user): ?>
                <div class="user-progress-card">
                    <div class="user-info">
                        <img src="<?= BASE_URL . htmlspecialchars($user['icono'] ?: 'view/img/icons/default.png') ?>" 
                             alt="Icono de <?= htmlspecialchars($user['usuario']) ?>" 
                             class="user-icon-admin"
                             onerror="this.onerror=null;this.src='<?= BASE_URL ?>view/img/icons/default.png';">
                        <div class="user-details">
                            <h3 class="user-fullname"><?= htmlspecialchars($user['nombre'] . ' ' . $user['apellido']) ?></h3>
                            <p class="user-username">@<?= htmlspecialchars($user['usuario']) ?></p>
                        </div>
                        <span class="completed-count" title="Módulos completados">
                            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($user['modulos_completados_count']) ?>
                        </span>
                    </div>
                    
                    <h4>Módulos Completados:</h4>
                    <?php if (empty($user['completed_modules_details'])): ?>
                        <p class="no-modules-completed">Aún no ha completado ningún módulo.</p>
                    <?php else: ?>
                        <ul class="completed-modules-list">
                            <?php foreach ($user['completed_modules_details'] as $module): ?>
                                <li class="completed-module-item" title="<?= htmlspecialchars($module['titulo']) ?>">
                                    <i class="fas fa-book-open"></i>
                                    <span><?= htmlspecialchars(mb_strimwidth($module['titulo'], 0, 25, "...")) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <!-- Aquí podrías añadir botones de acción por usuario si los necesitas en el futuro -->
                    <!-- <div class="user-actions">
                        <button>Ver Perfil</button>
                        <button>Editar Progreso</button>
                    </div> -->
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

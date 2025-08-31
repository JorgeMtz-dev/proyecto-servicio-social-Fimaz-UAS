
<?php
// view/user/dashboard.php

// Incluir configuración y modelos necesarios
// NOTA: Asumimos que el index.php principal ya incluyó config.php y header.php
include_once( __DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'model/moduleModel.php');
require_once(BASE_PATH . 'model/userModel.php');
include_once(BASE_PATH . 'view/header/header.php'); 

// Redirigir si no hay sesión de usuario
if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "view/login/login.php");
    exit();
}

// --- LÓGICA PARA OBTENER Y PROCESAR MÓDULOS ---
$database = new Database();
$moduleModel = new ModuleModel($database);
$userModel = new UserModel($database);
$id_usuario = $_SESSION['id_usuario'];
$todosLosModulos = $moduleModel->listarModulos();
$modulosCompletadosIds = $userModel->getCompletedModules($id_usuario); // Asumo que esta función ya existe en userModel.php

$currentModuleId = null;
$primerModuloNoCompletadoEncontrado = false;

if (!empty($todosLosModulos)) {
    foreach ($todosLosModulos as $modulo) {
        if (!in_array($modulo['id_modulo'], $modulosCompletadosIds)) {
            $currentModuleId = $modulo['id_modulo'];
            $primerModuloNoCompletadoEncontrado = true;
            break;
        }
    }
    // Si todos están completados, el último podría ser considerado "actual" para reintentar, o ninguno.
    // Por ahora, si todos están completados, $currentModuleId será el del último módulo si se desea reintentar,
    // o null si no hay más módulos "en progreso".
    // Si $primerModuloNoCompletadoEncontrado es false y $todosLosModulos no está vacío,
    // significa que todos los módulos están completados.
    if (!$primerModuloNoCompletadoEncontrado && !empty($todosLosModulos)) {
        // Opcional: permitir reintentar el último, o dejar $currentModuleId como null.
        // Para este ejemplo, dejaremos $currentModuleId como estaba (el último no completado, o null si todos lo están).
    }
}

?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/user/style-dashboard.css">

<div class="dashboard-container">
    <h1>Tus Módulos de Aprendizaje</h1>
    <div class="modules-grid">

        <?php if (empty($todosLosModulos)): ?>
            <p>Aún no hay módulos disponibles. ¡Vuelve pronto!</p>
        <?php else: ?>
            <?php foreach ($todosLosModulos as $modulo):
                
                $statusClass = '';
                $statusText = '';
                $isLocked = false;
                $isClickable = false;
                $linkUrl = '#'; // Enlace por defecto

                if (in_array($modulo['id_modulo'], $modulosCompletadosIds)) {
                    $statusClass = 'status-correcto';
                    $statusText = 'Completado';
                    $isClickable = true; // Permitir reintentar módulos completados
                    $linkUrl = BASE_URL . 'view/user/modulo.php?id_modulo=' . $modulo['id_modulo'];
                } elseif ($modulo['id_modulo'] == $currentModuleId) {
                    $statusClass = 'status-en-progreso';
                    $statusText = 'En progreso';
                    $isClickable = true;
                    $linkUrl = BASE_URL . 'view/user/modulo.php?id_modulo=' . $modulo['id_modulo'];
                } else {
                    // Si no está completado y no es el actual, verificamos si es un módulo futuro
                    // Para que un módulo futuro esté bloqueado, $currentModuleId no debe ser null
                    // y el id del módulo actual debe ser menor que el id del $currentModuleId
                    // Esto asume que los módulos se desbloquean secuencialmente.
                    // Una lógica más precisa podría basarse en la 'posicion'.
                    // Por ahora, si no es completado y no es el actual, está bloqueado si hay un currentModuleId.
                    if ($currentModuleId !== null && $modulo['posicion'] > $moduleModel->obtenerModulo($currentModuleId)['posicion'] ) {
                         $statusClass = 'status-bloqueado';
                         $statusText = 'Bloqueado';
                         $isLocked = true;
                    } else if ($currentModuleId === null && !in_array($modulo['id_modulo'], $modulosCompletadosIds) ) {
                        // Caso borde: no hay currentModuleId (todos completados o ninguno iniciado)
                        // y este módulo no está completado. Podría ser el primero a iniciar.
                        // Esta lógica necesita refinamiento para el primer módulo si ninguno está completado.
                        // Para simplificar, si no hay currentModuleId y no está completado, lo marcamos como bloqueado
                        // a menos que sea el primerísimo módulo de la lista.
                        if ($modulo['posicion'] == 1 && empty($modulosCompletadosIds) ) { // Si es el primer modulo y no hay completados
                             $currentModuleId = $modulo['id_modulo']; // Se convierte en el actual
                             $statusClass = 'status-en-progreso';
                             $statusText = 'En progreso';
                             $isClickable = true;
                             $linkUrl = BASE_URL . 'view/user/modulo.php?id_modulo=' . $modulo['id_modulo'];
                        } else {
                             $statusClass = 'status-bloqueado';
                             $statusText = 'Bloqueado';
                             $isLocked = true;
                        }
                    } else {
                        // Si $currentModuleId es null (todos completados) y este no está en completados (no debería pasar con la lógica actual)
                        // O si es un módulo anterior al $currentModuleId pero no está completado (tampoco debería pasar)
                        // Lo marcamos como bloqueado por seguridad, aunque esta condición indica una posible inconsistencia.
                         $statusClass = 'status-bloqueado';
                         $statusText = 'Bloqueado';
                         $isLocked = true;
                    }
                }
            ?>

            <a href="<?= $isClickable ? $linkUrl : '#' ?>" class="module-card-link <?= $isLocked ? 'disabled-link' : '' ?>">
                <div class="module-card <?= $statusClass ?>">
                    <div class="module-image-container">
                        <img src="<?= BASE_URL . $modulo['portada'] ?>" alt="<?= htmlspecialchars($modulo['titulo']) ?>" onerror="this.onerror=null;this.src='https://placehold.co/300x180/2a2a2a/ffffff?text=Sin+Imagen';">
                        <?php if ($isLocked): ?>
                            <div class="lock-overlay">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="module-content">
                        <h3><?= htmlspecialchars($modulo['titulo']) ?></h3>
                        <p><?= htmlspecialchars($modulo['resumen']) ?></p>
                    </div>
                    <div class="module-footer">
                        <span class="status-badge"><?= $statusText ?></span>
                    </div>
                </div>
            </a>

            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>
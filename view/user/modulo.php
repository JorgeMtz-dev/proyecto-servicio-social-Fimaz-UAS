<?php
// view/user/modulo.php
require_once(__DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'view/header/header.php'); 
require_once(BASE_PATH . 'model/moduleModel.php');
require_once(BASE_PATH . 'model/userModel.php'); // Necesario para verificar si el módulo está completado

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "view/login/login.php");
    exit();
}

if (!isset($_GET['id_modulo']) || !filter_var($_GET['id_modulo'], FILTER_VALIDATE_INT)) {
    echo "<p>Error: ID de módulo no válido.</p>";
    exit();
}

$id_modulo = (int)$_GET['id_modulo'];
$id_usuario = $_SESSION['id_usuario'];

$database = new Database();
$moduleModel = new ModuleModel($database);
$userModel = new UserModel($database); // Instanciar userModel

$modulo = $moduleModel->obtenerModulo($id_modulo); 
$problemas = $moduleModel->getProblemasByModuloId($id_modulo);

if (!$modulo) {
    echo "<p>Error: Módulo no encontrado.</p>";
    exit();
}

// Verificar si el usuario ya completó este módulo
$modulosCompletadosUsuario = $userModel->getCompletedModules($id_usuario);
$moduloYaCompletado = in_array($id_modulo, $modulosCompletadosUsuario);

?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/user/style-modulo.css">

<div class="module-container">
    <div class="module-header">
        <h1><?= htmlspecialchars($modulo['titulo']) ?></h1>
        <p><?= htmlspecialchars($modulo['resumen']) ?></p>
    </div>

    <div class="questions-area">
        <div id="questions-list">
            </div>
        <div class="pagination-controls" style="<?= $moduloYaCompletado ? 'display:none;' : '' ?>">
            <button id="prev-page" class="btn-pagination" disabled>Anterior</button>
            <span id="page-info">Página X de Y</span>
            <button id="next-page" class="btn-pagination">Siguiente</button>
        </div>
    </div>

    <div class="module-actions">
        <button id="submit-module-btn" class="btn-submit-module" style="display: none;">Enviar Módulo</button>
    </div>
    <div id="user-feedback" class="feedback-message" style="display:none;"></div>

</div>

<script>
    const BASE_URL_JS = "<?= BASE_URL ?>";
    const ID_MODULO_JS = <?= json_encode($id_modulo) ?>;
    const ID_USUARIO_JS = <?= json_encode($id_usuario) ?>;
    const PROBLEMAS_JS = <?= json_encode($problemas) ?>; 
    const MODULO_YA_COMPLETADO_JS = <?= json_encode($moduloYaCompletado) ?>; // Flag para JS
</script>
<script src="<?= BASE_URL ?>view/user/modulo_script.js"></script>

</body> 
</html>

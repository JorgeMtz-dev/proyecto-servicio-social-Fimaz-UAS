<?php
// view/admin/editModule.php
require_once(__DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'view/header/header.php'); // Asume que header.php inicia session_start()
require_once(BASE_PATH . 'model/moduleModel.php');

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    // Redirigir si no es admin, o mostrar mensaje de error
    // header("Location: " . BASE_URL . "view/login/login.php");
    echo "<div class='admin-container-edit'><p class='error-message'>Acceso denegado. Debes ser administrador.</p></div>";
    exit();
}

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    echo "<div class='admin-container-edit'><p class='error-message'>ID de módulo no válido.</p></div>";
    exit();
}

$id_modulo = (int)$_GET['id'];

$database = new Database();
$moduleModel = new ModuleModel($database);

$modulo = $moduleModel->obtenerModulo($id_modulo);
$problemas = $moduleModel->getProblemasByModuloId($id_modulo);

if (!$modulo) {
    echo "<div class='admin-container-edit'><p class='error-message'>Módulo no encontrado.</p></div>";
    exit();
}
?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/admin/style-edit-module.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


<div class="admin-container-edit">
    
    <div class="form-container-edit">
        <h2>Editar Módulo: <?= htmlspecialchars($modulo['titulo']) ?></h2>
        <form id="editModuleForm" enctype="multipart/form-data">
            <input type="hidden" name="id_modulo" value="<?= $modulo['id_modulo'] ?>">
            <input type="hidden" name="action" value="updateModule">

            <div class="form-group">
                <label for="titulo_edit">Título:</label>
                <input type="text" id="titulo_edit" name="titulo" value="<?= htmlspecialchars($modulo['titulo']) ?>" required>
            </div>

            <div class="form-group">
                <label for="resumen_edit">Resumen:</label>
                <textarea id="resumen_edit" name="resumen" required><?= htmlspecialchars($modulo['resumen']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="portada_edit">Portada (opcional, solo si deseas cambiarla):</label>
                <input type="file" id="portada_edit" name="portada_edit" accept="image/*">
                <?php if (!empty($modulo['portada'])): ?>
                    <p class="current-image-info">Portada actual: 
                        <img src="<?= BASE_URL . htmlspecialchars($modulo['portada']) ?>" alt="Portada actual" class="current-thumbnail"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';" >
                        <span style="display:none;">No se pudo cargar la imagen.</span>
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="monedas_edit">Monedas:</label>
                <input type="number" id="monedas_edit" name="monedas" value="<?= htmlspecialchars($modulo['monedas']) ?>" required min="0">
            </div>

            <div class="form-group">
                <label for="experiencia_edit">Experiencia:</label>
                <input type="number" id="experiencia_edit" name="experiencia" value="<?= htmlspecialchars($modulo['experiencia']) ?>" required min="0">
            </div>

            <button type="submit" class="btn-submit-edit">Guardar Cambios del Módulo</button>
        </form>
        <div id="editModuleResponse" class="response-message"></div>
    </div>

    <div class="problems-list-container">
        <h2>Preguntas del Módulo</h2>
        <a href="<?= BASE_URL ?>view/admin/addProblem.php?idModulo=<?= $id_modulo ?>" class="btn-add-problem">
            <i class="fas fa-plus-circle"></i> Agregar Nueva Pregunta
        </a>
        <?php if (empty($problemas)): ?>
            <p>Este módulo aún no tiene preguntas.</p>
        <?php else: ?>
            <ul id="problemsList">
                <?php foreach ($problemas as $problema): ?>
                    <li data-id-problema="<?= $problema['id_problema'] ?>">
                        <span class="problem-text"><?= htmlspecialchars($problema['pregunta']) ?></span>
                        <div class="problem-actions">
                            <button class="btn-edit-problem" data-id-problema="<?= $problema['id_problema'] ?>">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                            <button class="btn-delete-problem" data-id-problema="<?= $problema['id_problema'] ?>">
                                <i class="fas fa-trash-alt"></i> Eliminar
                            </button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div id="deleteProblemResponse" class="response-message"></div>
    </div>

</div>

<script>
    // Pasar datos de PHP a JavaScript
    const BASE_URL_ADMIN_EDIT = "<?= BASE_URL ?>";
    const ID_MODULO_CURRENT = <?= json_encode($id_modulo) ?>;
</script>
<script src="<?= BASE_URL ?>view/admin/editModule_script.js"></script>

</body>
</html>

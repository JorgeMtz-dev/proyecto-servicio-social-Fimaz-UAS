<?php
// view/admin/editProblem.php
require_once(__DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'view/header/header.php');
require_once(BASE_PATH . 'model/moduleModel.php');

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    echo "<div class='admin-edit-problem-container error-message-full'>Acceso denegado.</div>";
    exit();
}

$id_problema = filter_input(INPUT_GET, 'id_problema', FILTER_VALIDATE_INT);
$id_modulo_param = filter_input(INPUT_GET, 'id_modulo', FILTER_VALIDATE_INT); // Para volver

if (!$id_problema) {
    echo "<div class='admin-edit-problem-container error-message-full'>ID de problema no válido.</div>";
    exit();
}

$database = new Database();
$moduleModel = new ModuleModel($database);
$problema = $moduleModel->getProblemById($id_problema);

if (!$problema) {
    echo "<div class='admin-edit-problem-container error-message-full'>Problema no encontrado.</div>";
    exit();
}

// Las opciones vienen como un array 'opciones_array' desde el modelo
$opciones_existentes = $problema['opciones_array'];
$respuesta_correcta_guardada = (int)$problema['respuesta']; // 1-indexed

?>
<link rel="stylesheet" href="<?= BASE_URL ?>view/admin/style-edit-problem.css">
<!-- Font Awesome (opcional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="admin-edit-problem-container">
    <div class="form-container-problem">
        <h2><i class="fas fa-pencil-alt"></i> Editar Problema (Módulo: <?= htmlspecialchars($id_modulo_param ?: $problema['id_modulo']) ?>)</h2>
        <form id="editProblemForm">
            <input type="hidden" name="id_problema" value="<?= $problema['id_problema'] ?>">
            <input type="hidden" name="id_modulo_original" value="<?= $problema['id_modulo'] ?>"> <!-- Para referencia -->
            <input type="hidden" name="action" value="updateProblem">


            <div class="form-group-problem">
                <label for="pregunta_edit">Pregunta:</label>
                <textarea id="pregunta_edit" name="pregunta" rows="4" required><?= htmlspecialchars($problema['pregunta']) ?></textarea>
            </div>

            <div id="opcionesContainerEdit" class="opciones-container-problem">
                <label>Opciones de Respuesta:</label>
                <?php foreach ($opciones_existentes as $index => $opcion_texto): ?>
                <div class="opcion-item-problem">
                    <span class="opcion-numero"><?= $index + 1 ?>.</span>
                    <textarea name="opciones[]" rows="2" required><?= htmlspecialchars($opcion_texto) ?></textarea>
                    <button type="button" class="btn-remove-opcion" title="Eliminar opción" style="<?= count($opciones_existentes) <= 2 ? 'display:none;' : '' ?>"><i class="fas fa-times-circle"></i></button>
                </div>
                <?php endforeach; ?>
                 <?php if (empty($opciones_existentes)): // Asegurar al menos 2 opciones si no hay ninguna ?>
                    <div class="opcion-item-problem">
                        <span class="opcion-numero">1.</span>
                        <textarea name="opciones[]" rows="2" required></textarea>
                        <button type="button" class="btn-remove-opcion" style="display:none;"><i class="fas fa-times-circle"></i></button>
                    </div>
                    <div class="opcion-item-problem">
                        <span class="opcion-numero">2.</span>
                        <textarea name="opciones[]" rows="2" required></textarea>
                        <button type="button" class="btn-remove-opcion" style="display:none;"><i class="fas fa-times-circle"></i></button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" id="btnAgregarOpcionEdit" class="btn-add-opcion-problem"><i class="fas fa-plus"></i> Agregar Opción</button>

            <div class="form-group-problem">
                <label for="respuesta_edit">Respuesta Correcta (Número de opción):</label>
                <select id="respuesta_edit" name="respuesta" required>
                    <?php foreach ($opciones_existentes as $index => $opcion_texto): ?>
                        <option value="<?= $index + 1 ?>" <?= ($index + 1) == $respuesta_correcta_guardada ? 'selected' : '' ?>>
                            Opción <?= $index + 1 ?>
                        </option>
                    <?php endforeach; ?>
                     <?php if (empty($opciones_existentes)): ?>
                        <option value="1">Opción 1</option>
                        <option value="2">Opción 2</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group-problem">
                <label for="explicacion_edit">Explicación (opcional):</label>
                <textarea id="explicacion_edit" name="explicacion" rows="3"><?= htmlspecialchars($problema['explicacion']) ?></textarea>
            </div>

            <button type="submit" class="btn-submit-problem"><i class="fas fa-save"></i> Guardar Cambios</button>
            <a href="<?= BASE_URL ?>view/admin/editModule.php?id=<?= htmlspecialchars($id_modulo_param ?: $problema['id_modulo']) ?>" class="btn-cancel-problem">
                <i class="fas fa-times"></i> Cancelar
            </a>
        </form>
        <div id="editProblemResponse" class="response-message-problem"></div>
    </div>
</div>

<script>
    const BASE_URL_EDIT_PROBLEM = "<?= BASE_URL ?>";
    const INITIAL_OPTIONS_COUNT = <?= count($opciones_existentes) ?: 2 ?>; // Para el script de opciones
</script>
<script src="<?= BASE_URL ?>view/admin/editProblem_script.js"></script>

</body>
</html>

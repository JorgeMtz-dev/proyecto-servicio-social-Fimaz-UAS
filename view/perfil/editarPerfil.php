<?php
// view/perfil/editarPerfil.php
require_once(__DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'view/header/header.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "view/login/login.php");
    exit();
}
?>
<link rel="stylesheet" href="<?= BASE_URL ?>view/perfil/style-editar-perfil.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="edit-profile-container">
    <div class="edit-profile-card">
        <h2><i class="fas fa-user-edit"></i> Editar Perfil</h2>

        <!-- Formulario para Información Básica -->
        <form id="editProfileInfoForm" class="profile-form">
            <h3>Información Personal</h3>
            <div class="form-group-edit">
                <label for="nombre_edit">Nombre(s):</label>
                <input type="text" id="nombre_edit" name="nombre" required>
            </div>
            <div class="form-group-edit">
                <label for="apellido_edit">Apellido(s):</label>
                <input type="text" id="apellido_edit" name="apellido" required>
            </div>
            <div class="form-group-edit">
                <label for="usuario_edit">Nombre de Usuario:</label>
                <input type="text" id="usuario_edit" name="usuario" required>
            </div>
            <div class="form-group-edit">
                <label for="correo_edit">Correo Electrónico:</label>
                <input type="email" id="correo_edit" name="correo" required>
            </div>
            <button type="submit" class="btn-save-profile"><i class="fas fa-save"></i> Guardar Información</button>
            <div id="infoFormResponse" class="response-message-profile"></div>
        </form>

        <hr class="form-divider">

        <!-- Sección para Cambiar Foto de Perfil -->
        <div class="profile-icon-selector">
            <h3>Cambiar Foto de Perfil</h3>
            <div class="current-icon-preview">
                <p>Actual:</p>
                <img id="currentProfileIconDisplay" src="" alt="Icono Actual" 
                     onerror="this.onerror=null;this.src='<?= BASE_URL ?>view/img/icons/default.png';">
            </div>
            <p>Selecciona un nuevo ícono:</p>
            <div id="selectableIconsGrid" class="selectable-icons-grid">
                <!-- Los iconos se cargarán aquí por JS -->
                <p>Cargando iconos disponibles...</p>
            </div>
            <input type="hidden" id="selectedIconPath" name="selected_icon_path">
            <button id="saveIconButton" type="button" class="btn-save-profile btn-save-icon" disabled>
                <i class="fas fa-image"></i> Guardar Foto de Perfil
            </button>
            <div id="iconFormResponse" class="response-message-profile"></div>
        </div>
         <a href="<?= BASE_URL ?>view/perfil/perfil.php" class="btn-back-profile"><i class="fas fa-arrow-left"></i> Volver al Perfil</a>
    </div>
</div>

<script>
    const BASE_URL_EDIT_PROFILE = "<?= BASE_URL ?>";
    // id_usuario se toma de la sesión en el controlador
</script>
<script src="<?= BASE_URL ?>view/perfil/editarPerfil_script.js"></script>
</body>
</html>

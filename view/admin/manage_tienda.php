<?php
// view/admin/manage_tienda.php
require_once(__DIR__ . '/../../config/config.php');
// Si esta página se carga dentro del #content-area del dashboard.php, no necesita incluir header.php
// require_once(BASE_PATH . 'view/header/header.php'); 

// Verificar si el usuario es administrador (si se carga independientemente)
// if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
//     echo "<p class='error-message'>Acceso denegado.</p>";
//     exit();
// }
?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/admin/style-manage-tienda.css">
<!-- Font Awesome para iconos (opcional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="manage-tienda-container">
    <h2><i class="fas fa-store"></i> Administrar Tienda de Ítems</h2>

    <!-- Formulario para Agregar Nuevo Ítem -->
    <div class="add-item-form-container">
        <h3><i class="fas fa-plus-circle"></i> Agregar Nuevo Ítem de Perfil</h3>
        <form id="addItemForm" enctype="multipart/form-data">
            <!-- <input type="hidden" name="action_tienda" value="addItem"> --> <!-- La acción se puede añadir en JS o como param URL -->
            
            <div class="form-group-tienda">
                <label for="nombre_item_tienda">Nombre del Ítem (opcional):</label>
                <input type="text" id="nombre_item_tienda" name="nombre_item" placeholder="Ej: Ícono Dragón Azul">
            </div>
            
            <div class="form-group-tienda">
                <label for="imagen_item_tienda">Seleccionar Imagen (para perfil):</label>
                <input type="file" id="imagen_item_tienda" name="imagen_item" accept="image/png, image/jpeg, image/gif, image/webp" required>
                <small>Formatos permitidos: PNG, JPG, GIF, WEBP. Tamaño máx: 2MB.</small>
            </div>
            
            <!-- Tipo de ítem (oculto por ahora, ya que solo son imágenes de perfil) -->
            <input type="hidden" name="tipo_item" value="0">
            
            <button type="submit" class="btn-submit-tienda"><i class="fas fa-save"></i> Guardar Ítem</button>
        </form>
        <div id="addItemResponse" class="response-message-tienda"></div>
    </div>

    <!-- Galería de Ítems Existentes -->
    <div class="items-gallery-container">
        <h3><i class="fas fa-images"></i> Ítems Actuales en la Tienda</h3>
        <div id="itemsGallery" class="items-gallery-grid">
            <!-- Los ítems se cargarán aquí por JavaScript -->
            <p class="loading-items">Cargando ítems...</p>
        </div>
        <div id="deleteItemResponse" class="response-message-tienda"></div>
    </div>
</div>


<?php
// view/admin/manage_modules.php
include_once(__DIR__ . '/../../config/config.php');
?>
<div class="module-management">
    <h2>Gestión de Módulos</h2>
    
    <div class="module-options">
        <button onclick="loadContent('<?= BASE_URL ?>view/admin/create_module.php')">
            Crear Módulo
        </button>
        <button onclick="loadContent('<?= BASE_URL ?>view/admin/edit_module.php')">
            Editar Módulo
        </button>
    </div>
</div>

<style>
.module-management {
    text-align: center;
    padding: 20px;
    color: white;
}

.module-options {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.module-options button {
    background-color: #4a4a4a; /* Gris oscuro */
    color: white;
    padding: 15px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

.module-options button:hover {
    background-color: #616161; /* Un poco más claro */
}
</style>

<?php 
// view/admin/create_module.php
include_once(__DIR__ . '/../../config/config.php'); ?>

<div class="form-container">
    <h2>Crear Nuevo Módulo</h2>
    
    <form id="createModuleForm" method="POST" enctype="multipart/form-data">
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" required placeholder="Ingresa el título del módulo">

        <label for="resumen">Resumen:</label>
        <textarea name="resumen" required placeholder="Descripción breve del módulo" style="overflow:auto;resize:vertical" ></textarea>

        <label for="portada">Portada:</label>
        <input type="file" name="portada" accept="image/*" required>

        <label for="monedas">Monedas:</label>
        <input type="number" name="monedas" required min="0" placeholder="Cantidad de monedas">

        <label for="experiencia">Experiencia:</label>
        <input type="number" name="experiencia" required min="0" placeholder="Cantidad de experiencia">

        <button type="submit" onClick="initManageModules()">Crear Módulo</button>
    </form>

    <div id="response"></div>
</div>


<style>
/* Contenedor del formulario */
.form-container {
    max-width: 500px;
    background: #333;
    padding: 20px;
    margin: 20px auto;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
    color: white;
    text-align: center;
}

/* Título */
.form-container h2 {
    margin-bottom: 20px;
}

/* Campos del formulario */
.form-container label {
    display: block;
    text-align: left;
    margin-top: 10px;
    font-weight: bold;
}

.form-container input,
.form-container textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: none;
    background: #444;
    color: white;
    font-size: 16px;
}

/* Efecto al enfocar */
.form-container input:focus,
.form-container textarea:focus {
    outline: none;
    background: #555;
}

/* Botón */
.form-container button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 5px;
    background: #4a4a4a;
    color: white;
    font-size: 18px;
    cursor: pointer;
    transition: background 0.3s;
}

.form-container button:hover {
    background: #616161;
}

/* Mensaje de respuesta */
#response {
    margin-top: 15px;
    font-weight: bold;
}
</style>

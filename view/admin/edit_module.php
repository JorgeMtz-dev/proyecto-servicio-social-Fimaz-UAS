<?php
// view/admin/edit_module.php
include_once(__DIR__ . '/../../config/config.php'); ?>
<div class="module-list-container">
    <h2>Lista de Módulos</h2>
    <table class="module-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="modulesTable">
            <!-- Aquí se insertarán las filas dinámicamente -->
        </tbody>
    </table>
    <p id="response"></p>
</div>


<style>
body {
    background-color: #333;
    color: #fff;
    font-family: sans-serif;
}

.module-list-container {
    background-color: #222;
    padding: 30px;
    border-radius: 12px;
    max-width: 900px;
    margin: 40px auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    text-align: center;
}

.module-list-container h2 {
    margin-bottom: 20px;
}

.module-table {
    width: 100%;
    border-collapse: collapse;
}

.module-table th, .module-table td {
    padding: 12px;
    border-bottom: 1px solid #444;
}

.module-table th {
    background-color: #333;
}

.module-table tr:hover {
    background-color: #444;
}

.module-table button {
    background-color: #555;
    color: #fff;
    border: none;
    padding: 6px 12px;
    margin: 0 2px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.module-table button:hover {
    background-color: #777;
}
</style>

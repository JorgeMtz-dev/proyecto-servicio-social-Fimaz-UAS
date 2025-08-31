<?php
// view/admin/addProblem.php
include_once(__DIR__ . '/../../config/config.php');
include_once(BASE_PATH . 'view/header/header.php');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Problema</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>view/admin/addProblemStyle.css">
</head>

<body>

    <div class="form-container">
        <h2>Agregar Problema al Módulo</h2>
        <form id="formProblema" method="post" action="">

            <label for="pregunta">Pregunta</label>
            <textarea id="pregunta" name="pregunta" rows="3" required></textarea>

            <div class="opciones-container" id="opcionesContainer">
                <label>Opciones</label>
                <div class="opcion-item">
                    <label>1</label>
                    <textarea name="opciones[]" rows="2" required></textarea>
                </div>
                <div class="opcion-item">
                    <label>2</label>
                    <textarea name="opciones[]" rows="2" required></textarea>
                </div>
            </div>

            <button type="button" class="add-option-btn" id="btnAgregarOpcion">Agregar opción</button>

            <input type="hidden" name="tipo" value="0">

            <label for="respuesta">Respuesta Correcta</label>
            <select id="respuesta" name="respuesta" required>
                <option value="">Selecciona una opción</option>
                <option value="1">Opción 1</option>
                <option value="2">Opción 2</option>
            </select>

            <label for="explicacion">Explicación (opcional)</label>
            <textarea id="explicacion" name="explicacion" rows="3"></textarea>

            <button type="submit" class="submit-btn" id="submit-btn">Guardar Problema</button>
        </form>
    </div>

    <script>
        const BASE_URL = "<?= BASE_URL ?>";
        const idModulo = <?= isset($_GET['idModulo']) ? (int) $_GET['idModulo'] : 'null' ?>;
    </script>

    

    <script src="<?= BASE_URL ?>view/admin/addProblem_script.js"></script>

    <script>
        const maxOpciones = 6;
        const container = document.getElementById('opcionesContainer');
        const btnAgregar = document.getElementById('btnAgregarOpcion');
        const selectRespuesta = document.getElementById('respuesta');

        let totalOpciones = 2;

        btnAgregar.addEventListener('click', () => {
            if (totalOpciones >= maxOpciones) return;

            totalOpciones++;
            const div = document.createElement('div');
            div.classList.add('opcion-item');
            div.innerHTML = `
        <label>${totalOpciones}</label>
        <textarea name="opciones[]" rows="2" required></textarea>
      `;
            container.appendChild(div);

            // Agregar opción al select
            const option = document.createElement('option');
            option.value = totalOpciones;
            option.textContent = `Opción ${totalOpciones}`;
            selectRespuesta.appendChild(option);

            if (totalOpciones === maxOpciones) {
                btnAgregar.disabled = true;
            }
        });
    </script>

</body>

</html>
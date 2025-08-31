// view/admin/editProblem_script.js
document.addEventListener('DOMContentLoaded', function() {
    const editProblemForm = document.getElementById('editProblemForm');
    const editProblemResponseDiv = document.getElementById('editProblemResponse');
    const opcionesContainerEdit = document.getElementById('opcionesContainerEdit');
    const btnAgregarOpcionEdit = document.getElementById('btnAgregarOpcionEdit');
    const selectRespuestaEdit = document.getElementById('respuesta_edit');

    const MAX_OPCIONES = 6;
    const MIN_OPCIONES = 2;
    let currentOpcionesCount = INITIAL_OPTIONS_COUNT > 0 ? INITIAL_OPTIONS_COUNT : MIN_OPCIONES;

    function updateRespuestaSelect() {
        if (!selectRespuestaEdit) return;
        const valorSeleccionadoActual = selectRespuestaEdit.value;
        selectRespuestaEdit.innerHTML = ''; // Limpiar opciones
        
        const textareasOpciones = opcionesContainerEdit.querySelectorAll('textarea[name="opciones[]"]');
        textareasOpciones.forEach((textarea, index) => {
            const option = document.createElement('option');
            option.value = index + 1;
            option.textContent = `Opción ${index + 1}`;
            if (option.value === valorSeleccionadoActual) {
                option.selected = true;
            }
            selectRespuestaEdit.appendChild(option);
        });
        // Si no hay ninguna seleccionada y hay opciones, seleccionar la primera
        if (!selectRespuestaEdit.value && selectRespuestaEdit.options.length > 0) {
            selectRespuestaEdit.value = "1";
        }
    }

    function toggleRemoveButtons() {
        const removeButtons = opcionesContainerEdit.querySelectorAll('.btn-remove-opcion');
        const displayStyle = currentOpcionesCount > MIN_OPCIONES ? 'inline-block' : 'none';
        removeButtons.forEach(btn => btn.style.display = displayStyle);
    }
    
    function renumerarOpciones() {
        const itemsOpcion = opcionesContainerEdit.querySelectorAll('.opcion-item-problem');
        itemsOpcion.forEach((item, index) => {
            const numeroSpan = item.querySelector('.opcion-numero');
            if (numeroSpan) {
                numeroSpan.textContent = `${index + 1}.`;
            }
        });
    }


    if (btnAgregarOpcionEdit) {
        btnAgregarOpcionEdit.addEventListener('click', function() {
            if (currentOpcionesCount >= MAX_OPCIONES) {
                alert(`No se pueden agregar más de ${MAX_OPCIONES} opciones.`);
                return;
            }
            currentOpcionesCount++;

            const nuevaOpcionDiv = document.createElement('div');
            nuevaOpcionDiv.classList.add('opcion-item-problem');
            nuevaOpcionDiv.innerHTML = `
                <span class="opcion-numero">${currentOpcionesCount}.</span>
                <textarea name="opciones[]" rows="2" required></textarea>
                <button type="button" class="btn-remove-opcion" title="Eliminar opción"><i class="fas fa-times-circle"></i></button>
            `;
            opcionesContainerEdit.appendChild(nuevaOpcionDiv);
            
            nuevaOpcionDiv.querySelector('.btn-remove-opcion').addEventListener('click', handleRemoveOpcion);
            
            renumerarOpciones();
            updateRespuestaSelect();
            toggleRemoveButtons();
            if (currentOpcionesCount >= MAX_OPCIONES) {
                btnAgregarOpcionEdit.disabled = true;
            }
        });
    }

    function handleRemoveOpcion(event) {
        if (currentOpcionesCount <= MIN_OPCIONES) {
            alert(`Debe haber al menos ${MIN_OPCIONES} opciones.`);
            return;
        }
        const opcionItem = event.target.closest('.opcion-item-problem');
        if (opcionItem) {
            opcionItem.remove();
            currentOpcionesCount--;
            renumerarOpciones();
            updateRespuestaSelect();
            toggleRemoveButtons();
            if (btnAgregarOpcionEdit) {
                 btnAgregarOpcionEdit.disabled = false;
            }
        }
    }
    
    // Añadir event listeners a los botones de eliminar existentes
    opcionesContainerEdit.querySelectorAll('.btn-remove-opcion').forEach(btn => {
        btn.addEventListener('click', handleRemoveOpcion);
    });


    if (editProblemForm) {
        editProblemForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const dataObject = {};
            formData.forEach((value, key) => {
                if (key === 'opciones[]') { // El nombre de los textareas es 'opciones[]'
                    if (!dataObject['opciones']) {
                        dataObject['opciones'] = [];
                    }
                    dataObject['opciones'].push(value);
                } else {
                    dataObject[key] = value;
                }
            });

            // Unir las opciones en un string separado por ~
            if (dataObject['opciones']) {
                dataObject['opciones'] = dataObject['opciones'].join('~');
            } else {
                dataObject['opciones'] = ''; // Enviar string vacío si no hay opciones (debería haber validación)
            }


            showResponseMessage(editProblemResponseDiv, 'Guardando cambios...', 'info');

            fetch(BASE_URL_EDIT_PROBLEM + 'controller/moduloController.php', { // El controlador que maneja JSON
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(dataObject)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showResponseMessage(editProblemResponseDiv, data.message, 'success');
                    setTimeout(() => {
                        // Redirigir de vuelta a la página de edición del módulo
                        const idModuloOriginal = editProblemForm.querySelector('input[name="id_modulo_original"]').value;
                        window.location.href = BASE_URL_EDIT_PROBLEM + 'view/admin/editModule.php?id=' + idModuloOriginal;
                    }, 1500);
                } else {
                    showResponseMessage(editProblemResponseDiv, data.message || 'Error desconocido.', 'error');
                }
            })
            .catch(error => {
                console.error('Error al actualizar problema:', error);
                showResponseMessage(editProblemResponseDiv, 'Error de conexión al actualizar el problema.', 'error');
            });
        });
    }
    
    function showResponseMessage(divElement, message, type) {
        if (!divElement) return;
        divElement.className = 'response-message-problem ' + type;
        divElement.textContent = message;
        divElement.style.display = 'block';
        setTimeout(() => {
            divElement.style.display = 'none';
        }, 4000);
    }
    
    // Inicializar controles al cargar la página
    toggleRemoveButtons();
    if (btnAgregarOpcionEdit && currentOpcionesCount >= MAX_OPCIONES) {
        btnAgregarOpcionEdit.disabled = true;
    }
    // No es necesario llamar a updateRespuestaSelect al inicio si el PHP ya lo renderiza correctamente
    // updateRespuestaSelect(); 
});

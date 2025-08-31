// view/admin/editModule_script.js
document.addEventListener('DOMContentLoaded', function() {
    const editModuleForm = document.getElementById('editModuleForm');
    const editModuleResponseDiv = document.getElementById('editModuleResponse');
    const problemsList = document.getElementById('problemsList');
    const deleteProblemResponseDiv = document.getElementById('deleteProblemResponse');

    // Manejar envío del formulario de edición del módulo
    if (editModuleForm) {
        editModuleForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            console.log(BASE_URL_ADMIN_EDIT + 'controller/moduleController.php');
            // El campo 'action' con valor 'updateModule' ya está en el form como hidden input.

            showResponseMessage(editModuleResponseDiv, 'Guardando cambios del módulo...', 'info');
            
            fetch(BASE_URL_ADMIN_EDIT + 'controller/moduleController.php?action=updateModule', { // Apunta a moduleController.php
                method: 'POST',
                body: formData 
                // No 'Content-Type': 'application/json' cuando se usa FormData para subida de archivos
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showResponseMessage(editModuleResponseDiv, data.message, 'success');
                    // Opcional: recargar parte de la info o la página si es necesario
                    // Por ejemplo, si la imagen cambió, actualizarla sin recargar toda la página:
                    if (formData.get('portada_edit') && formData.get('portada_edit').name) {
                        setTimeout(() => window.location.reload(), 1500); // Recargar para ver nueva imagen
                    }
                } else {
                    showResponseMessage(editModuleResponseDiv, data.message || 'E desconocido.', 'error');
                }
            })
            .catch(error => {
                console.error('Error al actualizar módulo:', error);
                showResponseMessage(editModuleResponseDiv, 'Error de conexión al actualizar el módulo.', 'error');
            });
        });
    }

    // Manejar clics en la lista de problemas (delegación de eventos)
    if (problemsList) {
        problemsList.addEventListener('click', function(e) {
            const target = e.target;
            console.log(target);
            // Botón Editar Problema
            if (target.closest('.btn-edit-problem')) {
                const btn = target.closest('.btn-edit-problem');
                const idProblema = btn.dataset.idProblema;
                // Redirigir a una página de edición de problema (a crear)
                window.location.href = BASE_URL_ADMIN_EDIT + `view/admin/editProblem.php?id_problema=${idProblema}&id_modulo=${ID_MODULO_CURRENT}`;
            }

            // Botón Eliminar Problema
            if (target.closest('.btn-delete-problem')) {
                const btn = target.closest('.btn-delete-problem');
                const idProblema = btn.dataset.idProblema;
                const listItem = btn.closest('li');
                

                if (confirm('¿Estás seguro de que deseas eliminar esta pregunta? Esta acción no se puede deshacer.')) {
                    showResponseMessage(deleteProblemResponseDiv, 'Eliminando pregunta...', 'info');
                    
                    fetch(BASE_URL_ADMIN_EDIT + 'controller/moduloController.php', { // Apunta a moduloController.php (el de JSON)
                        method: 'POST', // O 'DELETE', pero el backend está configurado para POST con 'action'
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            action: 'deleteProblem',
                            id_problema: idProblema
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showResponseMessage(deleteProblemResponseDiv, data.message, 'success');
                            if (listItem) {
                                listItem.remove(); // Eliminar el elemento de la lista en el DOM
                            }
                            // Actualizar contador o mensaje si la lista queda vacía
                            if (problemsList.children.length === 0) {
                                problemsList.innerHTML = '<p>Este módulo aún no tiene preguntas.</p>';
                            }
                        } else {
                            showResponseMessage(deleteProblemResponseDiv, data.message || 'Error al eliminar.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al eliminar problema:', error);
                        showResponseMessage(deleteProblemResponseDiv, 'Error de conexión al eliminar el problema.', 'error');
                    });
                }
            }
        });
    }

    function showResponseMessage(divElement, message, type) {
        if (!divElement) return;
        divElement.className = 'response-message ' + type;
        divElement.textContent = message;
        divElement.style.display = 'block';

        // Ocultar después de unos segundos, excepto si es un error persistente
        if (type === 'success' || type === 'info') {
            setTimeout(() => {
                divElement.style.display = 'none';
            }, 4000);
        }
    }
});

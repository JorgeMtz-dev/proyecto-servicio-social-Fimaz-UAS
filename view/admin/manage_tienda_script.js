// view/admin/manage_tienda_script.js
document.addEventListener('DOMContentLoaded', function() {
    const addItemForm = document.getElementById('addItemForm');
    const addItemResponseDiv = document.getElementById('addItemResponse');
    const itemsGalleryDiv = document.getElementById('itemsGallery');
    const deleteItemResponseDiv = document.getElementById('deleteItemResponse');

    // Función para mostrar mensajes de respuesta
    function showResponseMessage(element, message, type) {
        if (!element) return;
        element.className = 'response-message-tienda ' + type;
        element.textContent = message;
        element.style.display = 'block';
        setTimeout(() => {
            element.style.display = 'none';
        }, 4000);
    }

    // Función para renderizar los ítems en la galería
    function renderItems(items) {
        itemsGalleryDiv.innerHTML = ''; // Limpiar galería actual
        if (!items || items.length === 0) {
            itemsGalleryDiv.innerHTML = '<p class="loading-items">No hay ítems en la tienda.</p>';
            return;
        }
        items.forEach(item => {
            const itemCard = document.createElement('div');
            itemCard.classList.add('item-card-tienda');
            itemCard.dataset.itemId = item.id_objeto;

            const img = document.createElement('img');
            img.src = BASE_URL_TIENDA_ADMIN + "view/" + item.contenido; // Asumiendo que 'contenido' es la ruta relativa
            img.alt = `Ítem ${item.id_objeto}`;
            img.onerror = function() { this.src = 'https://placehold.co/100x100/222/fff?text=Error'; this.alt = 'Error al cargar imagen';};


            const itemIdDisplay = document.createElement('p');
            itemIdDisplay.classList.add('item-id-display');
            itemIdDisplay.textContent = `ID: ${item.id_objeto}`;

            const deleteButton = document.createElement('button');
            deleteButton.classList.add('btn-delete-item');
            deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i> Eliminar';
            deleteButton.type = 'button'; // Importante para que no haga submit del form si está dentro de uno

            deleteButton.addEventListener('click', function() {
                handleDeleteItem(item.id_objeto);
            });

            itemCard.appendChild(img);
            itemCard.appendChild(itemIdDisplay);
            itemCard.appendChild(deleteButton);
            itemsGalleryDiv.appendChild(itemCard);
        });
    }

    // Cargar ítems al iniciar la página
    function loadItems() {
        showResponseMessage(addItemResponseDiv, 'Cargando ítems...', 'info');
        fetch(BASE_URL_TIENDA_ADMIN + 'controller/TiendaController.php?action_tienda=listItems', {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.items) {
                renderItems(data.items);
                // Ocultar mensaje de carga si es necesario
                const loadingMsg = itemsGalleryDiv.querySelector('.loading-items');
                if (loadingMsg && data.items.length > 0) loadingMsg.style.display = 'none';
                else if (!loadingMsg && data.items.length === 0) {
                     itemsGalleryDiv.innerHTML = '<p class="loading-items">No hay ítems en la tienda.</p>';
                }
            } else {
                showResponseMessage(addItemResponseDiv, data.message || 'Error al cargar los ítems.', 'error');
                itemsGalleryDiv.innerHTML = '<p class="loading-items">Error al cargar ítems.</p>';
            }
        })
        .catch(error => {
            console.error('Error en fetch loadItems:', error);
            showResponseMessage(addItemResponseDiv, 'Error de conexión al cargar ítems.', 'error');
            itemsGalleryDiv.innerHTML = '<p class="loading-items">Error de conexión.</p>';
        });
    }

    // Manejar envío del formulario para agregar ítem
    if (addItemForm) {
        addItemForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            // formData.append('action_tienda', 'addItem'); // La acción se puede enviar en la URL del fetch

            showResponseMessage(addItemResponseDiv, 'Agregando ítem...', 'info');

            fetch(BASE_URL_TIENDA_ADMIN + 'controller/TiendaController.php?action_tienda=addItem', {
                method: 'POST',
                body: formData // FormData se encarga del Content-Type para subida de archivos
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showResponseMessage(addItemResponseDiv, data.message, 'success');
                    addItemForm.reset(); // Limpiar el formulario
                    if (data.items) { // Si el backend devuelve la lista actualizada
                        renderItems(data.items);
                    } else {
                        loadItems(); // O recargar la lista
                    }
                } else {
                    showResponseMessage(addItemResponseDiv, data.message || 'Error desconocido al agregar.', 'error');
                }
            })
            .catch(error => {
                console.error('Error en fetch addItem:', error);
                showResponseMessage(addItemResponseDiv, 'Error de conexión al agregar el ítem.', 'error');
            });
        });
    }

    // Manejar eliminación de ítem
    function handleDeleteItem(idObjeto) {
        if (!confirm(`¿Estás seguro de que deseas eliminar el ítem con ID ${idObjeto}? Esta acción no se puede deshacer.`)) {
            return;
        }
        showResponseMessage(deleteItemResponseDiv, 'Eliminando ítem...', 'info');

        fetch(BASE_URL_TIENDA_ADMIN + 'controller/TiendaController.php?action_tienda=deleteItem', {
            method: 'POST', // Usando POST con action para simplificar, o cambiar a DELETE y ajustar backend
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id_objeto: idObjeto }) // Enviar ID en el cuerpo
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showResponseMessage(deleteItemResponseDiv, data.message, 'success');
                 if (data.items) { 
                    renderItems(data.items);
                } else {
                    loadItems(); 
                }
            } else {
                showResponseMessage(deleteItemResponseDiv, data.message || 'Error al eliminar.', 'error');
            }
        })
        .catch(error => {
            console.error('Error en fetch deleteItem:', error);
            showResponseMessage(deleteItemResponseDiv, 'Error de conexión al eliminar el ítem.', 'error');
        });
    }

    // Carga inicial de ítems
    loadItems();
});

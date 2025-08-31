<?php
// view/admin/dashboard.php
include_once(__DIR__ . '/../../config/config.php');
include_once(BASE_PATH . 'view/header/header.php');

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("Location: " . BASE_URL . "view/login/login.php");
    exit();
}
?>
<link rel="stylesheet" href="<?= BASE_URL ?>view/admin/style.css">
<div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="#" onclick="loadContent('<?= BASE_URL ?>view/admin/manage_users.php')">Administrar Usuarios</a></li>
            <li><a href="#" onclick="loadContent('<?= BASE_URL ?>view/admin/manage_modules.php')">Administrar Módulos</a></li>
            <li><a href="#" onclick="loadContent('<?= BASE_URL ?>view/admin/manage_tienda.php')">Administrar Tienda</a></li>
        </ul>
    </aside>

    <!-- Contenido Principal -->
    <main class="main-content">
        <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
        <div id="content-area">
            <p>Selecciona una opción del menú.</p>
        </div>
    </main>
</div>

<script>
    // BASE_URL está disponible globalmente en este script
    const BASE_URL = "<?= BASE_URL ?>"; 
</script>

<script>
    function loadContent(page) {
        fetch(page)
            .then(response => response.text())
            .then(data => {
                document.getElementById('content-area').innerHTML = data;
                // Detectar qué inicializar después de cargar el contenido
                if (page.includes('edit_module.php')) {
                    // Asumiendo que tienes una función global o dentro de este script para esto
                    if (typeof initEditModule === 'function') { // Verificar si la función existe
                        initEditModule(); // Deberías tener esta función definida si editModule.php la necesita
                    } else if (typeof modulesTable === 'function') { // O la función que usabas antes
                        modulesTable();
                    }
                } else if (page.includes('manage_modules.php')) {
                     if (typeof initManageModules === 'function') {
                        initManageModules();
                     }
                } else if (page.includes('manage_tienda.php')) {
                    if (typeof initManageTienda === 'function') {
                        initManageTienda();
                    }
                } else if (page.includes('manage_users.php')) {
                    // Si manage_users.php necesita inicialización JS, añadir aquí:
                    // if (typeof initManageUsers === 'function') { initManageUsers(); }
                }
            })
            .catch(error => console.error('Error al cargar la página:', error));
    }

    // Función de inicialización para la gestión de módulos (ejemplo que ya tenías)
    function initManageModules(){
        const createModuleForm = document.getElementById('createModuleForm');
        if (createModuleForm) {
            createModuleForm.addEventListener('submit', function (e) {
                e.preventDefault(); 

                let formData = new FormData(this);
                let responseDiv = document.getElementById('response'); // Asegúrate que este ID exista en create_module.php
                let url = BASE_URL + 'controller/moduleController.php?action=create';
                
                if(responseDiv) responseDiv.textContent = 'Enviando...';


                fetch(url, {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw err; }); // Intenta parsear error JSON
                    }
                    return response.json();
                })
                .then(data => {
                    if (responseDiv) {
                        responseDiv.style.color = data.success ? "green" : "red";
                        responseDiv.textContent = data.message || (data.success ? "Operación exitosa." : "Error desconocido.");
                        if(data.success) createModuleForm.reset();
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    if (responseDiv) {
                        responseDiv.style.color = "red";
                        responseDiv.textContent = error.message || "Error al enviar el formulario.";
                    }
                });
            });
        }
        // Aquí también iría la lógica para listar módulos si manage_modules.php lo requiere al cargar.
        // Por ejemplo, si tienes una tabla que se llena dinámicamente.
    }

    // Función de inicialización para la tabla de módulos en edit_module.php o una vista similar
    function modulesTable(){
        const modulesTableElement = document.getElementById('modulesTable');
        if (!modulesTableElement) return;

        let url = BASE_URL + 'controller/moduleController.php?action=list';
        fetch(url)
            .then(res => res.json())
            .then(data => {
                const tbody = modulesTableElement; // Asumiendo que modulesTable es el tbody
                tbody.innerHTML = ''; // Limpiar antes de añadir
                if (Array.isArray(data)) {
                    data.forEach(module => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${module.id_modulo}</td>
                            <td>${htmlspecialchars(module.titulo)}</td>
                            <td>
                                <button onclick="editarModulo(${module.id_modulo})">Editar</button>
                                <button onclick="agregarProblemas(${module.id_modulo})">Agregar Preguntas</button>
                                <button onclick="eliminarModulo(${module.id_modulo})">Eliminar</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else if (data && data.message) { // Si el backend devuelve un objeto con mensaje
                     const tr = document.createElement('tr');
                     const td = document.createElement('td');
                     td.colSpan = 3; // Ajustar al número de columnas
                     td.textContent = data.message;
                     tr.appendChild(td);
                     tbody.appendChild(tr);
                }
            })
            .catch(err => {
                console.error('Error al cargar módulos para la tabla:', err);
                const responseP = document.getElementById('response'); // ID del <p> en edit_module.php
                if (responseP) responseP.textContent = 'Error al cargar los módulos.';
            });
    }
    
    // Funciones de utilidad (deben estar disponibles globalmente o pasadas como parámetros si es necesario)
    function htmlspecialchars(str) {
        if (typeof str !== 'string') return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return str.replace(/[&<>"']/g, function(m) { return map[m]; });
    }


    function editarModulo(id) {
        // Esta función ahora se llama desde el HTML insertado por modulesTable
        window.location.href = BASE_URL + `view/admin/editModule.php?id=${id}`;
    }

    function agregarProblemas(id) {
        window.location.href = BASE_URL + `view/admin/addProblem.php?idModulo=${id}`;
    }

    function eliminarModulo(id) {
        if (confirm("¿Estás seguro de eliminar este módulo? Esto también eliminará todas sus preguntas.")) {
            // Asumiendo que moduleController.php tiene una acción 'deleteModule'
            // o que la acción 'delete' que tenías maneja esto.
            // La acción 'delete' en tu ejemplo original no estaba definida en el switch de moduleController.
            // Vamos a asumir que necesitas una acción 'deleteModule'.
            fetch(BASE_URL + 'controller/moduleController.php', { // O el controlador correcto
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'}, // Para URLSearchParams
                body: new URLSearchParams({
                    action: 'deleteModule', // Asegúrate que esta acción exista en el controlador
                    id_modulo: id
                })
            })
            .then(res => res.json()) // Esperar JSON
            .then(data => {
                alert(data.message || (data.success ? "Módulo eliminado" : "Error al eliminar"));
                if (data.success) {
                    modulesTable(); // Recargar la tabla de módulos
                }
            })
            .catch(err => {
                console.error('Error al eliminar módulo:', err);
                alert('Error de conexión al eliminar módulo.');
            });
        }
    }

    // --- INICIALIZACIÓN PARA LA GESTIÓN DE LA TIENDA ---
    function initManageTienda() {
        const addItemForm = document.getElementById('addItemForm');
        const addItemResponseDiv = document.getElementById('addItemResponse');
        const itemsGalleryDiv = document.getElementById('itemsGallery');
        const deleteItemResponseDiv = document.getElementById('deleteItemResponse');

        // Función para mostrar mensajes de respuesta (específica de tienda o global)
        function showTiendaResponseMessage(element, message, type) {
            if (!element) return;
            element.className = 'response-message-tienda ' + type;
            element.textContent = message;
            element.style.display = 'block';
            setTimeout(() => {
                element.style.display = 'none';
            }, 4000);
        }

        // Función para renderizar los ítems en la galería
        function renderTiendaItems(items) {
            if (!itemsGalleryDiv) return;
            itemsGalleryDiv.innerHTML = ''; 
            if (!items || items.length === 0) {
                itemsGalleryDiv.innerHTML = '<p class="loading-items">No hay ítems en la tienda.</p>';
                return;
            }
            items.forEach(item => {
                const itemCard = document.createElement('div');
                itemCard.classList.add('item-card-tienda');
                itemCard.dataset.itemId = item.id_objeto;

                const img = document.createElement('img');
                img.src = BASE_URL + "view/" + item.contenido; 
                img.alt = `Ítem ${item.id_objeto}`;
                img.onerror = function() { this.src = 'https://placehold.co/100x100/222/fff?text=Error'; this.alt = 'Error al cargar imagen';};

                const itemIdDisplay = document.createElement('p');
                itemIdDisplay.classList.add('item-id-display');
                itemIdDisplay.textContent = `ID: ${item.id_objeto}`;

                const deleteButton = document.createElement('button');
                deleteButton.classList.add('btn-delete-item');
                deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i> Eliminar';
                deleteButton.type = 'button';

                deleteButton.addEventListener('click', function() {
                    handleDeleteTiendaItem(item.id_objeto);
                });

                itemCard.appendChild(img);
                itemCard.appendChild(itemIdDisplay);
                itemCard.appendChild(deleteButton);
                itemsGalleryDiv.appendChild(itemCard);
            });
        }

        // Cargar ítems al iniciar
        function loadTiendaItems() {
            if (!itemsGalleryDiv) return;
            itemsGalleryDiv.innerHTML = '<p class="loading-items">Cargando ítems...</p>'; // Mensaje inicial
            
            fetch(BASE_URL + 'controller/TiendaController.php?action_tienda=listItems', {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.items) {
                    renderTiendaItems(data.items);
                } else {
                    showTiendaResponseMessage(addItemResponseDiv, data.message || 'Error al cargar los ítems.', 'error');
                    itemsGalleryDiv.innerHTML = '<p class="loading-items">Error al cargar ítems.</p>';
                }
            })
            .catch(error => {
                console.error('Error en fetch loadTiendaItems:', error);
                showTiendaResponseMessage(addItemResponseDiv, 'Error de conexión al cargar ítems.', 'error');
                itemsGalleryDiv.innerHTML = '<p class="loading-items">Error de conexión.</p>';
            });
        }

        // Manejar envío del formulario para agregar ítem
        if (addItemForm) {
            addItemForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                showTiendaResponseMessage(addItemResponseDiv, 'Agregando ítem...', 'info');

                fetch(BASE_URL + 'controller/TiendaController.php?action_tienda=addItem', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showTiendaResponseMessage(addItemResponseDiv, data.message, 'success');
                        addItemForm.reset(); 
                        if (data.items) {
                            renderTiendaItems(data.items);
                        } else {
                            loadTiendaItems(); 
                        }
                    } else {
                        showTiendaResponseMessage(addItemResponseDiv, data.message || 'Error desconocido al agregar.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error en fetch addItem (Tienda):', error);
                    showTiendaResponseMessage(addItemResponseDiv, 'Error de conexión al agregar el ítem.', 'error');
                });
            });
        }

        // Manejar eliminación de ítem
        function handleDeleteTiendaItem(idObjeto) {
            if (!confirm(`¿Estás seguro de que deseas eliminar el ítem con ID ${idObjeto}?`)) {
                return;
            }
            showTiendaResponseMessage(deleteItemResponseDiv, 'Eliminando ítem...', 'info');

            fetch(BASE_URL + 'controller/TiendaController.php?action_tienda=deleteItem', {
                method: 'POST', 
                headers: { 'Content-Type': 'application/json', },
                body: JSON.stringify({ id_objeto: idObjeto }) 
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showTiendaResponseMessage(deleteItemResponseDiv, data.message, 'success');
                     if (data.items) { 
                        renderTiendaItems(data.items);
                    } else {
                        loadTiendaItems(); 
                    }
                } else {
                    showTiendaResponseMessage(deleteItemResponseDiv, data.message || 'Error al eliminar.', 'error');
                }
            })
            .catch(error => {
                console.error('Error en fetch deleteItem (Tienda):', error);
                showTiendaResponseMessage(deleteItemResponseDiv, 'Error de conexión al eliminar el ítem.', 'error');
            });
        }

        // Carga inicial de ítems para la tienda
        loadTiendaItems();
    }
    // --- FIN DE INICIALIZACIÓN PARA LA GESTIÓN DE LA TIENDA ---

</script>

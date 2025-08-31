// view/perfil/editarPerfil_script.js
document.addEventListener('DOMContentLoaded', function() {
    // Formulario de información
    const editProfileInfoForm = document.getElementById('editProfileInfoForm');
    const infoFormResponseDiv = document.getElementById('infoFormResponse');
    const nombreInput = document.getElementById('nombre_edit');
    const apellidoInput = document.getElementById('apellido_edit');
    const usuarioInput = document.getElementById('usuario_edit');
    const correoInput = document.getElementById('correo_edit');

    // Sección de íconos
    const currentProfileIconDisplay = document.getElementById('currentProfileIconDisplay');
    const selectableIconsGrid = document.getElementById('selectableIconsGrid');
    const selectedIconPathInput = document.getElementById('selectedIconPath');
    const saveIconButton = document.getElementById('saveIconButton');
    const iconFormResponseDiv = document.getElementById('iconFormResponse');

    let originalUserData = {}; // Para comparar si algo cambió
    let currentSelectedIconPath = '';

    function showResponseMessage(element, message, type) {
        if (!element) return;
        element.className = 'response-message-profile ' + type;
        element.textContent = message;
        element.style.display = 'block';
        setTimeout(() => {
            element.style.display = 'none';
        }, 4000);
    }

    // Cargar datos iniciales del perfil y los íconos
    function loadInitialData() {
        showResponseMessage(infoFormResponseDiv, 'Cargando datos del perfil...', 'info');
        fetch(BASE_URL_EDIT_PROFILE + 'controller/ProfileController.php?action_profile=loadEditData', {
            method: 'GET' // GET porque no enviamos cuerpo y es para obtener datos
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.user) {
                originalUserData = data.user;
                nombreInput.value = data.user.nombre || '';
                apellidoInput.value = data.user.apellido || '';
                usuarioInput.value = data.user.usuario || '';
                correoInput.value = data.user.correo || '';

                currentSelectedIconPath = (data.user.icono) || 'img/icons/default.png';
                currentProfileIconDisplay.src = BASE_URL_EDIT_PROFILE + "view/" + currentSelectedIconPath;
                selectedIconPathInput.value = BASE_URL_EDIT_PROFILE + "view/" + currentSelectedIconPath;

                renderSelectableIcons(data.selectable_icons || [], currentSelectedIconPath);
                showResponseMessage(infoFormResponseDiv, '', 'info'); // Limpiar mensaje de carga
            } else {
                showResponseMessage(infoFormResponseDiv, data.message || 'Error al cargar datos.', 'error');
            }
        })
        .catch(error => {
            console.error('Error loadInitialData:', error);
            showResponseMessage(infoFormResponseDiv, 'Error de conexión al cargar el perfil.', 'error');
        });
    }

    function renderSelectableIcons(icons, currentIcon) {
        selectableIconsGrid.innerHTML = '';
        if (!icons || icons.length === 0) {
            selectableIconsGrid.innerHTML = '<p>No hay íconos adicionales disponibles.</p>';
            return;
        }
        icons.forEach(icon => {
            const img = document.createElement('img');
            img.src = BASE_URL_EDIT_PROFILE + "view/" + icon.contenido;
            console.log(img.src);
            img.alt = `Ícono ${icon.id_objeto || 'default'}`;
            img.classList.add('selectable-icon');
            img.dataset.iconPath = icon.contenido;
            
            if (icon.contenido === currentIcon) {
                img.classList.add('selected');
            }

            img.addEventListener('click', function() {
                selectableIconsGrid.querySelectorAll('.selectable-icon').forEach(el => el.classList.remove('selected'));
                this.classList.add('selected');
                selectedIconPathInput.value = this.dataset.iconPath;
                saveIconButton.disabled = (this.dataset.iconPath === currentSelectedIconPath);
            });
            selectableIconsGrid.appendChild(img);
        });
    }

    // Guardar información del perfil
    if (editProfileInfoForm) {
        editProfileInfoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const updatedData = {
                action_profile: 'updateInfo',
                nombre: nombreInput.value.trim(),
                apellido: apellidoInput.value.trim(),
                usuario: usuarioInput.value.trim(),
                correo: correoInput.value.trim(),
            };

            // Validaciones básicas (más en el backend)
            if (!updatedData.nombre || !updatedData.apellido || !updatedData.usuario || !updatedData.correo) {
                showResponseMessage(infoFormResponseDiv, 'Todos los campos de información son requeridos.', 'error');
                return;
            }

            showResponseMessage(infoFormResponseDiv, 'Guardando información...', 'info');
            fetch(BASE_URL_EDIT_PROFILE + 'controller/ProfileController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(updatedData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showResponseMessage(infoFormResponseDiv, data.message, 'success');
                    originalUserData.nombre = updatedData.nombre; // Actualizar datos locales
                    originalUserData.apellido = updatedData.apellido;
                    originalUserData.usuario = updatedData.usuario;
                    originalUserData.correo = updatedData.correo;
                    // Actualizar header si es necesario (más complejo, requiere acceso al DOM del header)
                } else {
                    showResponseMessage(infoFormResponseDiv, data.message || 'Error al guardar.', 'error');
                }
            })
            .catch(error => {
                console.error('Error updateInfo:', error);
                showResponseMessage(infoFormResponseDiv, 'Error de conexión al guardar información.', 'error');
            });
        });
    }

    // Guardar ícono de perfil
    if (saveIconButton) {
        saveIconButton.addEventListener('click', function() {
            const newIconPath = selectedIconPathInput.value;
            if (!newIconPath || newIconPath === currentSelectedIconPath) {
                showResponseMessage(iconFormResponseDiv, 'No has seleccionado un nuevo ícono diferente.', 'info');
                return;
            }

            showResponseMessage(iconFormResponseDiv, 'Guardando foto de perfil...', 'info');
            fetch(BASE_URL_EDIT_PROFILE + 'controller/ProfileController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action_profile: 'updateIcon',
                    ruta_icono: newIconPath
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showResponseMessage(iconFormResponseDiv, data.message, 'success');
                    currentSelectedIconPath = data.new_icon_path;
                    currentProfileIconDisplay.src = BASE_URL_EDIT_PROFILE + currentSelectedIconPath;
                    saveIconButton.disabled = true;
                    // Actualizar ícono en el header (más complejo)
                } else {
                    showResponseMessage(iconFormResponseDiv, data.message || 'Error al guardar ícono.', 'error');
                }
            })
            .catch(error => {
                console.error('Error updateIcon:', error);
                showResponseMessage(iconFormResponseDiv, 'Error de conexión al guardar ícono.', 'error');
            });
        });
    }

    // Carga inicial
    loadInitialData();
});

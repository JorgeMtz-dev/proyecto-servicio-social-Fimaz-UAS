<?php 
// view/perfil/perfil.php
include_once( __DIR__ . '/../../config/config.php');
include_once(BASE_PATH . 'view/header/header.php'); 

// Asegurarse que la sesión esté iniciada y tengamos id_usuario
if (!isset($_SESSION['id_usuario'])) {
    // Si no hay sesión, redirigir al login o mostrar error
    header("Location: " . BASE_URL . "view/login/login.php");
    exit();
}
$id_usuario_sesion = $_SESSION['id_usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>view/perfil/style.css">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
<!-- Fondo interactivo -->
<div id="particles-js"></div>

<div class="container-profile">
    <div class="profile-card-horizontal" id="profileCard">
        <div class="profile-image-section">
            <img src="<?= BASE_URL ?>view/img/icons/default.png" alt="Icono de Perfil" id="icono" 
                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>view/img/icons/default.png';">
        </div>
        <div class="profile-details-section">
            <h2 id="nombreCompleto">Cargando...</h2>
            <p class="username-profile"><i class="fas fa-user"></i> Usuario: <span id="usuario"></span></p>
            <p class="email-profile"><i class="fas fa-envelope"></i> Correo: <span id="correo"></span></p>
            
            <div class="stats-container">
                <div class="stat-item">
                    <i class="fas fa-coins"></i>
                    <span>Monedas:</span>
                    <strong id="monedas">0</strong>
                </div>
                <div class="stat-item">
                    <i class="fas fa-star"></i>
                    <span>Experiencia:</span>
                    <strong id="experiencia">0</strong>
                </div>
            </div>
            
            <div class="role-badge-profile" id="rol"></div>
            
            <div class="button-group-profile">
                <button onclick="editarPerfil()" class="btn-profile btn-edit">
                    <i class="fas fa-edit"></i> Editar Perfil
                </button>
                <button onclick="cerrarSesion()" class="btn-profile btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </button>
            </div>
        </div>
    </div>
    <div id="profileErrorMessage" class="profile-error-message" style="display:none;"></div>
</div>

<script>
    const BASE_URL_PROFILE = "<?= BASE_URL ?>"; // Usar un nombre específico para evitar colisiones si hay otras BASE_URL en la página
    const ID_USUARIO_PROFILE = <?= json_encode($id_usuario_sesion) ?>;
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreCompletoEl = document.getElementById("nombreCompleto");
    const usuarioEl = document.getElementById("usuario");
    const correoEl = document.getElementById("correo");
    const iconoEl = document.getElementById("icono");
    const rolEl = document.getElementById("rol");
    const monedasEl = document.getElementById("monedas");
    const experienciaEl = document.getElementById("experiencia");
    const profileCardEl = document.getElementById("profileCard");
    const profileErrorMessageEl = document.getElementById("profileErrorMessage");

    if (!ID_USUARIO_PROFILE) {
        showProfileError("Error: Usuario no identificado.");
        return;
    }

    const requestData = {
        action: "getUser", // Esta es la acción que tu userController.php espera
        id_usuario: ID_USUARIO_PROFILE
    };

    fetch(BASE_URL_PROFILE + "controller/userController.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(requestData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.user) {
            const user = data.user;
            nombreCompletoEl.textContent = `${user.nombre || ''} ${user.apellido || ''}`.trim() || 'Nombre no disponible';
            usuarioEl.textContent = user.usuario || 'N/A';
            correoEl.textContent = user.correo || 'N/A';
            
            // La ruta del icono debe ser relativa a la raíz del proyecto o absoluta
            // Tu userModel guarda 'view/img/icons/default.png', así que BASE_URL + user.icono es correcto.
            iconoEl.src = user.icono ? (BASE_URL_PROFILE + "view/" + user.icono) : (BASE_URL_PROFILE + "view/img/icons/default.png");
            
            rolEl.textContent = user.rol == 1 ? "Administrador" : "Estudiante";
            
            // Mostrar monedas y experiencia (asegurándose de que existan en la respuesta user)
            monedasEl.textContent = user.monedas !== undefined ? user.monedas : '0';
            experienciaEl.textContent = user.experiencia !== undefined ? user.experiencia : '0';

        } else {
            showProfileError(data.message || "Error al cargar los datos del perfil.");
        }
    })
    .catch(error => {
        console.error("Error al cargar perfil:", error);
        showProfileError("Error de conexión o del servidor al cargar el perfil.");
    });

    function showProfileError(message) {
        if (profileCardEl) profileCardEl.style.display = 'none'; // Ocultar la tarjeta
        if (profileErrorMessageEl) {
            profileErrorMessageEl.textContent = message;
            profileErrorMessageEl.style.display = 'block';
        }
    }
});

function editarPerfil() {
    // Implementar o redirigir a la página de edición de perfil
   // alert("Función 'Editar Perfil' aún no implementada.");
     window.location.href = BASE_URL_PROFILE + 'view/perfil/editarPerfil.php'; 
}

function cerrarSesion() {
    window.location.href = BASE_URL_PROFILE + "controller/logout.php";
}
</script>
<!-- Script del fondo interactivo -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script src="<?= BASE_URL ?>view/login/particles-config.js"></script> <!-- Asegúrate que esta ruta es correcta -->

</body>
</html>

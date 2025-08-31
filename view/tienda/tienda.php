<?php
// view/tienda/tienda.php
require_once(__DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'view/header/header.php'); // Asume que header.php inicia session_start()

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "view/login/login.php");
    exit();
}
$id_usuario = $_SESSION['id_usuario'];
?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/tienda/style-tienda.css">
<!-- Font Awesome para iconos (opcional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="user-shop-container">
    <header class="shop-header">
        <h1><i class="fas fa-shopping-bag"></i> Tienda de Ítems</h1>
        <div class="user-coins-display">
            <i class="fas fa-coins"></i> Mis Monedas: <span id="userCoinsBalance">Cargando...</span>
        </div>
    </header>

    <div id="shopItemsGrid" class="shop-items-grid">
        <p class="shop-loading-message">Cargando ítems disponibles...</p>
        <!-- Los ítems se cargarán aquí por JavaScript -->
    </div>
    
    <div id="shopResponseMessage" class="shop-response-message"></div>
</div>

<script>
    const BASE_URL_USER_SHOP = "<?= BASE_URL ?>";
    // No necesitamos pasar id_usuario aquí, ya que el controlador lo tomará de la sesión.
</script>
<script src="<?= BASE_URL ?>view/tienda/tienda_script.js"></script>

</body>
</html>

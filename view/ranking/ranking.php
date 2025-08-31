<?php
// view/ranking/ranking.php
require_once(__DIR__ . '/../../config/config.php');
require_once(BASE_PATH . 'view/header/header.php'); // Asume que header.php inicia session_start()
require_once(BASE_PATH . 'model/userModel.php');

// Redirigir si no hay sesión de usuario (opcional, el ranking podría ser público)
// if (!isset($_SESSION['id_usuario'])) {
//     // header("Location: " . BASE_URL . "view/login/login.php");
//     // exit();
// }

$database = new Database();
$userModel = new UserModel($database);

// Obtener todos los usuarios para el ranking. Podrías limitar esto si son muchos.
$rankingData = $userModel->getRankingByExperiencia(); 
?>

<link rel="stylesheet" href="<?= BASE_URL ?>view/ranking/style-ranking.css">
<!-- Font Awesome para iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" xintegrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUA6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />


<div class="ranking-container">
    <h1><i class="fas fa-trophy"></i> Ranking de Jugadores <i class="fas fa-trophy"></i></h1>
    <p class="ranking-subtitle">¡Compite por el primer puesto y gana recompensas!</p>

    <?php if (empty($rankingData)): ?>
        <p class="no-data-message">Aún no hay datos en el ranking. ¡Sé el primero en aparecer!</p>
    <?php else: ?>
        
        <div class="top-players-container">
            <?php for ($i = 0; $i < min(3, count($rankingData)); $i++): ?>
                <?php 
                    $player = $rankingData[$i];
                    // Construir la ruta del ícono correctamente
                    $icon_path = !empty($player['icono']) ? "view/" . htmlspecialchars($player['icono']) : "view/img/icons/default.png";
                ?>
                <div class="player-card top-player top-<?= $i + 1 ?>">
                    <div class="player-rank-badge rank-<?= $i + 1 ?>">
                        <span><?= $i + 1 ?></span>
                        <i class="fas <?= ($i == 0) ? 'fa-crown' : (($i == 1) ? 'fa-medal' : 'fa-award') ?>"></i>
                    </div>
                    <img src="<?= BASE_URL . $icon_path ?>" 
                         alt="Icono de <?= htmlspecialchars($player['usuario']) ?>" 
                         class="player-icon"
                         onerror="this.onerror=null;this.src='<?= BASE_URL ?>view/img/icons/default.png';">
                    <h3 class="player-name"><?= htmlspecialchars($player['usuario']) ?></h3>
                    <p class="player-score">
                        <i class="fas fa-star"></i> <?= number_format($player['experiencia']) ?> EXP
                    </p>
                    <!-- Si quieres mostrar monedas para el top 3 también, descomenta lo siguiente: -->
                    <!--
                    <p class="player-coins">
                        <i class="fas fa-coins"></i> <?= number_format($player['monedas']) ?> Monedas
                    </p>
                    -->
                </div>
            <?php endfor; ?>
        </div>

        <?php if (count($rankingData) > 3): ?>
            <div class="other-players-container">
                <h2>Más Jugadores Destacados</h2>
                <ul class="ranking-list">
                    <?php for ($i = 3; $i < count($rankingData); $i++): ?>
                        <?php 
                            $player = $rankingData[$i];
                            // Construir la ruta del ícono correctamente
                            $icon_path_list = !empty($player['icono']) ? "view/" . htmlspecialchars($player['icono']) : "view/img/icons/default.png";
                        ?>
                        <li class="player-list-item">
                            <span class="player-rank-list"><?= $i + 1 ?>.</span>
                            <img src="<?= BASE_URL . $icon_path_list ?>" 
                                 alt="Icono de <?= htmlspecialchars($player['usuario']) ?>" 
                                 class="player-icon-list"
                                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>view/img/icons/default.png';">
                            <span class="player-name-list"><?= htmlspecialchars($player['usuario']) ?></span>
                            <span class="player-score-list">
                                <?= number_format($player['experiencia']) ?> EXP
                                <i class="fas fa-star score-icon"></i>
                            </span>
                        </li>
                    <?php endfor; ?>
                </ul>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<!-- El script de Font Awesome lo moví al head en la versión anterior, pero si lo tienes al final y funciona, está bien.
     Considera cargarlo una sola vez en tu header.php principal. -->
<!-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> -->
</body>
</html>

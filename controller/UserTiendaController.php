<?php
// controller/UserTiendaController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../model/TiendaModel.php';
require_once __DIR__ . '/../model/UserModel.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

session_start(); // Necesario para obtener el id_usuario de la sesión

class UserTiendaController {
    private $tiendaModel;
    private $userModel;
    private const ITEM_COST = 10; // Costo fijo de todos los ítems

    public function __construct() {
        $database = new Database();
        $this->tiendaModel = new TiendaModel($database);
        $this->userModel = new UserModel($database);
    }

    public function loadShopData() {
        if (!isset($_SESSION['id_usuario'])) {
            http_response_code(401); // Unauthorized
            echo json_encode(["success" => false, "message" => "Usuario no autenticado."]);
            return;
        }
        $id_usuario = $_SESSION['id_usuario'];

        $user_coins = $this->userModel->getUserCoins($id_usuario);
        $available_items = $this->tiendaModel->getItemsAvailableForUser($id_usuario);
        
        echo json_encode([
            "success" => true,
            "user_coins" => $user_coins,
            "items" => $available_items,
            "item_cost" => self::ITEM_COST
        ]);
    }

    public function buyItem() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["success" => false, "message" => "Método no permitido."]);
            return;
        }
        if (!isset($_SESSION['id_usuario'])) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Usuario no autenticado."]);
            return;
        }
        $id_usuario = $_SESSION['id_usuario'];

        $data = json_decode(file_get_contents("php://input"), true);
        $id_objeto = $data['id_objeto'] ?? null;

        if (!$id_objeto || !filter_var($id_objeto, FILTER_VALIDATE_INT)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID de objeto no válido."]);
            return;
        }

        // Verificar si el usuario ya posee el ítem (doble chequeo)
        $ownedItems = $this->userModel->getOwnedItems($id_usuario);
        if (in_array($id_objeto, $ownedItems)) {
            http_response_code(409); // Conflict
            echo json_encode(["success" => false, "message" => "Ya posees este ítem."]);
            return;
        }
        
        // Verificar si el usuario tiene suficientes monedas
        $user_coins = $this->userModel->getUserCoins($id_usuario);
        if ($user_coins < self::ITEM_COST) {
            http_response_code(402); // Payment Required (o 400 Bad Request)
            echo json_encode(["success" => false, "message" => "No tienes suficientes monedas."]);
            return;
        }

        if ($this->userModel->purchaseItem($id_usuario, (int)$id_objeto, self::ITEM_COST)) {
            $new_user_coins = $this->userModel->getUserCoins($id_usuario); // Obtener monedas actualizadas
            $new_available_items = $this->tiendaModel->getItemsAvailableForUser($id_usuario); // Actualizar lista de ítems
            echo json_encode([
                "success" => true, 
                "message" => "¡Compra exitosa!",
                "user_coins" => $new_user_coins,
                "items" => $new_available_items
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Error al procesar la compra."]);
        }
    }
}

$action = $_GET['action_user_tienda'] ?? '';
if (empty($action) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action_user_tienda'] ?? '';
}


$controller = new UserTiendaController();

switch ($action) {
    case 'loadShopData':
        $controller->loadShopData();
        break;
    case 'buyItem':
        $controller->buyItem();
        break;
    default:
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción de tienda de usuario no válida."]);
        break;
}
?>

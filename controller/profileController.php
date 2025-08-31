<?php
// controller/ProfileController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../model/userModel.php';
require_once __DIR__ . '/../model/TiendaModel.php'; // Para obtener ítems de la tienda

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Ajustar en producción
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

session_start();

class ProfileController {
    private $userModel;
    private $tiendaModel;

    public function __construct() {
        $database = new Database();
        $this->userModel = new UserModel($database);
        $this->tiendaModel = new TiendaModel($database);
    }

    public function loadEditData() {
        if (!isset($_SESSION['id_usuario'])) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Usuario no autenticado."]);
            return;
        }
        $id_usuario = $_SESSION['id_usuario'];

        $userData = $this->userModel->getUserDataById($id_usuario);
        $ownedIcons = $this->userModel->getOwnedProfileIcons($id_usuario); // Ítems de perfil comprados
        
        // Añadir el ícono por defecto a la lista de seleccionables si no es el actual
        $defaultIconPath = 'img/icons/default.png';
        $defaultIconObject = ['id_objeto' => 'default', 'contenido' => $defaultIconPath, 'tipo' => 0];
        
        $allSelectableIcons = [$defaultIconObject];
        foreach($ownedIcons as $icon) {
            // Evitar duplicar el default si ya es el icono actual o está en la tienda con la misma ruta
            if ($icon['contenido'] !== $defaultIconPath) {
                $allSelectableIcons[] = $icon;
            }
        }
        // Asegurar que el ícono default esté una sola vez si es el actual y no se compró uno igual.
        // Esta lógica puede simplificarse si el default no se lista como "comprado".
        // Si el ícono actual del usuario es el default y no está en la lista de comprados, ya está incluido.
        // Si el ícono actual es uno comprado y no es el default, el default se añade como opción.


        if ($userData) {
            echo json_encode([
                "success" => true, 
                "user" => $userData,
                "selectable_icons" => $allSelectableIcons
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Datos de usuario no encontrados."]);
        }
    }

    public function updateInfo() {
        if (!isset($_SESSION['id_usuario'])) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Usuario no autenticado."]);
            return;
        }
        $id_usuario = $_SESSION['id_usuario'];

        $data = json_decode(file_get_contents("php://input"), true);

        $nombre = trim($data['nombre'] ?? '');
        $apellido = trim($data['apellido'] ?? '');
        $correo = trim(filter_var($data['correo'] ?? '', FILTER_SANITIZE_EMAIL));
        $usuario = trim($data['usuario'] ?? '');

        if (empty($nombre) || empty($apellido) || empty($correo) || empty($usuario)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Todos los campos son requeridos."]);
            return;
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Formato de correo electrónico inválido."]);
            return;
        }
        // Aquí podrías añadir más validaciones para longitud, caracteres, etc.

        $result = $this->userModel->updateUserProfileInfo($id_usuario, $nombre, $apellido, $correo, $usuario);

        if ($result === true) {
            // Actualizar nombre de usuario en la sesión si cambió
            if ($_SESSION['usuario'] !== $usuario) {
                $_SESSION['usuario'] = $usuario;
            }
            echo json_encode(["success" => true, "message" => "Perfil actualizado exitosamente."]);
        } elseif ($result === "username_exists") {
             http_response_code(409); // Conflict
            echo json_encode(["success" => false, "message" => "El nombre de usuario ya está en uso."]);
        } elseif ($result === "email_exists") {
            http_response_code(409);
            echo json_encode(["success" => false, "message" => "El correo electrónico ya está en uso."]);
        }
        else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Error al actualizar el perfil."]);
        }
    }

    public function updateIcon() {
        if (!isset($_SESSION['id_usuario'])) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Usuario no autenticado."]);
            return;
        }
        $id_usuario = $_SESSION['id_usuario'];
        $data = json_decode(file_get_contents("php://input"), true);
        $ruta_icono = $data['ruta_icono'] ?? null;

        if (empty($ruta_icono)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "No se seleccionó ningún ícono."]);
            return;
        }

        // Validar que la ruta del ícono sea una permitida (default o una comprada)
        $defaultIconPath = 'img/icons/default.png';
        $isDefault = ($ruta_icono === $defaultIconPath);
        $isOwned = false;
        if (!$isDefault) {
            $ownedIcons = $this->userModel->getOwnedProfileIcons($id_usuario);
            foreach ($ownedIcons as $owned) {
                if ($owned['contenido'] === $ruta_icono) {
                    $isOwned = true;
                    break;
                }
            }
        }

        if (!$isDefault && !$isOwned) {
            http_response_code(403); // Forbidden
            echo json_encode(["success" => false, "message" => "Ícono no válido o no adquirido."]);
            return;
        }

        if ($this->userModel->updateUserIcon($id_usuario, $ruta_icono)) {
            $_SESSION['icono'] = $ruta_icono; // Actualizar ícono en la sesión
            echo json_encode(["success" => true, "message" => "Foto de perfil actualizada.", "new_icon_path" => $ruta_icono]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Error al actualizar la foto de perfil."]);
        }
    }
}

$action = $_GET['action_profile'] ?? ''; // Para GET
if (empty($action) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action_profile'] ?? ''; // Para POST JSON
}


$controller = new ProfileController();

switch ($action) {
    case 'loadEditData':
        $controller->loadEditData();
        break;
    case 'updateInfo':
        $controller->updateInfo();
        break;
    case 'updateIcon':
        $controller->updateIcon();
        break;
    default:
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción de perfil no válida."]);
        break;
}
?>

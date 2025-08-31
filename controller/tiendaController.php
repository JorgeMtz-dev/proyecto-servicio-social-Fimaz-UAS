<?php
// controller/TiendaController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../model/TiendaModel.php';

// Establecer el tipo de contenido para respuestas JSON
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Ajustar en producción
header("Access-Control-Allow-Methods: POST, GET, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

class TiendaController {
    private $tiendaModel;

    public function __construct() {
        $database = new Database();
        $this->tiendaModel = new TiendaModel($database);
    }

    public function listItems() {
        $items = $this->tiendaModel->getAllItems();
        echo json_encode(["success" => true, "items" => $items]);
    }

    public function addItem() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Method Not Allowed
            echo json_encode(["success" => false, "message" => "Método no permitido."]);
            return;
        }

        // El tipo es opcional, por defecto 0 para imágenes de perfil
        $tipo = isset($_POST['tipo_item']) ? (int)$_POST['tipo_item'] : 0;
        $nombre_item = $_POST['nombre_item'] ?? 'Nuevo Ítem'; // Nombre descriptivo opcional

        if (empty($_FILES['imagen_item'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "No se ha subido ninguna imagen."]);
            return;
        }

        $file = $_FILES['imagen_item'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Error al subir el archivo: " . $file['error']]);
            return;
        }

        // Validar tipo de archivo (ejemplo: solo imágenes)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Tipo de archivo no permitido. Sube JPG, PNG, GIF o WEBP."]);
            return;
        }

        // Directorio de subida para los ítems de la tienda (imágenes de perfil)
        $uploadDir = BASE_PATH . "view/img/tienda/perfil/"; // Asegúrate que esta ruta exista y tenga permisos
        $fileName = uniqid('item_') . '_' . basename($file["name"]);
        $targetFilePath = $uploadDir . $fileName;

        if (!file_exists($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                 http_response_code(500);
                 echo json_encode(["success" => false, "message" => "Error al crear el directorio de subida."]);
                 return;
            }
        }

        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            $contenidoPath = "img/tienda/perfil/" . $fileName; // Ruta relativa para la BD

            if ($this->tiendaModel->addItem($contenidoPath, $tipo)) {
                // Obtener el ítem recién agregado para devolverlo
                // Esto requiere una función como getLastInsertedId o modificar addItem para devolver el objeto.
                // Por simplicidad, aquí solo confirmamos.
                $items = $this->tiendaModel->getAllItems(); // Recargar todos para actualizar la vista
                echo json_encode(["success" => true, "message" => "Ítem agregado exitosamente.", "items" => $items]);
            } else {
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "Error al guardar el ítem en la base de datos."]);
                // Si falla al guardar en BD, eliminar el archivo subido
                if (file_exists($targetFilePath)) unlink($targetFilePath);
            }
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Error al mover el archivo subido."]);
        }
    }

    public function deleteItem() {
        // Para el método DELETE, los datos suelen venir en el cuerpo o como parámetros de URL.
        // Si se envía como JSON en el cuerpo:
        $data = json_decode(file_get_contents("php://input"), true);
        $id_objeto = $data['id_objeto'] ?? null;

        // Si se envía como parámetro de URL (ej. DELETE /tiendaController.php?id_objeto=X)
        // if (!$id_objeto && isset($_GET['id_objeto'])) {
        //     $id_objeto = (int)$_GET['id_objeto'];
        // }
        
        // Si se envía como x-www-form-urlencoded en el cuerpo (común con fetch DELETE)
        if (!$id_objeto && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
            parse_str(file_get_contents("php://input"), $delete_vars);
            $id_objeto = $delete_vars['id_objeto'] ?? null;
        }
         // O si se envía como POST con action=deleteItem
        if (!$id_objeto && isset($_POST['id_objeto']) && ($_POST['action_tienda'] ?? '') === 'deleteItem') {
            $id_objeto = $_POST['id_objeto'];
        }


        if (!$id_objeto || !filter_var($id_objeto, FILTER_VALIDATE_INT)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID de objeto no válido o no proporcionado."]);
            return;
        }
        
        // Opcional: Eliminar el archivo físico antes de borrar de la BD
        $item = $this->tiendaModel->getItemById((int)$id_objeto);
        if ($item && !empty($item['contenido'])) {
            $filePath = BASE_PATH . $item['contenido'];
            if (file_exists($filePath)) {
                unlink($filePath); // Eliminar el archivo de imagen del servidor
            }
        }


        if ($this->tiendaModel->deleteItem((int)$id_objeto)) {
            $items = $this->tiendaModel->getAllItems(); // Recargar todos para actualizar la vista
            echo json_encode(["success" => true, "message" => "Ítem eliminado exitosamente.", "items" => $items]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Error al eliminar el ítem de la base de datos."]);
        }
    }
}

// Determinar la acción
// Si se usa un solo endpoint, la acción puede venir en el cuerpo o como parámetro
$action = $_REQUEST['action_tienda'] ?? ''; // Usar un nombre de acción específico para la tienda

// Si se usan métodos HTTP para distinguir acciones (RESTful)
// $requestMethod = $_SERVER['REQUEST_METHOD'];

$controller = new TiendaController();

switch ($action) {
    case 'listItems':
        $controller->listItems();
        break;
    case 'addItem':
        $controller->addItem();
        break;
    case 'deleteItem': // Esta acción se llamará desde JS con el id_objeto en el cuerpo
        $controller->deleteItem();
        break;
    default:
        // Si no se especifica acción, por defecto listar ítems (o devolver error)
        // $controller->listItems(); 
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción de tienda no válida o no especificada."]);
        break;
}
?>

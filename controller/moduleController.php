<?php
// controller/moduleController.php
require_once __DIR__ . '/../model/userModel.php';
require_once __DIR__ . '/../model/moduleModel.php';
require_once __DIR__ . '/../config/config.php';

// No establecer Content-Type: application/json globalmente si algunas acciones redireccionan o sirven HTML.

class ModuleController {
    private $model;

    public function __construct() {
        $database = new Database();
        $this->model = new ModuleModel($database);
    }

    public function create() {
        header("Content-Type: application/json"); // Esta acción sí devuelve JSON
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $titulo = $_POST["titulo"] ?? null;
            $resumen = $_POST["resumen"] ?? null;
            $monedas = $_POST["monedas"] ?? null;
            $experiencia = $_POST["experiencia"] ?? null;
            
            $portadaPath = ""; 
            if (!empty($_FILES["portada"]["name"])) {
                $uploadDir = BASE_PATH . "view/img/modules/"; 
                $fileName = uniqid() . '_' . basename($_FILES["portada"]["name"]);
                $targetFilePath = $uploadDir . $fileName;
                
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                if (move_uploaded_file($_FILES["portada"]["tmp_name"], $targetFilePath)) {
                    $portadaPath = "view/img/modules/" . $fileName; 
                } else {
                    echo json_encode(["success" => false, "message" => "Error al subir la imagen."]);
                    return;
                }
            } else {
                 echo json_encode(["success" => false, "message" => "La imagen de portada es requerida para crear."]);
                 return;
            }

            if (!$titulo || !$resumen || $monedas === null || $experiencia === null) {
                echo json_encode(["success" => false, "message" => "Todos los campos son requeridos."]);
                return;
            }

            $result = $this->model->createModule($titulo, $resumen, $portadaPath, (int)$monedas, (int)$experiencia);
            
            if ($result) {
                echo json_encode(["success" => true, "message" => "Módulo creado exitosamente"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error al crear el módulo"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Método no permitido para crear."]);
        }
    }
    
    public function update() {
        header("Content-Type: application/json"); // Esta acción sí devuelve JSON
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id_modulo = $_POST["id_modulo"] ?? null;
            $titulo = $_POST["titulo"] ?? null;
            $resumen = $_POST["resumen"] ?? null;
            $monedas = $_POST["monedas"] ?? null;
            $experiencia = $_POST["experiencia"] ?? null;

            if (!$id_modulo || !$titulo || !$resumen || $monedas === null || $experiencia === null) {
                echo json_encode(["success" => false, "message" => "ID de módulo y todos los campos (excepto nueva portada) son requeridos."]);
                return;
            }

            $portadaPath = ""; 
            if (!empty($_FILES["portada_edit"]["name"])) { 
                $uploadDir = BASE_PATH . "view/img/modules/";
                $fileName = uniqid() . '_' . basename($_FILES["portada_edit"]["name"]);
                $targetFilePath = $uploadDir . $fileName;

                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $moduloActual = $this->model->obtenerModulo((int)$id_modulo);

                if (move_uploaded_file($_FILES["portada_edit"]["tmp_name"], $targetFilePath)) {
                    $portadaPath = "view/img/modules/" . $fileName;
                } else {
                    echo json_encode(["success" => false, "message" => "Error al subir la nueva imagen."]);
                    return;
                }
            }

            $result = $this->model->actualizarModulo((int)$id_modulo, $titulo, $resumen, $portadaPath, (int)$monedas, (int)$experiencia);
            
            if ($result) {
                if (!empty($portadaPath) && isset($moduloActual) && !empty($moduloActual['portada']) && $moduloActual['portada'] !== $portadaPath && file_exists(BASE_PATH . $moduloActual['portada'])) {
                    unlink(BASE_PATH . $moduloActual['portada']);
                }
                echo json_encode(["success" => true, "message" => "Módulo actualizado exitosamente"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error al actualizar el módulo."]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Método no permitido para actualizar."]);
        }
    }

    public function listModules(){
        header("Content-Type: application/json"); // Esta acción sí devuelve JSON
        echo json_encode($this->model->listarModulos());
        exit;
    }

    public function deleteModule() {
        header("Content-Type: application/json"); // Esta acción devuelve JSON
        if ($_SERVER["REQUEST_METHOD"] === "POST") { // La llamada JS usa POST
            $id_modulo = $_POST['id_modulo'] ?? null;

            if (!$id_modulo || !filter_var($id_modulo, FILTER_VALIDATE_INT)) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "ID de módulo no válido."]);
                return;
            }

            // La función eliminarModulo en el modelo ya se encarga de eliminar problemas asociados
            $result = $this->model->eliminarModulo((int)$id_modulo);

            if ($result) {
                echo json_encode(["success" => true, "message" => "Módulo y sus problemas asociados eliminados exitosamente."]);
            } else {
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "Error al eliminar el módulo."]);
            }
        } else {
            http_response_code(405); // Method Not Allowed
            echo json_encode(["success" => false, "message" => "Método no permitido para eliminar módulo."]);
        }
    }
}

$action = $_GET['action'] ?? ''; 
if (empty($action) && isset($_POST['action'])) { 
    $action = $_POST['action'];
}

$controller = new ModuleController();

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'updateModule':
        $controller->update();
        break;
    case 'list': 
        $controller->listModules();
        break;
    case 'deleteModule': // Nueva acción para eliminar módulo
        $controller->deleteModule();
        break;
    default:
        header("Content-Type: application/json"); 
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción no válida o no especificada en moduleController: " . htmlspecialchars($action)]);
        break; 
}
?>

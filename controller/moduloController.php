<?php
// controller/moduloController.php

require_once __DIR__ . '/../model/moduleModel.php';
require_once __DIR__ . '/../config/config.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

class ModuloController {
    private $moduleModel;

    public function __construct() {
        $database = new Database();
        $this->moduleModel = new ModuleModel($database);
    }
    public function agregarProblema($data){
        //pregunta , opciones, tipo, respuesta,explicacion, id_modulo
        $pregunta = $data['pregunta'];
        $opciones = $data['opciones'];
        $tipo = $data['tipo'];
        $respuesta = $data['respuesta'];
        $explicacion = $data['explicacion'];
        $id_modulo = $data['id_modulo'];

        $ok = $this->moduleModel->agregarProblema($pregunta, $opciones,$tipo, $respuesta,$explicacion,$id_modulo);
        echo json_encode(["message" => $ok ? "Problema agregado exitosamente" : "Error al agregar problema"]);
    }
    public function deleteProblem($data){
        
        $id_pregunta = $data['id_problema'];

        $ok = $this->moduleModel->deleteProblemById($id_pregunta);
        echo json_encode(["message" => $ok ? "Problema eliminado exitosamente" : "Error al eliminar problema"]);
    
    }
    public function updateProblem($data) {
        $id_problema = $data['id_problema'] ?? null;
        $pregunta = $data['pregunta'] ?? null;
        $opciones_str = $data['opciones'] ?? null; // String de opciones separadas por ~
        $respuesta = $data['respuesta'] ?? null; // Número de opción (1-indexed)
        $explicacion = $data['explicacion'] ?? '';

        if (!$id_problema || !$pregunta || $opciones_str === null || $respuesta === null) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Faltan datos requeridos para actualizar el problema."]);
            return;
        }

        $success = $this->moduleModel->updateProblem((int)$id_problema, $pregunta, $opciones_str, $respuesta, $explicacion);
        if ($success) {
            echo json_encode(["success" => true, "message" => "Problema actualizado exitosamente."]);
        } else {
            echo json_encode(["success" => false, "message" => "Error al actualizar el problema."]);
        }
    }
    
}

// Leer el input recibido del fetch
$input = file_get_contents("php://input");

// Verificar si se recibieron datos
if (empty($input)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Cuerpo de la solicitud vacío."]);
    exit();
}

$data = json_decode($input, true);

// Validar si se pudo decodificar el JSON
if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "No se recibieron datos válidos."]);
    exit();
}

$action = $data['action'] ?? '';

$controller = new moduloController();

switch ($action) {
    case 'agregarProblema':
        $controller->agregarProblema($data);
        break;
    case 'deleteProblem':
        $controller->deleteProblem($data);
        break;
    case 'updateProblem': // Nueva acción
        $controller->updateProblem($data);
        break;
    default:
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción no válida: " . $action]);
}
?>

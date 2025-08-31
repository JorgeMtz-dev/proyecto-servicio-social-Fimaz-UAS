<?php
// controller/progresoController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../model/userModel.php'; 
require_once __DIR__ . '/../model/moduleModel.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

session_start();

class ProgresoController {
    private $userModel;
    private $moduleModel;

    public function __construct() {
        $database = new Database();
        $this->userModel = new UserModel($database);
        $this->moduleModel = new ModuleModel($database);
    }

    public function evaluarYGuardarProgreso($data) {
        if (empty($data['id_usuario']) || empty($data['id_modulo']) || !isset($data['aprobado'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Faltan datos requeridos."]);
            return;
        }

        $id_usuario = filter_var($data['id_usuario'], FILTER_VALIDATE_INT);
        $id_modulo = filter_var($data['id_modulo'], FILTER_VALIDATE_INT);
        $aprobado = filter_var($data['aprobado'], FILTER_VALIDATE_BOOLEAN);

        if (!$id_usuario || !$id_modulo) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Datos de usuario o módulo inválidos."]);
            return;
        }
        
        if ($aprobado) {
            // Verificar si el usuario ya había completado este módulo antes
            $yaCompletadoAntes = $this->userModel->verificarProgresoExistente($id_usuario, $id_modulo);

            if ($yaCompletadoAntes) {
                // Si ya estaba completado, no se hace nada más (ni bonus ni nuevos puntos).
                http_response_code(200);
                echo json_encode(["success" => true, "message" => "Módulo ya estaba completado. No se otorgan nuevos puntos."]);
                return;
            }

            // --- INICIO DE LÓGICA DE BONUS (solo para la primera vez que se completa) ---
            
            // 1. Obtener la posición del jugador ANTES de registrar su propio progreso.
            $completionRank = $this->moduleModel->getCompletionCountForModule($id_modulo); // 0 para el 1ro, 1 para el 2do...

            // 2. Marcar el módulo como completado AHORA, para que los siguientes usuarios obtengan el ranking correcto.
            $exitoProgreso = $this->userModel->marcarModuloCompletado($id_usuario, $id_modulo);

            if (!$exitoProgreso) {
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "Error al guardar el progreso en la base de datos."]);
                return;
            }

            // 3. Calcular el multiplicador del bonus basado en el ranking obtenido.
            $bonusMultiplier = 1.0; // Bonus por defecto es 0% (multiplicador de 1.0)
            if ($completionRank < 10) { // Bonus para los primeros 10 jugadores (ranking de 0 a 9)
                // 1er lugar (rank 0) => 100% bonus -> multiplicador 2.0
                // 2do lugar (rank 1) => 90% bonus -> multiplicador 1.9
                // ...
                // 10mo lugar (rank 9) => 10% bonus -> multiplicador 1.1
                $bonusPercentage = 1.0 - ($completionRank * 0.1);
                $bonusMultiplier += $bonusPercentage;
            }

            // 4. Calcular puntos y aplicar bonus.
            $moduloInfo = $this->moduleModel->obtenerModulo($id_modulo);
            if ($moduloInfo) {
                $monedasBase = (int)$moduloInfo['monedas'];
                $experienciaBase = (int)$moduloInfo['experiencia'];

                // Aplicar el bonus a las recompensas
                $monedasGanadas = floor($monedasBase * $bonusMultiplier);
                $experienciaGanada = floor($experienciaBase * $bonusMultiplier);
                
                $this->userModel->actualizarPuntajeUsuario($id_usuario, $monedasGanadas, $experienciaGanada);

                // 5. Preparar un mensaje de éxito claro para el usuario.
                $bonusMessage = "";
                if ($bonusMultiplier > 1.0) {
                    $bonusPercentValue = ($bonusMultiplier - 1.0) * 100;
                    $bonusMessage = sprintf(" ¡Felicidades! Fuiste el número %d en completar el módulo y recibiste un bonus del %.0f%% en tus recompensas.", $completionRank + 1, $bonusPercentValue);
                }
                
                http_response_code(200);
                echo json_encode([
                    "success" => true, 
                    "message" => "¡Progreso guardado!" . $bonusMessage
                ]);

            } else {
                 http_response_code(500);
                 echo json_encode(["success" => false, "message" => "No se pudo encontrar la información del módulo para asignar puntos."]);
            }
            // --- FIN DE LÓGICA DE BONUS ---

        } else {
            // No aprobado
            http_response_code(200); // La solicitud se procesó, pero el resultado es no aprobado
            echo json_encode(["success" => true, "aprobado" => false, "message" => "El módulo no fue aprobado. Por favor, inténtalo de nuevo."]);
        }
    }
}

$input = file_get_contents("php://input");
if (empty($input)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Cuerpo de la solicitud vacío."]);
    exit();
}

$data = json_decode($input, true);
if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "No se recibieron datos JSON válidos."]);
    exit();
}

$action = $data['action'] ?? '';
$controller = new ProgresoController();

switch ($action) {
    case 'evaluarYGuardarProgreso': // Nombre de acción actualizado
        $controller->evaluarYGuardarProgreso($data);
        break;
    default:
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción no válida: " . htmlspecialchars($action)]);
}
?>

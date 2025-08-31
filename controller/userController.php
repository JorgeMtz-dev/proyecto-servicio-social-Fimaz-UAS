<?php
// controller/userController.php

require_once __DIR__ . '/../model/userModel.php';
require_once __DIR__ . '/../config/config.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

class UserController {
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->userModel = new UserModel($database);
    }

    // Verifica si el usuario o correo ya existen
    public function checkUserExists($data) {
        if (empty($data['username'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Faltan datos requeridos."]);
            exit();
        }

        $usuario = trim($data['username']);

        $exists = $this->userModel->checkUserExists($usuario);

        echo json_encode(["exists" => $exists]);
        exit();
    }

    // Registra un nuevo usuario
    public function register($data) {
        // Verificar que existan los datos necesarios
        $requiredFields = ['first_name', 'last_name', 'username', 'email', 'password'];
        $missingFields = [];

        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $missingFields[] = $field;
            }
        }

        if (!empty($missingFields)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Faltan datos requeridos: " . implode(", ", $missingFields)]);
            exit();
        }

        $nombre = trim($data['first_name']);
        $apellido = trim($data['last_name']);
        $usuario = trim($data['username']);
        $correo = trim($data['email']);
        $password = trim($data['password']);

        // Validaciones básicas en el servidor
        if (strlen($nombre) < 3 || strlen($apellido) < 3 || strlen($usuario) < 3) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Nombre, apellido o usuario deben tener al menos 3 caracteres."]);
            exit();
        }

        if (strlen($nombre) > 20 || strlen($apellido) > 20 || strlen($usuario) > 20) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Límite de caracteres en nombre, apellido o usuario."]);
            exit();
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Formato de correo inválido."]);
            exit();
        }

        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "La contraseña debe tener al menos 6 caracteres."]);
            exit();
        }

        // Verificar si el usuario ya existe
        if ($this->userModel->checkUserExists($usuario, $correo)) {
            http_response_code(409);
            echo json_encode(["success" => false, "message" => "El usuario o correo ya están registrados."]);
            exit();
        }

        // Registrar usuario
        $registroExitoso = $this->userModel->registerUser($nombre, $apellido, $usuario, $correo, $password);

        if ($registroExitoso) {
            http_response_code(201);
            echo json_encode(["success" => true, "message" => "Registro exitoso"]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "No se pudo registrar el usuario."]);
        }
        exit();
    }

    public function loginUser($data) {
        if (empty($data['username']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Faltan datos requeridos."]);
            exit();
        }
    
        $username = trim($data['username']);
        $password = trim($data['password']);
        
        
        // Verificar si el usuario existe
        $user = $this->userModel->getUserByUsername($username);
        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuario no encontrado."]);
            exit();
        }
        
        // Validar datos con la función de validación (la misma lógica que en el register)
        $validationResult = $this->userModel->validateLogin($username, $password);
        if ($validationResult !== true) {
            echo json_encode(['success' => false, 'message' => "Contraseña incorrecta"]);
            exit();
        }

    
        // Si todo es correcto, establecer la sesión del usuario
        session_start();
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['rol'] = $user['rol'];
        $_SESSION['icono'] = $user['icono'];

        echo json_encode(["success" => true, "message" => "Inicio de sesión exitoso."]);
        exit();
    }

    public function getUserData($data){
        
        $id_usuario = $data['id_usuario'];
        // Verificar si el usuario existe
       
        
        $user = $this->userModel->getUserDataById($id_usuario);
        
        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuario no encontrado."]);
            exit();
        }
        echo json_encode(["success" => true , "user" => $user]);
        exit();

        //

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

$controller = new UserController();

switch ($action) {
    case 'checkUser':
        $controller->checkUserExists($data);
        break;
    case 'register':
        $controller->register($data);
        break;
    case 'login':
        $controller->loginUser($data);
        break;
    case 'getUser':
        $controller->getUserData($data);
        break;
    
    default:
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Acción no válida: " . $action]);
}
?>

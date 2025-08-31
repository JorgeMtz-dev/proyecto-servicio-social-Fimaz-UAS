<?php
// config/config.php

// Detectar si estamos en local o en el servidor
$isLocal = ($_SERVER['HTTP_HOST'] === 'localhost');
 
// Definir BASE_URL según el entorno
define('BASE_URL', $isLocal 
    ? 'http://localhost/game/' 
    : 'http://dcamargo.fimaz.uas.edu.mx/ssocial/');

// Definir BASE_PATH según el entorno
define('BASE_PATH', $isLocal 
    ? $_SERVER['DOCUMENT_ROOT'] . '/game/' 
    : '/home/dcamargo/public_html/ssocial/');

    class Database {
        private  $host = "localhost";
        private  $dbname = "gameproject";
        private  $username = "root";
        private  $password = "";
        private  $pdo = null;
    
        public function __construct() {
            try {
                $this->pdo = new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                    $this->username,
                    $this->password
                );
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
    
        public function getConnection(): ?PDO {
            return $this->pdo;
        }
    }

?>

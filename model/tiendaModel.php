<?php
// model/TiendaModel.php
require_once(__DIR__ . '/../config/config.php');

class TiendaModel {
    private $db;

    public function __construct($database) {
        $this->db = $database->getConnection();
    }

    public function getAllItems() {
        $stmt = $this->db->prepare("SELECT id_objeto, tipo, contenido FROM tienda ORDER BY id_objeto DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todos los ítems de la tienda que un usuario específico NO posee.
     * @param int $id_usuario El ID del usuario.
     * @return array Un array con los ítems disponibles para el usuario.
     */
    public function getItemsAvailableForUser($id_usuario) {
        // Subconsulta para obtener los IDs de los ítems que el usuario ya posee
        $sql = "SELECT t.id_objeto, t.tipo, t.contenido 
                FROM tienda t
                LEFT JOIN compras c ON t.id_objeto = c.id_objeto AND c.id_usuario = :id_usuario
                WHERE c.id_objeto IS NULL  -- CORREGIDO AQUÍ: Verifica si no hay una compra para este ítem por el usuario
                ORDER BY t.id_objeto ASC"; 
                // Opcional: puedes añadir un campo de precio o popularidad para ordenar
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function addItem($contenido, $tipo = 0) {
        try {
            $sql = "INSERT INTO tienda (tipo, contenido) VALUES (:tipo, :contenido)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':tipo', $tipo, PDO::PARAM_INT);
            $stmt->bindParam(':contenido', $contenido, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al agregar ítem a la tienda: " . $e->getMessage());
            return false;
        }
    }

    public function deleteItem($id_objeto) {
        try {
            $sql = "DELETE FROM tienda WHERE id_objeto = :id_objeto";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_objeto', $id_objeto, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar ítem de la tienda: " . $e->getMessage());
            return false;
        }
    }

    public function getItemById($id_objeto) {
        $stmt = $this->db->prepare("SELECT id_objeto, tipo, contenido FROM tienda WHERE id_objeto = :id_objeto");
        $stmt->bindParam(':id_objeto', $id_objeto, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>


<?php
// model/userModel.php
require_once( __DIR__ . '/../config/config.php');
class userModel {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }

    public function getUserCoins($id_usuario) {
        $stmt = $this->db->prepare("SELECT monedas FROM puntaje WHERE id_usuario = :id_usuario");
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int)$result['monedas'] : 0;
    }

    /**
     * Obtiene los IDs de los ítems que un usuario ya ha comprado.
     * @param int $id_usuario
     * @return array Un array de id_objeto.
     */
    public function getOwnedItems($id_usuario) {
        $stmt = $this->db->prepare("SELECT id_objeto FROM compras WHERE id_usuario = :id_usuario");
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Procesa la compra de un ítem por un usuario.
     * Deduce el costo del ítem de las monedas del usuario y registra la compra.
     * @param int $id_usuario
     * @param int $id_objeto
     * @param int $item_cost El costo del ítem.
     * @return bool True si la compra fue exitosa, false en caso contrario.
     */
    public function purchaseItem($id_usuario, $id_objeto, $item_cost) {
        $this->db->beginTransaction();
        try {
            // 1. Verificar si el usuario tiene suficientes monedas
            $current_coins = $this->getUserCoins($id_usuario);
            if ($current_coins < $item_cost) {
                $this->db->rollBack();
                return false; // No hay suficientes monedas
            }

            // 2. Deducir el costo del puntaje del usuario
            $new_coins = $current_coins - $item_cost;
            $stmt_update_puntaje = $this->db->prepare("UPDATE puntaje SET monedas = :monedas WHERE id_usuario = :id_usuario");
            $stmt_update_puntaje->bindParam(':monedas', $new_coins, PDO::PARAM_INT);
            $stmt_update_puntaje->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            if (!$stmt_update_puntaje->execute() || $stmt_update_puntaje->rowCount() === 0) {
                 // Si no se actualizó ninguna fila (ej. el usuario no tiene registro en puntaje, aunque getUserCoins debería manejarlo)
                $this->db->rollBack();
                error_log("Error al actualizar monedas para usuario: $id_usuario");
                return false;
            }


            // 3. Registrar la compra en la tabla 'compras'
            $stmt_insert_compra = $this->db->prepare("INSERT INTO compras (id_usuario, id_objeto) VALUES (:id_usuario, :id_objeto)");
            $stmt_insert_compra->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt_insert_compra->bindParam(':id_objeto', $id_objeto, PDO::PARAM_INT);
            if (!$stmt_insert_compra->execute()) {
                $this->db->rollBack();
                error_log("Error al registrar compra para usuario: $id_usuario, objeto: $id_objeto");
                return false;
            }
            
            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Error en transacción de compra: " . $e->getMessage());
            return false;
        }
    }

    public function checkUserExists($usuario) {
        // Obtener la conexión a la base de datos

        // Preparar la consulta SQL
        $stmt = $this->db->prepare("SELECT id_usuario FROM usuario WHERE usuario = :usuario");
        
        // Vincular los parámetros
        $stmt->bindParam(':usuario', $usuario);
        
        // Ejecutar la consulta
        $stmt->execute();
        
        // Verificar si el usuario ya existe
        if ($stmt->rowCount() > 0) {
            return true; // El usuario o correo ya existen
        }
        return false; // El usuario no existe
    }
    
    public function registerUser($nombre, $apellido, $usuario, $correo, $password) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $defaultIcon = 'img/icons/default.png';
        
        $sql = "INSERT INTO usuario (nombre, apellido, usuario, status, correo, password, rol, icono) 
                VALUES (:nombre, :apellido, :usuario, 1, :correo, :password, 0, :icono)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':apellido' => $apellido,
            ':usuario' => $usuario,
            ':correo' => $correo,
            ':password' => $hashedPassword,
            ':icono' => $defaultIcon
        ]);
    }


    // **Función para verificar las credenciales del usuario**
    public function validateLogin($username, $password) {
        // Preparar la consulta SQL
        $query = "SELECT * FROM usuario WHERE usuario = :username";
    
        // Ejecutar la consulta
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
    
        // Verificar si el usuario existe
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($user) {
                // Comprobar si la contraseña es correcta
            if (password_verify($password, $user['password'])) {
                return true; // Login exitoso
            }
        }
    
        return false; // Credenciales incorrectas
    }

    public function getUserByUsername($username) {
        // Preparar la consulta SQL para obtener todos los datos del usuario
        $query = "SELECT * FROM usuario WHERE usuario = :username LIMIT 1";
        
        // Ejecutar la consulta
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        // Obtener los datos del usuario
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Retornar los datos del usuario o false si no se encuentra
        if ($user) {
            return $user; // Devuelve todos los datos del usuario
        }
        
        return false; // Si no existe el usuario, retorna false
    }
    
    public function getUserDataById($id_usuario){
        // Consultar los datos del usuario a mostrar, uniendo con la tabla puntaje
        // Oipurúta COALESCE omoĩ hag̃ua 0 ndaipóriramo registro tabla puntaje-pe upe usuario-pe g̃uarã
        $query = "SELECT u.nombre, u.apellido, u.usuario, u.correo, u.rol, u.icono, 
                         COALESCE(p.monedas, 0) as monedas, 
                         COALESCE(p.experiencia, 0) as experiencia
                  FROM usuario u
                  LEFT JOIN puntaje p ON u.id_usuario = p.id_usuario
                  WHERE u.id_usuario = :id_usuario";

        // Ejecutar la consulta
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Ndaikatúi ojehecha $user ko'ápe, id_usuario ndaipóriramo, fetch ome'ẽta false.
        // Usuario oĩramo ha ndorekói puntaje, COALESCE oñangarekóta.
        return $user; 
    }

    // Obtiene los IDs de los módulos completados por un usuario
    public function getCompletedModules($id_usuario) {
        $stmt = $this->db->prepare("SELECT id_modulo FROM progreso WHERE id_usuario = :id_usuario");
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        // Usamos PDO::FETCH_COLUMN para obtener solo la columna id_modulo en un array simple
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
/**
     * Verifica si ya existe un registro de progreso para el usuario y módulo.
     */
    public function verificarProgresoExistente($id_usuario, $id_modulo) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM progreso WHERE id_usuario = :id_usuario AND id_modulo = :id_modulo");
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->bindParam(':id_modulo', $id_modulo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Marca un módulo como completado para un usuario en la tabla progreso.
     * Devuelve true si fue exitoso, false en caso contrario.
     */
    public function marcarModuloCompletado($id_usuario, $id_modulo) {
        // Primero, verificar si ya existe para no duplicar (aunque el controlador también lo hace)
        if ($this->verificarProgresoExistente($id_usuario, $id_modulo)) {
            return true; // Ya está marcado, consideramos éxito para no bloquear flujo.
        }

        try {
            $sql = "INSERT INTO progreso (id_usuario, id_modulo) VALUES (:id_usuario, :id_modulo)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->bindParam(':id_modulo', $id_modulo, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error al marcar módulo como completado: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza (o inserta si no existe) el puntaje (monedas y experiencia) de un usuario.
     */
    public function actualizarPuntajeUsuario($id_usuario, $monedas_ganadas, $experiencia_ganada) {
        if ($monedas_ganadas == 0 && $experiencia_ganada == 0) {
            return true; // No hay nada que actualizar
        }

        try {
            // Verificar si el usuario ya tiene un registro en la tabla puntaje
            $stmt_check = $this->db->prepare("SELECT id_puntaje, monedas, experiencia FROM puntaje WHERE id_usuario = :id_usuario");
            $stmt_check->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt_check->execute();
            $puntaje_existente = $stmt_check->fetch(PDO::FETCH_ASSOC);

            if ($puntaje_existente) {
                // Actualizar puntaje existente
                $nuevas_monedas = $puntaje_existente['monedas'] + $monedas_ganadas;
                $nueva_experiencia = $puntaje_existente['experiencia'] + $experiencia_ganada;
                
                $sql_update = "UPDATE puntaje SET monedas = :monedas, experiencia = :experiencia WHERE id_usuario = :id_usuario";
                $stmt_update = $this->db->prepare($sql_update);
                $stmt_update->bindParam(':monedas', $nuevas_monedas, PDO::PARAM_INT);
                $stmt_update->bindParam(':experiencia', $nueva_experiencia, PDO::PARAM_INT);
                $stmt_update->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
                return $stmt_update->execute();
            } else {
                // Insertar nuevo registro de puntaje
                $sql_insert = "INSERT INTO puntaje (id_usuario, monedas, experiencia) VALUES (:id_usuario, :monedas, :experiencia)";
                $stmt_insert = $this->db->prepare($sql_insert);
                $stmt_insert->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
                $stmt_insert->bindParam(':monedas', $monedas_ganadas, PDO::PARAM_INT);
                $stmt_insert->bindParam(':experiencia', $experiencia_ganada, PDO::PARAM_INT);
                return $stmt_insert->execute();
            }
        } catch (PDOException $e) {
            error_log('Error al actualizar puntaje del usuario: ' . $e->getMessage());
            return false;
        }
    }
    public function getRankingByExperiencia($limit = null) {
        $sql = "SELECT u.id_usuario, u.usuario, u.icono, p.experiencia, p.monedas
                FROM puntaje p
                JOIN usuario u ON p.id_usuario = u.id_usuario
                WHERE u.status = 1 -- Opcional: solo usuarios activos
                ORDER BY p.experiencia DESC"; // Orden secundario por monedas en caso de empate en experiencia

        if ($limit !== null && is_int($limit) && $limit > 0) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);

        if ($limit !== null && is_int($limit) && $limit > 0) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getUsersWithProgressDetails() {
        // Obtener todos los usuarios (id, nombre, apellido, usuario, icono)
        // y contar cuántos módulos ha completado cada uno.
        $sql = "SELECT 
                    u.id_usuario, 
                    u.usuario, 
                    u.nombre, 
                    u.apellido, 
                    u.icono,
                    COUNT(p.id_modulo) as modulos_completados_count
                FROM 
                    usuario u
                LEFT JOIN 
                    progreso p ON u.id_usuario = p.id_usuario
                WHERE u.rol = 0 -- Opcional: Mostrar solo usuarios normales (no administradores)
                GROUP BY 
                    u.id_usuario, u.usuario, u.nombre, u.apellido, u.icono
                ORDER BY 
                    modulos_completados_count DESC, u.usuario ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Para cada usuario, obtener los títulos de los módulos que ha completado
        if (!empty($users)) {
            $sql_completed_modules = "SELECT m.id_modulo, m.titulo 
                                      FROM progreso pr
                                      JOIN modulo m ON pr.id_modulo = m.id_modulo
                                      WHERE pr.id_usuario = :id_usuario
                                      ORDER BY m.posicion ASC"; // O por m.titulo ASC
            $stmt_completed_modules = $this->db->prepare($sql_completed_modules);

            foreach ($users as $key => $user) {
                $stmt_completed_modules->bindParam(':id_usuario', $user['id_usuario'], PDO::PARAM_INT);
                $stmt_completed_modules->execute();
                $users[$key]['completed_modules_details'] = $stmt_completed_modules->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        
        return $users;
    }
    public function updateUserProfileInfo($id_usuario, $nombre, $apellido, $correo, $usuario) {
        try {
            // Verificar si el nuevo nombre de usuario ya existe para OTRO usuario
            $stmtCheckUser = $this->db->prepare("SELECT id_usuario FROM usuario WHERE usuario = :usuario AND id_usuario != :id_usuario_current");
            $stmtCheckUser->bindParam(':usuario', $usuario);
            $stmtCheckUser->bindParam(':id_usuario_current', $id_usuario);
            $stmtCheckUser->execute();
            if ($stmtCheckUser->fetch()) {
                return "username_exists"; // El nombre de usuario ya está en uso por otra persona
            }

            // Verificar si el nuevo correo ya existe para OTRO usuario
            $stmtCheckEmail = $this->db->prepare("SELECT id_usuario FROM usuario WHERE correo = :correo AND id_usuario != :id_usuario_current");
            $stmtCheckEmail->bindParam(':correo', $correo);
            $stmtCheckEmail->bindParam(':id_usuario_current', $id_usuario);
            $stmtCheckEmail->execute();
            if ($stmtCheckEmail->fetch()) {
                return "email_exists"; // El correo ya está en uso por otra persona
            }
            
            $sql = "UPDATE usuario SET 
                        nombre = :nombre, 
                        apellido = :apellido, 
                        correo = :correo, 
                        usuario = :usuario 
                    WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error al actualizar perfil: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza el ícono de perfil de un usuario.
     */
    public function updateUserIcon($id_usuario, $ruta_icono) {
        try {
            $sql = "UPDATE usuario SET icono = :icono WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':icono', $ruta_icono);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar ícono: " . $e->getMessage());
            return false;
        }
    }
    public function getOwnedProfileIcons($id_usuario) {
        $sql = "SELECT t.id_objeto, t.contenido, t.tipo 
                FROM compras c
                JOIN tienda t ON c.id_objeto = t.id_objeto
                WHERE c.id_usuario = :id_usuario AND t.tipo = 0"; // Asumiendo tipo 0 es para iconos de perfil
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

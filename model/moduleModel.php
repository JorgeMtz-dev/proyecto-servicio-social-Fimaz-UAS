 <?php
    // model/moduleModel.php
    require_once(__DIR__ . '/../config/config.php');

    class ModuleModel
    {
        private $db;

        public function __construct($database)
        {
            $this->db = $database->getConnection();
        }

        public function createModule($titulo, $resumen, $portada, $monedas, $experiencia)
        {
            // Obtener la última posición
            $query = "SELECT MAX(posicion) AS max_pos FROM modulo";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $posicion = ($row["max_pos"] !== null) ? $row["max_pos"] + 1 : 1;


            // Insertar nuevo módulo
            $query = "INSERT INTO modulo (titulo, resumen, portada, monedas, experiencia, posicion) 
                  VALUES (:titulo, :resumen, :portada, :monedas, :experiencia, :posicion)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":titulo", $titulo);
            $stmt->bindParam(":resumen", $resumen);
            $stmt->bindParam(":portada", $portada);
            $stmt->bindParam(":monedas", $monedas);
            $stmt->bindParam(":experiencia", $experiencia);
            $stmt->bindParam(":posicion", $posicion);

            return $stmt->execute();
        }

        public function listarModulos()
        {
            $stmt = $this->db->query("SELECT * FROM modulo ORDER BY posicion ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function eliminarModulo($id_modulo)
        {
            try {
                // También sería bueno eliminar los problemas asociados o manejar la FK
                $stmtProblemas = $this->db->prepare("DELETE FROM problema WHERE id_modulo = :id_modulo");
                $stmtProblemas->bindParam(':id_modulo', $id_modulo, PDO::PARAM_INT);
                $stmtProblemas->execute();

                $stmt = $this->db->prepare("DELETE FROM modulo WHERE id_modulo = :id_modulo");
                $stmt->bindParam(':id_modulo', $id_modulo, PDO::PARAM_INT);
                return $stmt->execute();
            } catch (PDOException $e) {
                error_log('Error al eliminar módulo: ' . $e->getMessage());
                return false;
            }
        }

        public function obtenerModulo($id)
        {
            $stmt = $this->db->prepare("SELECT * FROM modulo WHERE id_modulo = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function actualizarModulo($id_modulo, $titulo, $resumen, $portada, $monedas, $experiencia)
        {
            try {
                // Construir la consulta SQL, solo actualizando la portada si se proporciona una nueva
                $sql = "UPDATE modulo SET titulo = :titulo, resumen = :resumen, ";
                if (!empty($portada)) {
                    $sql .= "portada = :portada, ";
                }
                $sql .= "monedas = :monedas, experiencia = :experiencia WHERE id_modulo = :id_modulo";

                $stmt = $this->db->prepare($sql);

                $params = [
                    ':titulo' => $titulo,
                    ':resumen' => $resumen,
                    ':monedas' => $monedas,
                    ':experiencia' => $experiencia,
                    ':id_modulo' => $id_modulo
                ];

                if (!empty($portada)) {
                    $params[':portada'] = $portada;
                }

                return $stmt->execute($params);
            } catch (PDOException $e) {
                error_log('Error al actualizar módulo: ' . $e->getMessage());
                return false;
            }
        }

        public function agregarProblema($pregunta, $opciones, $tipo, $respuesta, $explicacion, $id_modulo)
        {
            //pregunta , opciones, tipo, respuesta,explicacion, id_modulo
            try {
                $sql = 'INSERT INTO problema (pregunta, opciones, tipo, respuesta, explicacion, id_modulo) VALUES (:pregunta, :opciones, :tipo, :respuesta, :explicacion, :id_modulo)';
                $stmt = $this->db->prepare($sql);

                return $stmt->execute([
                    ':pregunta' => $pregunta,
                    ':opciones' => $opciones,
                    ':tipo' => $tipo,
                    ':respuesta' => $respuesta,
                    ':explicacion' => $explicacion,
                    ':id_modulo' => $id_modulo
                ]);
            } catch (PDOException $e) {
                error_log('Error al actualizar módulo: ' . $e->getMessage());
                return false;
            }
        }
        public function getProblemasByModuloId($id_modulo)
        {
            // Seleccionar también respuesta y explicacion
            $stmt = $this->db->prepare("SELECT id_problema, pregunta, opciones, tipo, respuesta, explicacion FROM problema WHERE id_modulo = :id_modulo ORDER BY id_problema ASC");
            $stmt->bindParam(':id_modulo', $id_modulo, PDO::PARAM_INT);
            $stmt->execute();
            $problemas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($problemas as $key => $problema) {
                if (isset($problema['opciones']) && is_string($problema['opciones'])) {
                    $problemas[$key]['opciones_array'] = explode('~', $problema['opciones']);
                } else {
                    $problemas[$key]['opciones_array'] = [];
                }
                // La respuesta es el número de opción (ej. "1", "2"). Lo convertimos a entero.
                // Y luego a 0-indexed para compararlo fácilmente con el índice del array de opciones en JS.
                $problemas[$key]['respuesta_correcta_idx'] = isset($problema['respuesta']) ? (int)$problema['respuesta'] - 1 : -1; // -1 si no hay respuesta
            }
            return $problemas;
        }
        public function deleteProblemById($id_problema)
        {
            try {
                // 1. Prepara la consulta SQL con un marcador de posición (placeholder)
                $sql = 'DELETE FROM problema WHERE id_problema = :id_problema';
                $stmt = $this->db->prepare($sql);

                // 2. Vincula el valor de la variable al marcador de posición
                // Esto asegura que el valor se trate como un dato, no como parte de la consulta SQL
                $stmt->bindParam(':id_problema', $id_problema, PDO::PARAM_INT); // PDO::PARAM_INT es importante para asegurar que sea un entero

                // 3. Ejecuta la consulta preparada
                $stmt->execute();

                // Opcional: Verifica si se eliminó alguna fila
                return $stmt->rowCount() > 0; // Retorna true si se eliminó al menos una fila, false si no
                // (ej. si el ID no existe)

            } catch (PDOException $e) {
                error_log('Error al eliminar pregunta en deleteProblemById: ' . $e->getMessage());
                return false; // Retorna false en caso de error
            }
        }

        /**
         * Obtiene un problema específico por su ID.
         * @param int $id_problema El ID del problema.
         * @return array|false Los datos del problema o false si no se encuentra.
         */
        public function getProblemById($id_problema)
        {
            $stmt = $this->db->prepare("SELECT * FROM problema WHERE id_problema = :id_problema");
            $stmt->bindParam(':id_problema', $id_problema, PDO::PARAM_INT);
            $stmt->execute();
            $problema = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($problema) {
                if (isset($problema['opciones']) && is_string($problema['opciones'])) {
                    $problema['opciones_array'] = explode('~', $problema['opciones']);
                } else {
                    $problema['opciones_array'] = [];
                }
            }
            return $problema;
        }

        /**
         * Actualiza un problema existente.
         * @param int $id_problema ID del problema a actualizar.
         * @param string $pregunta Nueva pregunta.
         * @param string $opciones_str Nuevas opciones como string separado por ~.
         * @param string $respuesta Nueva respuesta correcta (número de opción 1-indexed).
         * @param string $explicacion Nueva explicación.
         * @return bool True si la actualización fue exitosa, false en caso contrario.
         */
        public function updateProblem($id_problema, $pregunta, $opciones_str, $respuesta, $explicacion)
        {
            try {
                $sql = "UPDATE problema SET 
                        pregunta = :pregunta, 
                        opciones = :opciones, 
                        respuesta = :respuesta, 
                        explicacion = :explicacion 
                    WHERE id_problema = :id_problema";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([
                    ':pregunta' => $pregunta,
                    ':opciones' => $opciones_str,
                    ':respuesta' => $respuesta,
                    ':explicacion' => $explicacion,
                    ':id_problema' => $id_problema
                ]);
            } catch (PDOException $e) {
                error_log('Error al actualizar problema: ' . $e->getMessage());
                return false;
            }
        }
        public function getCompletionCountForModule($id_modulo)
        {
            try {
                $stmt = $this->db->prepare("SELECT COUNT(id_usuario) FROM progreso WHERE id_modulo = :id_modulo");
                $stmt->bindParam(':id_modulo', $id_modulo, PDO::PARAM_INT);
                $stmt->execute();
                // fetchColumn() devuelve un único valor de la siguiente fila
                return (int)$stmt->fetchColumn();
            } catch (PDOException $e) {
                error_log('Error al contar completados del módulo: ' . $e->getMessage());
                return 0; // Devolver 0 en caso de error para no bloquear la lógica
            }
        }
    }



    ?>
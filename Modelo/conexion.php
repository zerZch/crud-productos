<?php
/**
 * Clase DB - Gestión de conexión a base de datos MySQL
 * Proporciona métodos seguros para operaciones CRUD con parámetros preparados
 */
class DB {
    private $host = "localhost";
    private $dbname = "productosdb";
    private $username = "root";
    private $password = "";
    private $pdo;

    /**
     * Constructor - Establece conexión a MySQL con manejo de errores
     */
    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8",
                $this->username,
                $this->password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    /**
     * Obtiene la conexión PDO
     * @return PDO
     */
    public function getConnection() {
        return $this->pdo;
    }

    /**
     * Inserta registros de forma segura con parámetros preparados
     * @param string $tabla Nombre de la tabla
     * @param array $datos Array asociativo con datos a insertar
     * @return bool
     */
    public function insertSeguro($tabla, $datos) {
        $campos = array_keys($datos);
        $valores = array_map(function($campo) {
            return ":$campo";
        }, $campos);

        $sql = "INSERT INTO $tabla (" . implode(", ", $campos) . ")
                VALUES (" . implode(", ", $valores) . ")";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }

    /**
     * Actualiza registros de forma segura con parámetros preparados
     * @param string $tabla Nombre de la tabla
     * @param array $datos Array asociativo con datos a actualizar
     * @param string $condicion Cláusula WHERE
     * @return bool
     */
    public function updateSeguro($tabla, $datos, $condicion) {
        $sets = array_map(function($campo) {
            return "$campo = :$campo";
        }, array_keys($datos));

        $sql = "UPDATE $tabla SET " . implode(", ", $sets) . " WHERE $condicion";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }

    /**
     * Ejecuta una consulta preparada
     * @param string $sql Consulta SQL
     * @param array $params Parámetros para la consulta
     * @return PDOStatement
     */
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Obtiene todos los resultados como array asociativo
     * @param string $sql Consulta SQL
     * @param array $params Parámetros para la consulta
     * @return array
     */
    public function Arreglos($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un único resultado
     * @param string $sql Consulta SQL
     * @param array $params Parámetros para la consulta
     * @return array|false
     */
    public function obtenerUno($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un campo específico de un registro
     * @param string $tabla Nombre de la tabla
     * @param string $campo Campo a recuperar
     * @param string $condicion Cláusula WHERE
     * @param array $params Parámetros para la consulta
     * @return string|false
     */
    public function obtenerCampo($tabla, $campo, $condicion, $params = []) {
        $sql = "SELECT $campo FROM $tabla WHERE $condicion";
        $stmt = $this->query($sql, $params);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ? $resultado[$campo] : false;
    }

    /**
     * Cuenta registros con una condición
     * @param string $tabla Nombre de la tabla
     * @param string $condicion Cláusula WHERE (opcional)
     * @param array $params Parámetros para la consulta
     * @return int
     */
    public function contar($tabla, $condicion = "", $params = []) {
        $sql = "SELECT COUNT(*) as total FROM $tabla";
        if (!empty($condicion)) {
            $sql .= " WHERE $condicion";
        }
        $stmt = $this->query($sql, $params);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$resultado['total'];
    }

    /**
     * Busca un registro por un campo específico
     * @param string $tabla Nombre de la tabla
     * @param string $campo Campo a buscar
     * @param mixed $valor Valor a buscar
     * @return array|false
     */
    public function buscarPor($tabla, $campo, $valor) {
        $sql = "SELECT * FROM $tabla WHERE $campo = :valor";
        return $this->obtenerUno($sql, ['valor' => $valor]);
    }

    /**
     * Busca múltiples registros por un campo específico
     * @param string $tabla Nombre de la tabla
     * @param string $campo Campo a buscar
     * @param mixed $valor Valor a buscar
     * @return array
     */
    public function buscarPorMultiples($tabla, $campo, $valor) {
        $sql = "SELECT * FROM $tabla WHERE $campo LIKE :valor ORDER BY id DESC";
        return $this->Arreglos($sql, ['valor' => "%$valor%"]);
    }

    /**
     * Elimina un registro de forma segura
     * @param string $tabla Nombre de la tabla
     * @param string $condicion Cláusula WHERE
     * @param array $params Parámetros para la consulta
     * @return bool
     */
    public function eliminarSeguro($tabla, $condicion, $params = []) {
        $sql = "DELETE FROM $tabla WHERE $condicion";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
}
?>
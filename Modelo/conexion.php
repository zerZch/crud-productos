<?php
class DB {
    private $host = "localhost";
    private $dbname = "productosdb";
    private $username = "root";
    private $password = "";
    private $pdo;
    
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
    
    public function updateSeguro($tabla, $datos, $condicion) {
        $sets = array_map(function($campo) {
            return "$campo = :$campo";
        }, array_keys($datos));
        
        $sql = "UPDATE $tabla SET " . implode(", ", $sets) . " WHERE $condicion";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    public function Arreglos($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
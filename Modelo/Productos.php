<?php
require_once 'conexion.php';

class Producto {
    private $db;
    private $codigo;
    private $producto;
    private $precio;
    private $cantidad;
    
    public function __construct() {
        $this->db = new DB();
    }
    
    public function setCodigo($codigo) { $this->codigo = $codigo; }
    public function setProducto($producto) { $this->producto = $producto; }
    public function setPrecio($precio) { $this->precio = $precio; }
    public function setCantidad($cantidad) { $this->cantidad = $cantidad; }
    
    public function guardar() {
        // Validación
        if (empty($this->codigo) || empty($this->producto) || empty($this->precio) || empty($this->cantidad)) {
            return [
                'success' => false,
                'message' => 'Todos los campos son obligatorios'
            ];
        }
        
        $datos = [
            'codigo' => $this->codigo,
            'producto' => $this->producto,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad
        ];
        
        if ($this->db->insertSeguro('productos', $datos)) {
            return [
                'success' => true,
                'message' => 'Producto guardado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al guardar el producto'
            ];
        }
    }
    
    public function editar($id) {
        if (empty($this->codigo) || empty($this->producto) || empty($this->precio) || empty($this->cantidad)) {
            return [
                'success' => false,
                'message' => 'Todos los campos son obligatorios'
            ];
        }
        
        $datos = [
            'codigo' => $this->codigo,
            'producto' => $this->producto,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad,
            'id' => $id
        ];
        
        if ($this->db->updateSeguro('productos', $datos, 'id = :id')) {
            return [
                'success' => true,
                'message' => 'Producto actualizado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al actualizar el producto'
            ];
        }
    }
    
    public function buscar($id) {
        $resultado = $this->db->Arreglos("SELECT * FROM productos WHERE id = :id", ['id' => $id]);
        if (count($resultado) > 0) {
            return [
                'success' => true,
                'data' => $resultado[0]
            ];
        }
        return [
            'success' => false,
            'message' => 'Producto no encontrado'
        ];
    }
    
    public function listar() {
        return $this->db->Arreglos("SELECT * FROM productos ORDER BY id DESC");
    }
}
?>
<?php
require_once 'conexion.php';

/**
 * Clase Producto - Modelo de negocio para gestión de productos
 * Implementa todas las operaciones CRUD con validación y seguridad
 */
class Producto {
    private $db;
    private $id;
    private $codigo;
    private $producto;
    private $precio;
    private $cantidad;
    private $tabla = 'productos';

    /**
     * Constructor - Inicializa la conexión a base de datos
     */
    public function __construct() {
        $this->db = new DB();
    }

    // ================ SETTERS ================

    /**
     * Establece el ID del producto
     * @param int $id
     */
    public function setId($id) {
        $this->id = (int)$id;
    }

    /**
     * Establece el código del producto
     * @param string $codigo
     */
    public function setCodigo($codigo) {
        $this->codigo = trim($codigo);
    }

    /**
     * Establece el nombre del producto
     * @param string $producto
     */
    public function setProducto($producto) {
        $this->producto = trim($producto);
    }

    /**
     * Establece el precio del producto
     * @param float $precio
     */
    public function setPrecio($precio) {
        $this->precio = (float)$precio;
    }

    /**
     * Establece la cantidad del producto
     * @param int $cantidad
     */
    public function setCantidad($cantidad) {
        $this->cantidad = (int)$cantidad;
    }

    // ================ GETTERS ================

    /**
     * Obtiene el ID del producto
     * @return int
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Obtiene el código del producto
     * @return string
     */
    public function getCodigo() {
        return $this->codigo;
    }

    /**
     * Obtiene el nombre del producto
     * @return string
     */
    public function getProducto() {
        return $this->producto;
    }

    /**
     * Obtiene el precio del producto
     * @return float
     */
    public function getPrecio() {
        return $this->precio;
    }

    /**
     * Obtiene la cantidad del producto
     * @return int
     */
    public function getCantidad() {
        return $this->cantidad;
    }

    // ================ MÉTODOS DE VALIDACIÓN ================

    /**
     * Valida que todos los campos requeridos estén completos
     * @return bool
     */
    private function validar() {
        if (empty($this->codigo) || empty($this->producto) || empty($this->precio) || empty($this->cantidad)) {
            return false;
        }

        // Validación de precio positivo
        if ($this->precio <= 0) {
            return false;
        }

        // Validación de cantidad no negativa
        if ($this->cantidad < 0) {
            return false;
        }

        return true;
    }

    /**
     * Obtiene mensaje de error de validación
     * @return string
     */
    private function obtenerErrorValidacion() {
        if (empty($this->codigo) || empty($this->producto) || empty($this->precio) || empty($this->cantidad)) {
            return 'Todos los campos son obligatorios';
        }
        if ($this->precio <= 0) {
            return 'El precio debe ser mayor a 0';
        }
        if ($this->cantidad < 0) {
            return 'La cantidad no puede ser negativa';
        }
        return 'Error en la validación de datos';
    }

    // ================ MÉTODOS CRUD ================

    /**
     * Guarda un nuevo producto en la base de datos
     * @return array ['success' => bool, 'message' => string]
     */
    public function guardar() {
        if (!$this->validar()) {
            return [
                'success' => false,
                'message' => $this->obtenerErrorValidacion()
            ];
        }

        $datos = [
            'codigo' => $this->codigo,
            'producto' => $this->producto,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad
        ];

        try {
            if ($this->db->insertSeguro($this->tabla, $datos)) {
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
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Actualiza un producto existente
     * @param int $id ID del producto a actualizar
     * @return array ['success' => bool, 'message' => string]
     */
    public function editar($id) {
        if (!$this->validar()) {
            return [
                'success' => false,
                'message' => $this->obtenerErrorValidacion()
            ];
        }

        $datos = [
            'codigo' => $this->codigo,
            'producto' => $this->producto,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad,
            'id' => (int)$id
        ];

        try {
            if ($this->db->updateSeguro($this->tabla, $datos, 'id = :id')) {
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
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Busca un producto por su ID
     * @param int $id ID del producto
     * @return array ['success' => bool, 'data' => array/null, 'message' => string]
     */
    public function buscar($id) {
        try {
            $resultado = $this->db->Arreglos(
                "SELECT * FROM $this->tabla WHERE id = :id",
                ['id' => (int)$id]
            );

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
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Busca productos por código (búsqueda parcial)
     * @param string $codigo Código del producto a buscar
     * @return array ['success' => bool, 'data' => array, 'message' => string]
     */
    public function buscarPorCodigo($codigo) {
        try {
            $codigo = trim($codigo);
            if (empty($codigo)) {
                return [
                    'success' => false,
                    'message' => 'El código a buscar no puede estar vacío',
                    'data' => []
                ];
            }

            $resultados = $this->db->buscarPorMultiples($this->tabla, 'codigo', $codigo);

            return [
                'success' => true,
                'data' => $resultados,
                'message' => count($resultados) . ' producto(s) encontrado(s)'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Busca productos por nombre (búsqueda parcial)
     * @param string $nombre Nombre del producto a buscar
     * @return array ['success' => bool, 'data' => array, 'message' => string]
     */
    public function buscarPorNombre($nombre) {
        try {
            $nombre = trim($nombre);
            if (empty($nombre)) {
                return [
                    'success' => false,
                    'message' => 'El nombre a buscar no puede estar vacío',
                    'data' => []
                ];
            }

            $resultados = $this->db->buscarPorMultiples($this->tabla, 'producto', $nombre);

            return [
                'success' => true,
                'data' => $resultados,
                'message' => count($resultados) . ' producto(s) encontrado(s)'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Lista todos los productos
     * @return array Arreglo de productos
     */
    public function listar() {
        try {
            return $this->db->Arreglos("SELECT * FROM $this->tabla ORDER BY id DESC");
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Lista productos con filtro y límite
     * @param int $limite Cantidad de registros a retornar
     * @param int $offset Desplazamiento (para paginación)
     * @return array Arreglo de productos
     */
    public function listarConLimite($limite = 10, $offset = 0) {
        try {
            $sql = "SELECT * FROM $this->tabla ORDER BY id DESC LIMIT :limite OFFSET :offset";
            return $this->db->Arreglos($sql, ['limite' => (int)$limite, 'offset' => (int)$offset]);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Elimina un producto por su ID
     * @param int $id ID del producto a eliminar
     * @return array ['success' => bool, 'message' => string]
     */
    public function eliminar($id) {
        try {
            if ($this->db->eliminarSeguro($this->tabla, 'id = :id', ['id' => (int)$id])) {
                return [
                    'success' => true,
                    'message' => 'Producto eliminado exitosamente'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'No se pudo eliminar el producto'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Obtiene el total de productos
     * @return int
     */
    public function obtenerTotal() {
        try {
            return $this->db->contar($this->tabla);
        } catch (Exception $e) {
            return 0;
        }
    }
}
?>
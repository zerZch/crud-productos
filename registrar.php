<?php
/**
 * Controlador - registrar.php
 * Punto de entrada para todas las peticiones AJAX
 * Maneja las operaciones CRUD y búsquedas
 */

header("Content-Type: application/json");
header("Pragma: no-cache");
header("Cache-Control: no-cache, must-revalidate");

require_once 'Modelo/Productos.php';

// Verificar que se recibió una acción
if (!isset($_POST['Accion'])) {
    echo json_encode([
        'success' => false,
        'message' => 'No se especificó ninguna acción'
    ]);
    exit;
}

$producto = new Producto();
$accion = trim($_POST['Accion']);

switch($accion) {
    /**
     * Acción: Guardar - Crea un nuevo producto
     */
    case 'Guardar':
        $producto->setCodigo($_POST['codigo'] ?? '');
        $producto->setProducto($_POST['producto'] ?? '');
        $producto->setPrecio($_POST['precio'] ?? '');
        $producto->setCantidad($_POST['cantidad'] ?? '');

        $resultado = $producto->guardar();
        $resultado['accion'] = 'Guardar';
        echo json_encode($resultado);
        break;

    /**
     * Acción: Modificar - Actualiza un producto existente
     */
    case 'Modificar':
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'ID no especificado',
                'accion' => 'Modificar'
            ]);
            break;
        }

        $producto->setCodigo($_POST['codigo'] ?? '');
        $producto->setProducto($_POST['producto'] ?? '');
        $producto->setPrecio($_POST['precio'] ?? '');
        $producto->setCantidad($_POST['cantidad'] ?? '');

        $resultado = $producto->editar($_POST['id']);
        $resultado['accion'] = 'Modificar';
        echo json_encode($resultado);
        break;

    /**
     * Acción: Buscar - Obtiene un producto por ID
     */
    case 'Buscar':
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'ID no especificado',
                'accion' => 'Buscar'
            ]);
            break;
        }

        $resultado = $producto->buscar($_POST['id']);
        $resultado['accion'] = 'Buscar';
        echo json_encode($resultado);
        break;

    /**
     * Acción: BuscarPorCodigo - Busca productos por código (búsqueda parcial)
     */
    case 'BuscarPorCodigo':
        if (!isset($_POST['codigo']) || empty($_POST['codigo'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Código no especificado',
                'accion' => 'BuscarPorCodigo',
                'data' => []
            ]);
            break;
        }

        $resultado = $producto->buscarPorCodigo($_POST['codigo']);
        $resultado['accion'] = 'BuscarPorCodigo';
        echo json_encode($resultado);
        break;

    /**
     * Acción: BuscarPorNombre - Busca productos por nombre (búsqueda parcial)
     */
    case 'BuscarPorNombre':
        if (!isset($_POST['nombre']) || empty($_POST['nombre'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Nombre no especificado',
                'accion' => 'BuscarPorNombre',
                'data' => []
            ]);
            break;
        }

        $resultado = $producto->buscarPorNombre($_POST['nombre']);
        $resultado['accion'] = 'BuscarPorNombre';
        echo json_encode($resultado);
        break;

    /**
     * Acción: Listar - Obtiene todos los productos
     */
    case 'Listar':
        $productos = $producto->listar();
        echo json_encode([
            'success' => true,
            'data' => $productos,
            'accion' => 'Listar'
        ]);
        break;

    /**
     * Acción: Eliminar - Elimina un producto por ID
     */
    case 'Eliminar':
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'ID no especificado',
                'accion' => 'Eliminar'
            ]);
            break;
        }

        $resultado = $producto->eliminar($_POST['id']);
        $resultado['accion'] = 'Eliminar';
        echo json_encode($resultado);
        break;

    /**
     * Acción desconocida
     */
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Acción no válida: ' . htmlspecialchars($accion),
            'accion' => $accion
        ]);
        break;
}
?>
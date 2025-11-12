<?php
header("Content-Type: application/json");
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
$accion = $_POST['Accion'];

switch($accion) {
    case 'Guardar':
        $producto->setCodigo($_POST['codigo'] ?? '');
        $producto->setProducto($_POST['producto'] ?? '');
        $producto->setPrecio($_POST['precio'] ?? '');
        $producto->setCantidad($_POST['cantidad'] ?? '');
        
        $resultado = $producto->guardar();
        $resultado['accion'] = 'Guardar';
        echo json_encode($resultado);
        break;
        
    case 'Modificar':
        if (!isset($_POST['id'])) {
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
        
    case 'Buscar':
        if (!isset($_POST['id'])) {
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
        
    case 'Listar':
        $productos = $producto->listar();
        echo json_encode([
            'success' => true,
            'data' => $productos,
            'accion' => 'Listar'
        ]);
        break;
        
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Acción no válida',
            'accion' => $accion
        ]);
        break;
}
?>
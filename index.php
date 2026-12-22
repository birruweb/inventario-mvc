<?php
require 'models/Producto.php';
require 'config/Database.php';
require 'controllers/ProductoController.php';

$db = new Database();
$modelo = new Producto($db->conectar());
$controller = new ProductoController($modelo);

$accion = $_GET['accion'] ?? 'index';

switch ($accion) {

    case 'crear':
        $controller->crear();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'eliminar':
    $controller->eliminar();
    break;
    default:
        $controller->index();
}

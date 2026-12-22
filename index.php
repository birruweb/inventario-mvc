<?php
require 'models/Producto.php';
require 'config/Database.php';
$db = new Database();
$modelo = new Producto($db->conectar());

echo '<pre>';
print_r($modelo->listar());


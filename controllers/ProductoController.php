<?php
class ProductoController{
    private Producto $modelo;

    public function __construct(Producto $modelo)
    {
      $this->modelo =$modelo;
    }

    public function index(){
        $productos = $this->modelo->listar();
        require 'views/productos/index.php';
    }

    public function crear(){
     $producto = ['Id' => '', 'Nombre' => '', 'Descripcion' => '', 'Precio' => '', 'Stock' => ''];
     $error = '';

     if($_SERVER['REQUEST_METHOD'] == 'POST'){
         $error = $this->validar();
           if ($error == '') {
            $this->modelo->crear($_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock']);
            header('Location: index.php');
            exit;
        }
     }

      require 'views/productos/form.php';
     
    }

    private function validar()
{
    if (trim($_POST['nombre']) == '') {
        return 'El nombre es obligatorio.';
    }
    if (!is_numeric($_POST['precio']) || $_POST['precio'] < 0) {
        return 'El precio debe ser un número mayor o igual a 0.';
    }
    if (!is_numeric($_POST['stock']) || $_POST['stock'] < 0) {
        return 'El stock debe ser un número mayor o igual a 0.';
    }
    return '';
}

public function editar()
{
    $id = $_GET['id'];
    $producto = $this->modelo->buscar($id);
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $error = $this->validar();
        if ($error == '') {
            $this->modelo->actualizar($id, $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock']);
            header('Location: index.php');
            exit;
        }
    }
    require 'views/productos/form.php';
}

public function eliminar()
{
    $this->modelo->eliminar($_POST['id']);
    header('Location: index.php');
    exit;
}
}
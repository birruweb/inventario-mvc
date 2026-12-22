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
}
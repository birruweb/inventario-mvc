<?php
class Producto{
    private PDO $db;
    
    public function __construct(PDO $db)
    {
    $this->db = $db;
    }

    public function listar(){
        $sql='SELECT * FROM productos ORDER BY Id';
        return $this->db->query($sql)->fetchAll();
    }

    public function crear($nombre, $descripcion, $precio, $stock){
     $sql = 'INSERT INTO Productos (Nombre, Descripcion, Precio, Stock) VALUES(?,?,?,?)';
     $stmt = $this->db->prepare($sql);
     return $stmt->execute([$nombre, $descripcion, $precio, $stock]);
    }
}
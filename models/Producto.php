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

    public function buscar($id){
        $sql = 'SELECT * FROM Productos WHERE Id=?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizar($id, $nombre, $descripcion, $precio, $stock)
{
    $sql = 'UPDATE Productos SET Nombre = ?, Descripcion = ?, Precio = ?, Stock = ? WHERE Id = ?';
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$nombre, $descripcion, $precio, $stock, $id]);
}

public function eliminar($id)
{
    $sql = 'DELETE FROM Productos WHERE Id = ?';
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$id]);
}

}
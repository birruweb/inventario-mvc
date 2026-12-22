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
}
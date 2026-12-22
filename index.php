<?php
require 'config/Database.php';
$db = new Database();
$db->conectar();
echo 'conectado';

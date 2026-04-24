<?php
require_once "../config/Conexao.php";


class Equipamento{
    private $conn;
    private $table = "equipamentos";


    public function __construct(){
        $db = new Conexao();
        $this->conn = $db->conectar();
    }


    public function listar(){
        return $this->conn->query("SELECT * FROM {$this->table}");
    }


}
?>

<?php


require_once "../config/Conexao.php";


class Emprestar {
  private $conn;
  private $table = "emprestimos";
  public $equipamento_id;
  public $usuario;
   
    public function __construct(){
        $db = new Conexao();
        $this->conn = $db->conectar();
    }


    public function emprestar(){
        $sql = "INSERT INTO emprestimos (equipamento_id, usuario, data_saida)
        VALUES (:equipamento_id, :usuario, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":usuario",$this->usuario);
        $stmt->bindParam(":equipamento_id",$this->equipamento_id);


        return $stmt->execute();
    }


    public function devolver($id){
        $sql = "UPDATE {$this->table} SET data_retorno = now(),
        status = 'DISPONIVEL' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id",$id);
        return $stmt->execute();
    }


    public function listar(){
        $sql = "SELECT e.*, q.nome as nome_equipamento
        FROM {$this->table} e
        JOIN equipamentos q ON q.id = e.equipamento_id
        ORDER BY e.data_saida DESC";


        return $this->conn->query($sql);
    }


}






?>

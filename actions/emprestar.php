<?php
require_once "../classes/Emprestimo.php";
$emprestimo = new Emprestar();
$emprestimo->usuario = $_POST['usuario'];
$emprestimo->equipamento_id = $_POST['equipamento_id'];

$emprestimo-> emprestar();



header ("Location:../template/index.php");

?>

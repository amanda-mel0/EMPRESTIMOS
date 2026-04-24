<?php
require_once "../classes/Emprestimo.php";
$id = $_GET['id'];
$emprestimo = new Emprestimo();
$emprestimo->devolver($id);


header("Location:../templates/index.php");


?>

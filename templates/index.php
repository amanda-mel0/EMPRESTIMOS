<?php
require_once "../classes/Emprestimo.php";
require_once "../classes/Equipamento.php";


$emprestimo = new Emprestar();
$equipamento = new Equipamento();


$equipamentos = $equipamento->listar();
$emprestimos = $emprestimo->listar();
?>


<h2>Realizar empréstimo</h2>
<form action="../actions/emprestar.php" method="post">
    <input type="text" name="usuario" placeholder="Seu nome" required>
    <br><br>
    <select name="equipamento_id">
        <?php foreach ($equipamentos as $q){ ?>
            <option value="<?php echo $q['id']; ?>">
                <?php echo $q['nome']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>
    <button type="submit">Emprestar</button>
</form>
<h2>Equipamentos Alocados</h2>
<?php foreach ($emprestimos as $e){?>
    <p>
        <strong><?php echo $e['nome_equipamento']; ?></strong><br>
        Usuário: <?php echo $e['usuario']; ?><br>
        Data do empréstimo: <?php echo $e['data_saida']; ?><br>
        Status:<?php echo $e['status']; ?><br>


        <?php if($e['status']=='EM_USO'){ ?>
            <a href="../actions/devolver.php?id=<?php echo $e['id']; ?>">
                Devolver
            </a>
        <?php } ?>
    </p>
<?php } ?>

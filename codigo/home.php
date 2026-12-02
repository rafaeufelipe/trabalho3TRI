<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
</head>
<body>
    Olá, <?php echo $_SESSION['nome']; ?>! <br><br>

    <a href="form_jogo.php">NOVO JOGO</a> |
    <a href="listar_jogo.php">LISTAR / EDITAR</a> |
    <a href="pesquisar_jogo.php">PESQUISAR</a> <br><br>

    <a href="listar_torcedor.php">LISTAR / EDITAR TORCEDORES</a> |
    <a href="pesquisar_torcedor.php">PESQUISAR</a> <br><br>

    <a href="form_ingresso.php">NOVO INGRESSO</a> |
    <a href="listar_ingresso.php">LISTAR / EDITAR</a> |
    <a href="pesquisar_ingresso.php">PESQUISAR</a> <br><br>

    <a href="deslogar.php">SAIR</a>
</body>
</html>

<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INGRESSO</title>
</head>
<body>
<form action="salvar_ingresso.php" method="POST">

<h1>CADASTRE SEU INGRESSO</h1>

    TORCEDOR
            <select name="idtorcedor">
        <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM torcedor";

        $comando = mysqli_prepare($conexao, $sql);
        
        mysqli_stmt_execute($comando); 

        $resultado = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultado)) {
            $id = $linha['idtorcedor'];
            $nome = $linha['nome'];

            echo "<option value='$id'>$nome</option>";
        }
        ?>
        </select> <br><br>
    JOGO
    <select name="idjogo">
        <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM jogo";

        $comando = mysqli_prepare($conexao, $sql);
        
        mysqli_stmt_execute($comando); 

        $resultado = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultado)) {
            $id = $linha['idjogo'];
            $estadio = $linha['estadio'];
            $data_jogo = $linha['data_jogo'];

            echo "<option value='$id'>$estadio - $data_jogo</option>";
        }
        ?>
        </select> <br><br>

<input type="submit" name="SALVAR"> <br><br>

<a href="home.php">VOLTAR</a>

</form>
</body>
</html>
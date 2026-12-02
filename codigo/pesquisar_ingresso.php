<?php
require_once "verificar_sessao.php";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisa de Ingressos</title>
    <style>
        div {
            border-style: solid;
            margin-top: 5px;
            margin-bottom: 5px;
            width: 300px;
            padding: 5px;
        }
    </style>
</head>

<body>
    <h2>Pesquisa de Ingressos</h2>

    <form action="pesquisar_ingresso.php">
        Torcedor, CPF, estádio ou time (casa/fora): <br>
        <input type="text" name="valor" value="<?php echo htmlspecialchars($valor); ?>">
        <br><br>
        <input type="submit" value="Pesquisar">

        <br><br>
        <a href="home.php">Voltar...</a>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT ... FROM ingresso, torcedor, jogo WHERE (... LIKE "%z%" OR ...);
            $sql = "SELECT ingresso.idingresso, torcedor.nome, torcedor.cpf, jogo.estadio, jogo.data_jogo, jogo.time_jogo FROM ingresso, torcedor, jogo WHERE ingresso.idtorcedor = torcedor.idtorcedor AND ingresso.idjogo = jogo.idjogo AND (torcedor.nome LIKE ? OR torcedor.cpf LIKE ? OR jogo.estadio LIKE ? OR jogo.time_jogo LIKE ?)";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "ssss", $valor, $valor, $valor, $valor);

            mysqli_stmt_execute($comando);
            $resultados = mysqli_stmt_get_result($comando);

            if (mysqli_num_rows($resultados) == 0) {
                echo "<p>Nenhum registro encontrado.</p>";
            }

            while ($linha = mysqli_fetch_array($resultados)) {
    ?>
                <div>
                    <p>Ingresso nº <?php echo $linha['idingresso']; ?></p>
                    <p>Torcedor: <?php echo $linha['nome']; ?></p>
                    <p>CPF: <?php echo $linha['cpf']; ?></p>
                    <p>Estádio: <?php echo $linha['estadio']; ?></p>
                    <p>Data: <?php echo $linha['data_jogo']; ?></p>
                    <p>Time: <?php echo $linha['time_jogo']; ?></p>
                    <a href="editar_ingresso.php?id=<?php echo $linha['idingresso']; ?>">EDITAR</a>
                </div>
            <?php
            }
        } else {
            ?>
            <p>Digite algo para pesquisar</p>
        <?php
        }
    } else {
        ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
</body>

</html>

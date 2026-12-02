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
    <title>Pesquisa de Jogos</title>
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
    <h2>Pesquisa de Jogos</h2>

    <form action="pesquisar_jogo.php">
        Estádio, endereço, time (casa/fora) ou data: <br>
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

            // SELECT * FROM jogo WHERE estadio LIKE "%z%" OR endereco LIKE "%z%" ...;
            $sql = "SELECT idjogo, estadio, endereco, data_jogo, time_jogo FROM jogo WHERE estadio LIKE ? OR endereco LIKE ? OR time_jogo LIKE ? OR data_jogo LIKE ?";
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
                    <p>Estádio: <?php echo $linha['estadio']; ?></p>
                    <p>Endereço: <?php echo $linha['endereco']; ?></p>
                    <p>Data: <?php echo $linha['data_jogo']; ?></p>
                    <p>Time: <?php echo $linha['time_jogo']; ?></p>
                    <a href="editar_jogo.php?id=<?php echo $linha['idjogo']; ?>">EDITAR</a>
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

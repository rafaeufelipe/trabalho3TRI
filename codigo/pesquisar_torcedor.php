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
    <title>Pesquisa de Torcedores</title>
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
    <h2>Pesquisa de Torcedores</h2>

    <form action="pesquisar_torcedor.php">
        Nome ou CPF: <br>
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

            // SELECT * FROM torcedor WHERE nome LIKE "%z%" OR cpf LIKE "%z%";
            $sql = "SELECT idtorcedor, nome, cpf, telefone, foto FROM torcedor WHERE nome LIKE ? OR cpf LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

            mysqli_stmt_execute($comando);
            $resultados = mysqli_stmt_get_result($comando);

            if (mysqli_num_rows($resultados) == 0) {
                echo "<p>Nenhum registro encontrado.</p>";
            }

            while ($linha = mysqli_fetch_array($resultados)) {
    ?>
                <div>
                    <?php
                    if ($linha['foto'] != "") {
                        echo "<img src='imagem_torcedor/" . $linha['foto'] . "' width='60'>";
                    }
                    ?>
                    <p>Nome: <?php echo $linha['nome']; ?></p>
                    <p>CPF: <?php echo $linha['cpf']; ?></p>
                    <p>Telefone: <?php echo $linha['telefone']; ?></p>
                    <a href="editar_torcedor.php?id=<?php echo $linha['idtorcedor']; ?>">EDITAR</a>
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

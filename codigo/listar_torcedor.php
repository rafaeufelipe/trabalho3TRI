<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTAR TORCEDOR</title>
    <style>
        div {
            border-style: solid;
            padding: 10px;
        }

        .lista {
            border-color: blue;
        }

        .item {
            border-color: black;
            margin: 10px;
        }
    </style>
</head>
<body>
<h2>Lista de torcedores</h2>

<div class="lista">
<?php
require_once "conexao.php";

$sql = "SELECT idtorcedor, nome, cpf, telefone, foto FROM torcedor ORDER BY nome ASC";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);

if (mysqli_num_rows($resultado) == 0) {
    echo "Nenhum torcedor cadastrado.";
}

while ($linha = mysqli_fetch_array($resultado)) {
    $idtorcedor = $linha['idtorcedor'];
    $nome = $linha['nome'];
    $cpf = $linha['cpf'];
    $telefone = $linha['telefone'];
    $foto = $linha['foto'];

    echo "<div class='item'>";
    if ($foto != "") {
        echo "<img src='imagem_torcedor/$foto' width='60'> <br>";
    }
    echo "Nome: $nome <br>";
    echo "CPF: $cpf <br>";
    echo "Telefone: $telefone <br>";
    echo "<a href='editar_torcedor.php?id=$idtorcedor'>EDITAR</a>";
    echo "</div>";
}
?>
</div>

<br>
<a href="home.php">VOLTAR</a>
</body>
</html>

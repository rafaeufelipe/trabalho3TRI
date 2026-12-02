<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTAR JOGO</title>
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
<h2>Lista de jogos</h2>

<div class="lista">
<?php
require_once "conexao.php";

$sql = "SELECT * FROM jogo ORDER BY data_jogo ASC";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);

if (mysqli_num_rows($resultado) == 0) {
    echo "Nenhum jogo cadastrado.";
}

while ($linha = mysqli_fetch_array($resultado)) {
    $idjogo = $linha['idjogo'];
    $estadio = $linha['estadio'];
    $endereco = $linha['endereco'];
    $data_jogo = $linha['data_jogo'];
    $time_jogo = $linha['time_jogo'];

    echo "<div class='item'>";
    echo "Estádio: $estadio <br>";
    echo "Endereço: $endereco <br>";
    echo "Data: $data_jogo <br>";
    echo "Time: $time_jogo <br>";
    echo "<a href='editar_jogo.php?id=$idjogo'>EDITAR</a>";
    echo "</div>";
}
?>
</div>

<br>
<a href="form_jogo.php">NOVO JOGO</a> |
<a href="home.php">VOLTAR</a>
</body>
</html>

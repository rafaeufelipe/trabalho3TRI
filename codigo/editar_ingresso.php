<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM ingresso WHERE idingresso = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$ingresso = mysqli_fetch_array($resultado);

if (!$ingresso) {
    die("Ingresso não encontrado.");
}

$idtorcedor_atual = $ingresso['idtorcedor'];
$idjogo_atual = $ingresso['idjogo'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR INGRESSO</title>
</head>
<body>
<form action="atualizar_ingresso.php" method="POST">

<h1>EDITAR INGRESSO</h1>

<input type="hidden" name="idingresso" value="<?php echo $id; ?>">

    TORCEDOR
    <select name="idtorcedor">
        <?php
        $sql = "SELECT idtorcedor, nome FROM torcedor ORDER BY nome ASC";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultado = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultado)) {
            $idtorcedor = $linha['idtorcedor'];
            $nome = $linha['nome'];

            $selecionado = "";
            if ($idtorcedor == $idtorcedor_atual) {
                $selecionado = "selected";
            }

            echo "<option value='$idtorcedor' $selecionado>$nome</option>";
        }
        ?>
    </select> <br><br>
    JOGO
    <select name="idjogo">
        <?php
        $sql = "SELECT idjogo, estadio, data_jogo FROM jogo ORDER BY data_jogo ASC";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultado = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultado)) {
            $idjogo = $linha['idjogo'];
            $estadio = $linha['estadio'];
            $data_jogo = $linha['data_jogo'];

            $selecionado = "";
            if ($idjogo == $idjogo_atual) {
                $selecionado = "selected";
            }

            echo "<option value='$idjogo' $selecionado>$estadio - $data_jogo</option>";
        }
        ?>
    </select> <br><br>

<input type="submit" value="Atualizar"> <br><br>

<a href="listar_ingresso.php">Cancelar</a>
</form>
</body>
</html>

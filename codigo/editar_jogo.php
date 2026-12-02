<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM jogo WHERE idjogo = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$linha = mysqli_fetch_array($resultado);

if (!$linha) {
    die("Jogo não encontrado.");
}

$estadio = $linha['estadio'];
$endereco = $linha['endereco'];
$data_jogo = $linha['data_jogo'];
$time_jogo = $linha['time_jogo'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR JOGO</title>
</head>
<body>
<form action="atualizar_jogo.php" method="POST">

<h1>EDITAR JOGO</h1>

<input type="hidden" name="idjogo" value="<?php echo $id; ?>">

    ESTÁDIO
<input type="text" name="estadio" value="<?php echo htmlspecialchars($estadio); ?>"> <br><br>
    ENDEREÇO
<input type="text" name="endereco" value="<?php echo htmlspecialchars($endereco); ?>"> <br><br>
    DATA
<input type="date" name="data_jogo" value="<?php echo $data_jogo; ?>"> <br><br>
    TIME
<br>
<input type="radio" name="time_jogo" value="casa" <?php if ($time_jogo == "casa") { echo "checked"; } ?>> Casa
<br>
<input type="radio" name="time_jogo" value="fora" <?php if ($time_jogo == "fora") { echo "checked"; } ?>> Fora
<br><br>

<input type="submit" value="Atualizar"> <br><br>

<a href="listar_jogo.php">Cancelar</a>
</form>
</body>
</html>

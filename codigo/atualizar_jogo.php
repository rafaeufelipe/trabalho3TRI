<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$idjogo = $_POST['idjogo'];
$estadio = $_POST['estadio'];
$endereco = $_POST['endereco'];
$data_jogo = $_POST['data_jogo'];
$time_jogo = $_POST['time_jogo'];

$sql = "UPDATE jogo SET estadio = ?, endereco = ?, data_jogo = ?, time_jogo = ? WHERE idjogo = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssssi", $estadio, $endereco, $data_jogo, $time_jogo, $idjogo);
mysqli_stmt_execute($comando);

header("Location: listar_jogo.php");
exit;
?>

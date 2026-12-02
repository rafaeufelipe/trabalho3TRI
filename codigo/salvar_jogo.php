<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$estadio = $_POST['estadio'];
$endereco = $_POST['endereco'];
$data_jogo = $_POST['data_jogo'];
$time_jogo = $_POST['time_jogo'];

$sql = "INSERT INTO jogo (estadio, endereco, data_jogo,time_jogo) VALUES (?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssss", $estadio, $endereco, $data_jogo,$time_jogo);
mysqli_stmt_execute($comando);

header("Location: listar_jogo.php");
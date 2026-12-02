<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$idtorcedor = $_POST['idtorcedor'];
$idjogo = $_POST['idjogo'];

$sql = "INSERT INTO ingresso (idtorcedor, idjogo) VALUES (?, ?)";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ii", $idtorcedor, $idjogo);
mysqli_stmt_execute($comando);

header("Location: listar_ingresso.php");
?>

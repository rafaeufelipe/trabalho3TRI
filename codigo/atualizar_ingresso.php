<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$idingresso = $_POST['idingresso'];
$idtorcedor = $_POST['idtorcedor'];
$idjogo = $_POST['idjogo'];

$sql = "UPDATE ingresso SET idtorcedor = ?, idjogo = ? WHERE idingresso = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "iii", $idtorcedor, $idjogo, $idingresso);
mysqli_stmt_execute($comando);

header("Location: listar_ingresso.php");
exit;
?>

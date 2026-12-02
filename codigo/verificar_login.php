<?php
require_once "conexao.php";

$cpf = $_POST['cpf'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM torcedor WHERE cpf = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "s", $cpf);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$torcedor = mysqli_fetch_array($resultado);

// a senha foi salva com password_hash, então se compara com password_verify
if ($torcedor && password_verify($senha, $torcedor['senha'])) {
    session_start();
    $_SESSION['idtorcedor'] = $torcedor['idtorcedor'];
    $_SESSION['nome'] = $torcedor['nome'];
    $_SESSION['foto'] = $torcedor['foto'];

    header("Location: home.php");
} else {
    header("Location: index.php?erro=1");
}
exit;
?>

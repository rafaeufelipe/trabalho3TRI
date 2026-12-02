<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT idtorcedor, nome, cpf, telefone, foto FROM torcedor WHERE idtorcedor = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$linha = mysqli_fetch_array($resultado);

if (!$linha) {
    die("Torcedor não encontrado.");
}

$nome = $linha['nome'];
$cpf = $linha['cpf'];
$telefone = $linha['telefone'];
$foto = $linha['foto'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR TORCEDOR</title>
</head>
<body>
<form action="atualizar_torcedor.php" method="POST" ENCTYPE="multipart/form-data">

<h1>EDITAR TORCEDOR</h1>

<input type="hidden" name="idtorcedor" value="<?php echo $id; ?>">

    NOME
<input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>"> <br><br>
    CPF
<input type="text" name="cpf" value="<?php echo htmlspecialchars($cpf); ?>"> <br><br>
    TELEFONE
<input type="text" name="telefone" value="<?php echo htmlspecialchars($telefone); ?>"> <br><br>
    NOVA SENHA (deixe em branco para manter a atual)
<input type="password" name="senha"> <br><br>
    FOTO ATUAL
<?php
if ($foto != "") {
    echo "<img src='imagem_torcedor/$foto' width='80'>";
}
?>
<br>
    TROCAR FOTO (deixe em branco para manter a atual)
<input type="file" name="foto" accept="image/*"> <br><br>

<input type="submit" value="Atualizar"> <br><br>

<a href="listar_torcedor.php">Cancelar</a>
</form>
</body>
</html>

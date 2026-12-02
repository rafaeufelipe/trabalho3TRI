<?php
require_once "verificar_sessao.php";
?>
<?php
require_once "conexao.php";

$idtorcedor = $_POST['idtorcedor'];
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];

// pega a foto que já está salva, para manter se nenhuma nova for enviada
$comando = mysqli_prepare($conexao, "SELECT foto FROM torcedor WHERE idtorcedor = ?");
mysqli_stmt_bind_param($comando, "i", $idtorcedor);
mysqli_stmt_execute($comando);
$linha = mysqli_fetch_array(mysqli_stmt_get_result($comando));
$novo_nome = $linha['foto'];

// se enviou uma foto nova, faz o upload e troca o nome
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "imagem_torcedor/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);
}

if ($senha != "") {
    // trocou a senha: grava o novo hash
    $senha_nova = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "UPDATE torcedor SET nome = ?, cpf = ?, telefone = ?, foto = ?, senha = ? WHERE idtorcedor = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "sssssi", $nome, $cpf, $telefone, $novo_nome, $senha_nova, $idtorcedor);
} else {
    // não mexeu na senha: mantém a atual
    $sql = "UPDATE torcedor SET nome = ?, cpf = ?, telefone = ?, foto = ? WHERE idtorcedor = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ssssi", $nome, $cpf, $telefone, $novo_nome, $idtorcedor);
}

mysqli_stmt_execute($comando);

header("Location: listar_torcedor.php");
exit;
?>

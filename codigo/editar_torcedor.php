<?php
require_once "verificar_sessao.php";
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
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar torcedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h2 class="titulo mb-4">Editar torcedor</h2>

                    <form action="atualizar_torcedor.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="idtorcedor" value="<?php echo $id; ?>">

                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($nome); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">CPF</label>
                            <input type="text" name="cpf" class="form-control" value="<?php echo htmlspecialchars($cpf); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telefone</label>
                            <input type="text" name="telefone" class="form-control" value="<?php echo htmlspecialchars($telefone); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nova senha</label>
                            <input type="password" name="senha" class="form-control">
                            <div class="form-text">Deixe em branco para manter a senha atual.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Foto atual</label>
                            <?php if ($foto != "") { ?>
                                <img src="imagem_torcedor/<?php echo htmlspecialchars($foto); ?>" class="foto-perfil mb-2">
                            <?php } else { ?>
                                <p class="text-muted">Sem foto.</p>
                            <?php } ?>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <div class="form-text">Deixe em branco para manter a foto atual.</div>
                        </div>
                        <input type="submit" value="Atualizar" class="btn btn-primary">
                        <a href="listar_torcedor.php" class="btn btn-outline-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

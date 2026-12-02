<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$sql = "SELECT idtorcedor, nome, cpf, telefone, foto FROM torcedor ORDER BY nome ASC";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torcedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="titulo mb-0">Torcedores</h2>
        <a href="pesquisar_torcedor.php" class="btn btn-outline-secondary">Pesquisar</a>
    </div>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <div class="alert alert-warning">Nenhum torcedor cadastrado.</div>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($linha = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                            <td>
                                <?php if ($linha['foto'] != "") { ?>
                                    <img src="imagem_torcedor/<?php echo htmlspecialchars($linha['foto']); ?>" class="foto-mini">
                                <?php } ?>
                            </td>
                            <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                            <td><?php echo htmlspecialchars($linha['cpf']); ?></td>
                            <td><?php echo htmlspecialchars($linha['telefone']); ?></td>
                            <td class="text-end">
                                <a href="editar_torcedor.php?id=<?php echo $linha['idtorcedor']; ?>" class="btn btn-sm btn-warning">Editar</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
</body>
</html>

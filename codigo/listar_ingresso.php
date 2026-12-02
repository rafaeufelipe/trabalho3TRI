<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$sql = "SELECT ingresso.idingresso, torcedor.nome, torcedor.cpf, torcedor.telefone, torcedor.foto,
        jogo.estadio, jogo.endereco, jogo.data_jogo, jogo.time_jogo
        FROM ingresso, torcedor, jogo
        WHERE ingresso.idtorcedor = torcedor.idtorcedor
        AND ingresso.idjogo = jogo.idjogo
        ORDER BY ingresso.idingresso ASC";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingressos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="titulo mb-0">Ingressos</h2>
        <div>
            <a href="pesquisar_ingresso.php" class="btn btn-outline-secondary">Pesquisar</a>
            <a href="form_ingresso.php" class="btn btn-primary">Novo ingresso</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <div class="alert alert-warning">Nenhum ingresso cadastrado.</div>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Torcedor</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Jogo</th>
                        <th>Data</th>
                        <th>Time</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($linha = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                            <td><?php echo $linha['idingresso']; ?></td>
                            <td>
                                <?php if ($linha['foto'] != "") { ?>
                                    <img src="imagem_torcedor/<?php echo htmlspecialchars($linha['foto']); ?>" class="foto-mini me-2">
                                <?php } ?>
                                <?php echo htmlspecialchars($linha['nome']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($linha['cpf']); ?></td>
                            <td><?php echo htmlspecialchars($linha['telefone']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($linha['estadio']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($linha['endereco']); ?></small>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($linha['data_jogo'])); ?></td>
                            <td><?php echo htmlspecialchars($linha['time_jogo']); ?></td>
                            <td class="text-end">
                                <a href="editar_ingresso.php?id=<?php echo $linha['idingresso']; ?>" class="btn btn-sm btn-warning">Editar</a>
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

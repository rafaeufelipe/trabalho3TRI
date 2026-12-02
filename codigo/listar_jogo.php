<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$sql = "SELECT * FROM jogo ORDER BY data_jogo ASC";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="titulo mb-0">Jogos</h2>
        <div>
            <a href="pesquisar_jogo.php" class="btn btn-outline-secondary">Pesquisar</a>
            <a href="form_jogo.php" class="btn btn-primary">Novo jogo</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <div class="alert alert-warning">Nenhum jogo cadastrado.</div>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Estádio</th>
                        <th>Endereço</th>
                        <th>Data</th>
                        <th>Time</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($linha = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($linha['estadio']); ?></td>
                            <td><?php echo htmlspecialchars($linha['endereco']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($linha['data_jogo'])); ?></td>
                            <td><?php echo htmlspecialchars($linha['time_jogo']); ?></td>
                            <td class="text-end">
                                <a href="editar_jogo.php?id=<?php echo $linha['idjogo']; ?>" class="btn btn-sm btn-warning">Editar</a>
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

<?php
require_once "verificar_sessao.php";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisa de ingressos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <h2 class="titulo mb-3">Pesquisa de ingressos</h2>

    <form action="pesquisar_ingresso.php" class="mb-4">
        <label class="form-label">Torcedor, CPF, estádio ou time (casa/fora)</label>
        <div class="input-group">
            <input type="text" name="valor" class="form-control" value="<?php echo htmlspecialchars($valor); ?>">
            <input type="submit" value="Pesquisar" class="btn btn-primary">
            <a href="listar_ingresso.php" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT ... FROM ingresso, torcedor, jogo WHERE (... LIKE "%z%" OR ...);
            $sql = "SELECT ingresso.idingresso, torcedor.nome, torcedor.cpf, jogo.estadio, jogo.data_jogo, jogo.time_jogo FROM ingresso, torcedor, jogo WHERE ingresso.idtorcedor = torcedor.idtorcedor AND ingresso.idjogo = jogo.idjogo AND (torcedor.nome LIKE ? OR torcedor.cpf LIKE ? OR jogo.estadio LIKE ? OR jogo.time_jogo LIKE ?)";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "ssss", $valor, $valor, $valor, $valor);

            mysqli_stmt_execute($comando);
            $resultados = mysqli_stmt_get_result($comando);

            if (mysqli_num_rows($resultados) == 0) {
                echo "<div class='alert alert-warning'>Nenhum registro encontrado.</div>";
            } else {
    ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle bg-white">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Torcedor</th>
                                <th>CPF</th>
                                <th>Estádio</th>
                                <th>Data</th>
                                <th>Time</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($linha = mysqli_fetch_array($resultados)) { ?>
                                <tr>
                                    <td><?php echo $linha['idingresso']; ?></td>
                                    <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['cpf']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['estadio']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($linha['data_jogo'])); ?></td>
                                    <td><?php echo htmlspecialchars($linha['time_jogo']); ?></td>
                                    <td class="text-end"><a href="editar_ingresso.php?id=<?php echo $linha['idingresso']; ?>" class="btn btn-sm btn-warning">Editar</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
    <?php
            }
        } else {
    ?>
            <div class="alert alert-info">Digite algo para pesquisar.</div>
        <?php
        }
    } else {
        ?>
        <div class="alert alert-info">Digite algo para pesquisar.</div>
    <?php
    }
    ?>
</div>
</body>
</html>

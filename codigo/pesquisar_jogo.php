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
    <title>Pesquisa de jogos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <h2 class="titulo mb-3">Pesquisa de jogos</h2>

    <form action="pesquisar_jogo.php" class="mb-4">
        <label class="form-label">Estádio, endereço, time (casa/fora) ou data (ex.: 12/2026)</label>
        <div class="input-group">
            <input type="text" name="valor" class="form-control" value="<?php echo htmlspecialchars($valor); ?>">
            <input type="submit" value="Pesquisar" class="btn btn-primary">
            <a href="listar_jogo.php" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT * FROM jogo WHERE estadio LIKE "%z%" OR endereco LIKE "%z%" ...;
            $sql = "SELECT idjogo, estadio, endereco, data_jogo, time_jogo FROM jogo WHERE estadio LIKE ? OR endereco LIKE ? OR time_jogo LIKE ? OR DATE_FORMAT(data_jogo, '%d/%m/%Y') LIKE ?";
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
                                <th>Estádio</th>
                                <th>Endereço</th>
                                <th>Data</th>
                                <th>Time</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($linha = mysqli_fetch_array($resultados)) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($linha['estadio']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['endereco']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($linha['data_jogo'])); ?></td>
                                    <td><?php echo htmlspecialchars($linha['time_jogo']); ?></td>
                                    <td class="text-end"><a href="editar_jogo.php?id=<?php echo $linha['idjogo']; ?>" class="btn btn-sm btn-warning">Editar</a></td>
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

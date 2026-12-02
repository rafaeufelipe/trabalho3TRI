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
    <title>Pesquisa de torcedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <h2 class="titulo mb-3">Pesquisa de torcedores</h2>

    <form action="pesquisar_torcedor.php" class="mb-4">
        <label class="form-label">Nome ou CPF</label>
        <div class="input-group">
            <input type="text" name="valor" class="form-control" value="<?php echo htmlspecialchars($valor); ?>">
            <input type="submit" value="Pesquisar" class="btn btn-primary">
            <a href="listar_torcedor.php" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT * FROM torcedor WHERE nome LIKE "%z%" OR cpf LIKE "%z%";
            $sql = "SELECT idtorcedor, nome, cpf, telefone, foto FROM torcedor WHERE nome LIKE ? OR cpf LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "ss", $valor, $valor);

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
                                <th>Foto</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>Telefone</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($linha = mysqli_fetch_array($resultados)) { ?>
                                <tr>
                                    <td><?php if ($linha['foto'] != "") { ?><img src="imagem_torcedor/<?php echo htmlspecialchars($linha['foto']); ?>" class="foto-mini"><?php } ?></td>
                                    <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['cpf']); ?></td>
                                    <td><?php echo htmlspecialchars($linha['telefone']); ?></td>
                                    <td class="text-end"><a href="editar_torcedor.php?id=<?php echo $linha['idtorcedor']; ?>" class="btn btn-sm btn-warning">Editar</a></td>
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

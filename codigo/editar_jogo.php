<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM jogo WHERE idjogo = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$linha = mysqli_fetch_array($resultado);

if (!$linha) {
    die("Jogo não encontrado.");
}

$estadio = $linha['estadio'];
$endereco = $linha['endereco'];
$data_jogo = $linha['data_jogo'];
$time_jogo = $linha['time_jogo'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar jogo</title>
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
                    <h2 class="titulo mb-4">Editar jogo</h2>

                    <form action="atualizar_jogo.php" method="POST">
                        <input type="hidden" name="idjogo" value="<?php echo $id; ?>">

                        <div class="mb-3">
                            <label class="form-label">Estádio</label>
                            <input type="text" name="estadio" class="form-control" value="<?php echo htmlspecialchars($estadio); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Endereço</label>
                            <input type="text" name="endereco" class="form-control" value="<?php echo htmlspecialchars($endereco); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Data</label>
                            <input type="date" name="data_jogo" class="form-control" value="<?php echo $data_jogo; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Time</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="time_jogo" value="casa" id="casa" <?php if ($time_jogo == "casa") { echo "checked"; } ?>>
                                <label class="form-check-label" for="casa">Casa</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="time_jogo" value="fora" id="fora" <?php if ($time_jogo == "fora") { echo "checked"; } ?>>
                                <label class="form-check-label" for="fora">Fora</label>
                            </div>
                        </div>
                        <input type="submit" value="Atualizar" class="btn btn-primary">
                        <a href="listar_jogo.php" class="btn btn-outline-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

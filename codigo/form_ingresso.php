<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo ingresso</title>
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
                    <h2 class="titulo mb-4">Cadastre seu ingresso</h2>

                    <form action="salvar_ingresso.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Torcedor</label>
                            <select name="idtorcedor" class="form-select">
                                <?php
                                $sql = "SELECT idtorcedor, nome FROM torcedor ORDER BY nome ASC";

                                $comando = mysqli_prepare($conexao, $sql);
                                mysqli_stmt_execute($comando);
                                $resultado = mysqli_stmt_get_result($comando);

                                while ($linha = mysqli_fetch_array($resultado)) {
                                    $id = $linha['idtorcedor'];
                                    $nome = htmlspecialchars($linha['nome']);

                                    echo "<option value='$id'>$nome</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jogo</label>
                            <select name="idjogo" class="form-select">
                                <?php
                                $sql = "SELECT idjogo, estadio, data_jogo FROM jogo ORDER BY data_jogo ASC";

                                $comando = mysqli_prepare($conexao, $sql);
                                mysqli_stmt_execute($comando);
                                $resultado = mysqli_stmt_get_result($comando);

                                while ($linha = mysqli_fetch_array($resultado)) {
                                    $id = $linha['idjogo'];
                                    $estadio = htmlspecialchars($linha['estadio']);
                                    $data_jogo = date('d/m/Y', strtotime($linha['data_jogo']));

                                    echo "<option value='$id'>$estadio - $data_jogo</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <input type="submit" value="Salvar" class="btn btn-primary">
                        <a href="listar_ingresso.php" class="btn btn-outline-secondary">Ver ingressos</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

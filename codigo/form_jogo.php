<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo jogo</title>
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
                    <h2 class="titulo mb-4">Cadastre seu jogo</h2>

                    <form action="salvar_jogo.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Estádio</label>
                            <input type="text" name="estadio" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Endereço</label>
                            <input type="text" name="endereco" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Data</label>
                            <input type="date" name="data_jogo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Time</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="time_jogo" value="casa" id="casa" required>
                                <label class="form-check-label" for="casa">Casa</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="time_jogo" value="fora" id="fora">
                                <label class="form-check-label" for="fora">Fora</label>
                            </div>
                        </div>
                        <input type="submit" value="Salvar" class="btn btn-primary">
                        <a href="listar_jogo.php" class="btn btn-outline-secondary">Ver jogos</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

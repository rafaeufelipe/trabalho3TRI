<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<?php require_once "menu.php"; ?>
<div class="container">
    <h2 class="titulo mb-4">Olá, <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h4 class="card-title titulo">Jogos</h4>
                    <p class="text-muted">Cadastre, edite e pesquise os jogos.</p>
                    <div class="d-grid gap-2">
                        <a href="form_jogo.php" class="btn btn-primary">Novo jogo</a>
                        <a href="listar_jogo.php" class="btn btn-outline-primary">Listar / Editar</a>
                        <a href="pesquisar_jogo.php" class="btn btn-outline-secondary">Pesquisar</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h4 class="card-title titulo">Torcedores</h4>
                    <p class="text-muted">Veja, edite e pesquise os torcedores.</p>
                    <div class="d-grid gap-2">
                        <a href="listar_torcedor.php" class="btn btn-primary">Listar / Editar</a>
                        <a href="pesquisar_torcedor.php" class="btn btn-outline-secondary">Pesquisar</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h4 class="card-title titulo">Ingressos</h4>
                    <p class="text-muted">Emita, edite e pesquise os ingressos.</p>
                    <div class="d-grid gap-2">
                        <a href="form_ingresso.php" class="btn btn-primary">Novo ingresso</a>
                        <a href="listar_ingresso.php" class="btn btn-outline-primary">Listar / Editar</a>
                        <a href="pesquisar_ingresso.php" class="btn btn-outline-secondary">Pesquisar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

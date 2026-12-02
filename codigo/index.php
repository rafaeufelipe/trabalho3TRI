<?php
session_start();
// se já estiver logado, vai direto para o menu
if (isset($_SESSION['idtorcedor'])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h2 class="text-center titulo mb-4">Entrar</h2>

                    <?php if (isset($_GET['erro'])) { ?>
                        <div class="alert alert-danger">CPF ou senha incorretos.</div>
                    <?php } ?>

                    <form action="verificar_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">CPF</label>
                            <input type="text" name="cpf" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Senha</label>
                            <input type="password" name="senha" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <input type="submit" value="Logar" class="btn btn-primary">
                        </div>
                        <div class="text-center mt-3">
                            <a href="form_torcedor.php">Não tem conta? Cadastre-se</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<nav class="navbar navbar-expand navbar-dark navbar-guinda flex-wrap mb-4">
    <div class="container">
        <a class="navbar-brand" href="home.php">Ingressos</a>
        <ul class="navbar-nav me-auto flex-wrap">
            <li class="nav-item"><a class="nav-link" href="listar_jogo.php">Jogos</a></li>
            <li class="nav-item"><a class="nav-link" href="listar_torcedor.php">Torcedores</a></li>
            <li class="nav-item"><a class="nav-link" href="listar_ingresso.php">Ingressos</a></li>
        </ul>
        <span class="navbar-text me-3"><?php echo htmlspecialchars($_SESSION['nome']); ?></span>
        <a class="btn btn-sm btn-light" href="deslogar.php">Sair</a>
    </div>
</nav>

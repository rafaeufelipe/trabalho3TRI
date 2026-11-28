<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];

$sql = "INSERT INTO torcedor (nome, cpf, telefone) VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "sss", $nome,$cpf,$telefone);
mysqli_stmt_execute($comando);

header("Location: form_torcedor.php");
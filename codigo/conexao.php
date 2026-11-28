<?php

$servidor = "db";
$usuario = "root";
$password = "123";
$banco = "banco_jogo";

$conexao = mysqli_connect($servidor, $usuario, $password, $banco);

/*corrige o fuso horário adiantado*/
date_default_timezone_set('America/Sao_Paulo');
mysqli_query($conexao, "SET time_zone = '-03:00'");
?>

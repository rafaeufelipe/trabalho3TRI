<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTAR</title>
</head>
<body>
    <table>
        

</html><?php
require_once "conexao.php";

$sql = "SELECT torcedor.nome, jogo.estadio
        FROM ingresso
        INNER JOIN torcedor
        ON ingresso.idtorcedor = torcedor.idtorcedor
        INNER JOIN jogo
        ON ingresso.idjogo = jogo.idjogo";

$resultado = mysqli_query($conexao, $sql);
while ($linha = mysqli_fetch_assoc($resultado)) {
        echo $linha['nome']; 
       echo $linha['estadio'];

} ?>

</table>

</body>
</html>

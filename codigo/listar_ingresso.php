<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTAR INGRESSO</title>

<body>
    <h2>Lista de ingressos</h2>

    <!-- tabela -->
    <div class="ingressos">
        <?php
        require_once "conexao.php";

        $sql = "SELECT ingresso.idingresso, torcedor.idtorcedor, torcedor.nome, torcedor.cpf, torcedor.telefone,
        jogo.idjogo, jogo.estadio, jogo.endereco, jogo.data_jogo, jogo.time_jogo
        FROM ingresso, torcedor, jogo
        WHERE ingresso.idtorcedor = torcedor.idtorcedor
        AND ingresso.idjogo = jogo.idjogo
        ORDER BY ingresso.idingresso ASC;";

        $resultados = mysqli_query($conexao, $sql);

        if (mysqli_num_rows($resultados) == 0) {
            echo "Nenhum ingresso cadastrado.";
        }

        while ($linha = mysqli_fetch_array($resultados)) {
            $idingresso = $linha['idingresso'];

            $idtorcedor = $linha['idtorcedor'];
            $nome = $linha['nome'];
            $cpf = $linha['cpf'];
            $telefone = $linha['telefone'];

            $idjogo = $linha['idjogo'];
            $estadio = $linha['estadio'];
            $endereco = $linha['endereco'];
            $data_jogo = $linha['data_jogo'];
            $time_jogo = $linha['time_jogo'];

            echo "<div class='ingresso'>";

            echo "<div>";
            echo "Ingresso nº $idingresso - ";
            echo "$nome";
            echo "</div>";

            echo "CPF: $cpf <br>";
            echo "Telefone: $telefone <br>";

            //caixa do jogo
            echo "<div class='jogo'>";
            echo "Estádio: $estadio <br>";
            echo "Endereço: $endereco <br>";
            echo "Data: $data_jogo <br>";
            echo "Time: $time_jogo";
            echo "</div>";

            echo "</div>";
        }
        ?>
    </div>

    <br>
    <a href="index.php">VOLTAR</a>
</body>

</html>
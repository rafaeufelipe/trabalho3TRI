<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CADASTRE SEU JOGO</title>
</head>
<body>
<form action="salvar_jogo.php" METHOD="POST">
    ESTÁDIO
<input type="text" name="estadio"> <br><br>
    ENDEREÇO
<input type="text" name="endereco"> <br><br>
    DATA
<input type="date" name="data_jogo"> <br><br>
    TIME
<input type="checkbox" name="time_jogo">
<br>
<input type="radio" name="time_jogo" value="casa"> Casa
<br>
<input type="radio" name="time_jogo" value="fora"> Fora
<br><br>

<input type="submit" name="SALVAR"> <br><br>    

<a href="index.php">VOLTAR</a>

</form>
</body>
</html>
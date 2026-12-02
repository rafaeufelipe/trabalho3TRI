<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CADASTRE SE</title>
</head>
<body> 
    <form ACTION="salvar_torcedor.php" METHOD="POST" ENCTYPE="multipart/form-data">
    NOME
<input type="text" name="nome"> <br><br>
    CPF
<input type="text" name="cpf"> <br><br>
    TELEFONE
<input type="text" name="telefone"> <br><br>

  FOTO
<input type="file" name="foto"> <br><br>

SENHA
<input type="text" name="senha"> <br><br>

<input type="submit" name="SALVAR"> <br><br>    

<a href="home.php">VOLTAR</a>

</form>
</body>
</html>
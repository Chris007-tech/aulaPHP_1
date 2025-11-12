<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserir Usuário</title>
</head>

<body>
    <h1>Inserir Usuário</h1>
    <form action="inserirOk.php" method="post" enctype="multipart/form-data">
        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>
        </div>
        <br><br>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <br><br>
        <div>
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required>
        </div>
        <br><br>
        <div>
            <label for="imagem">Foto:</label>
            <input type="file" name="imagem" id="imagem" required>
        </div>
        <br><br>
        <div>
            <button type="submit">Inserir</button>
        </div>
    </form>
    <br><br>
</body>

</html>
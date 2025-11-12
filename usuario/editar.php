<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("location: ../site/login.php?");
    }
    include_once("../class/usuario.class.php");
    include_once("../class/usuarioDAO.class.php");
    $idusuario = $_GET['id'];
    $objUsuarioDAO = new UsuarioDAO();
    $retorno = $objUsuarioDAO->buscarPorId($idusuario);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
</head>

<body>
    <h1>Editar Usuário</h1>
    <form action="editarOk.php" method="post">
        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" value="<?=$retorno["nome"]?>" >
        </div>
        <br><br>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="<?=$retorno["email"]?>" >
        </div>
        <br><br>
        <div>
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" value="<?=$retorno["senha" ]?>" >
            <input type="hidden" name="id" value="<?=$retorno["id"]?>">
        </div>
        <br><br>
        <div>
            <button type="submit">Inserir</button>
        </div>
    </form>
    <br><br>
</body>

</html>
?>
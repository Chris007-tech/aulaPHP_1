<?php
    include_once("../class/usuarioDAO.class.php");
    $objUsuarioDAO = new UsuarioDAO();
    $retorno = $objUsuarioDAO->listar();
    if(isset($_GET['sucesso'])){
        if($_GET['sucesso'] == 'inserir'){
            echo "<h2>Usuário inserido com sucesso!</h2>";
        }
    }
?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Senha</th>
                <th colspan="2">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($retorno as $linha){
                    ?>
                    <tr>
                        <td><?=$linha['id']; ?></td>
                        <td><?=$linha['nome']; ?></td>
                        <td><?=$linha['email']; ?></td>
                        <td><?=$linha['senha']; ?></td>
                        <td><a href="editar.php?id=<?=$linha['id']; ?>">Editar</a></td>
                        <td><a href="excluir.php?id=<?=$linha['id']; ?>">Excluir</a></td>
                    </tr>
                    <?php
                }
            ?>
        </tbody>
    </table>

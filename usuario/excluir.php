<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("location: ../site/login.php?");
    }
    include_once("class/usuarioDAO.class.php");
    include_once("class/usuario.class.php");
    $idusuario = $_GET['id'];
    $objUsuarioDAO = new UsuarioDAO();
    $retorno = $objUsuarioDAO->excluir($idusuario);
    if($retorno == true){
        header("location: listar.php?sucesso=excluir");
    } else {
        echo "location: listar.php?erro=sim";
    }
?>
<?php
    include_once("../class/usuario.class.php");
    include_once("../class/usuarioDAO.class.php");
    //echo "<pre>";
   // print_r($_POST);
    $objUsuario = new usuario();
    $objUsuario->setUniversal('nome', $_POST['nome']);
    $objUsuario->setUniversal('email', $_POST['email']); 
    $objUsuario->setUniversal('senha', $_POST['senha']);

    $nomeImgem = $_FILES['imagem']['name'];
    $TempImg = $_FILES['imagem']['tmp_name'];
    $diretorio = "../img/".$nomeImg;
    if(move_uploaded_file($TempImg, $diretorio)){
        $objUsuario->setUniversal('imagem', $nomeImg);
    }
    else{
        $objUsuario->setUniversal('imagem', 'semfoto.png');
    }

    $objUsuarioDAO = new UsuarioDAO();
    if($objUsuarioDAO->inserir($objUsuario)){
        header("location: listar.php?sucesso=sim");
    } else {
        header("location: inserir.php?erro=sim");
    }

?>
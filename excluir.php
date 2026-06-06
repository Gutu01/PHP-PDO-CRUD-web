<?php
    require "conexao.php";
    $produto = new Produto();
    $produto->conectar("DigitalPaper", "localhost", "root", "");

    if(isset($_GET['id_produto']))
    {
        $id_produto = addslashes($_GET['id_produto']);

        $produto->excluirProduto($id_produto);
    }
    header("location:listar.php");
?>
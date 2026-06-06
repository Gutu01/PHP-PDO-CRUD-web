<?php

    require 'conexao.php';
    $produto = new Produto();
    $produto->conectar("DigitalPaper","localhost", "root", "");
    
    if(isset($_GET['id_produto']))
    {
        $id_update = addslashes($_GET['id_produto']);
        $dados = $produto->buscarDadosProduto($id_update);
    }        

    if(isset($_POST['preco']))
    {
        $preco = addslashes($_POST['preco']);
        $tipo = addslashes($_POST['tipo']);

        if(!empty($preco) && !empty($tipo))
        {
            $produto->atualizarDadosProduto($id_update, $preco, $tipo);

            header("location:listar.php");
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    
    <h2>Editar Usuário</h2>

    <form method="post">
        <input type="number" name="preco" step="0.01" min="0" placeholder="Insira o preço" value="<?php echo $dados['preco'] ?>">
        <input type="text" name="tipo" maxlength="50" placeholder="Insira o tipo" value="<?php echo $dados['tipo'] ?>">
        <input type="submit" value="Atualizar">
    </form>
</body>
</html>
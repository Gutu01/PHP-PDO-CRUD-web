<?php
    require 'conexao.php';
    $produto = new Produto();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    

    <h2>CADASTRO DE PRODUTO</h2>

    <form method="post">
        <input type="number" name="preco" step="0.01" min="0" placeholder="Insira o preço">
        <input type="text" name="tipo" maxlength="50" placeholder="Insira o tipo">
        <input type="submit" value="CADASTRAR">
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $preco = $_POST['preco'];
        $tipo = $_POST['tipo'];

        $produto->conectar("DigitalPaper","localhost","root","");
        $produto->cadastrarProduto($preco, $tipo);
        }
    ?>
</body>
</html>
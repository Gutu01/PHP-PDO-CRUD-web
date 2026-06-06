<?php 

    require 'conexao.php';
    $produto = new Produto();
    $produto->conectar("DigitalPaper","localhost","root","");

    $dados = $produto->buscarDados();
?>

<!DOCTYPE html>
<html lang="pt_br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar</title>
</head>
<body>
    
    <h2>Produtos Cadastardos</h2>

    <table border="1" cellpading="10">
        <thead>
            <tr>
                <th>Código</th>
                <th>Preço</th>
                <th>Tipo</th>
            </tr>
        </thead>
        <?php
            foreach($dados as $produto)
                {
        ?>
        <tbody>
            <tr>
                <td>
                    <?php echo $produto['id_produto'] ?>
                </td>
                <td>
                    <?php echo $produto['preco'] ?>
                </td>
                <td>
                    <?php echo $produto['tipo'] ?>
                </td>
                <td>
                    <a href="editar.php?id_produto=<?php echo $produto['id_produto']; ?>">Editar</a>
                    <a href="excluir.php?id_produto=<?php echo $produto['id_produto']; ?>">Excluir</a>
                </td>
            </tr>
        </tbody>
        <?php
                }
        ?>
    </table>
</body>
</html>
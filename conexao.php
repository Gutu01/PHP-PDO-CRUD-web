<?php

    Class Produto{

        private $pdo;

        public function conectar($nome, $host, $usuario, $senha)
        {
            global $pdo;

            $pdo = new PDO("mysql:dbname=".$nome, $usuario, $senha);
        }
        
        public function cadastrarProduto($preco, $tipo)
        {
            global $pdo;

            $produto = $pdo->prepare("INSERT INTO produto (preco, tipo) VALUES (:p, :t)");
            $produto->bindValue(":p", $preco);
            $produto->bindValue(":t", $tipo);
            $produto->execute();
        }

        Public function buscarDados()
        {
            $res = array();
            global $pdo;

            $sql = $pdo->prepare("SELECT * FROM produto");
            $sql->execute();

            $res = $sql->fetchAll(PDO::FETCH_ASSOC);

            return $res;
        }

        Public function atualizarDadosProduto($id_produto, $preco, $tipo)
        {
            global $pdo;
            $sql = $pdo->prepare("UPDATE produto SET preco = :p, tipo = :t WHERE id_produto = :id");
            $sql->bindValue(":p", $preco);
            $sql->bindValue(":t", $tipo);
            $sql->bindValue(":id", $id_produto);
            $sql->execute();
        }

        Public function buscarDadosProduto($id_produto)
        {
            $dadosProduto = array();
            global $pdo;

            $sql = $pdo->prepare("SELECT * FROM produto WHERE id_produto = :id");
            $sql->bindValue(":id", $id_produto);
            $sql->execute();

            $dadosProduto = $sql->fetch(PDO::FETCH_ASSOC);

            return $dadosProduto;
        }

        public function excluirProduto($id_produto)
        {
            global $pdo;
            $sql = $pdo->prepare("DELETE FROM produto WHERE id_produto = :id");
            $sql->bindValue(":id", $id_produto);
            $sql->execute();
        }
    }
?>
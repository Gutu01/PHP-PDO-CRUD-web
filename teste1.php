<?php

function conectar(){

    $local_serve = 'localhost';
    $usuario_serve = 'root';
    $senha_serve = '';
    $banco_de_dados = 'DigitalPaper';

    try{
        echo "foi";
        $pdo = new PDO("mysql:host=$local_serve;dbname=$banco_de_dados", $usuario_serve, $senha_serve);
        $pdo->exec("SET CHARACTER SET utf8");
    } catch (\Throwable $th){
        echo "não foi";
        return $th;
        die;
    }

    return $pdo;
}

?>
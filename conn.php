<?php
    try{
        $PDO = new PDO( 'mysql:host=localhost;dbname=funcionarios', 'root', '5959');
        $PDO->exec("SET CHARACTER SET utf8");
    }
    catch ( PDOException $e ){
        echo 'Erro ao conectar com o Banco de Dados' . $e->getMessage();
    }
?>
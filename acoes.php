<?php 

    include "conn.php";

    $nome = trim($_POST['nome'] ?? '');
    $social = trim($_POST['social'] ?? '');
    $nascimento = trim($_POST['nascimento'] ?? '');
    $municipio = trim($_POST['municipio'] ?? '');
    $banco = trim($_POST['banco'] ?? '');
    $acao = trim($_POST['acao'] ?? '');
    $id = trim($_POST['id'] ?? '');
    $setor = trim($_POST['setor'] ?? '');


    function salvarBanco($sqlData, $params, $msg){
        GLOBAL $PDO;
        try{
            $stmt = $PDO->prepare($sqlData);
            $stmt->execute($params);
            echo $msg;
            die();
        } catch (PDOException $erro) {
            echo "Erro: " . $erro->getMessage();
            die();
        }
    }


    switch($acao){

        case 'insert':
            if($nome === '' || $nascimento === '' || $municipio === '' || $banco === '' || $setor === '') {
                echo '2';
                exit;
            }
            $socialParam = ($social === '') ? null : $social;

            $sqlData = "INSERT INTO cadastro_funcionario (nome, nome_social, nascimento, municipio, banco, id_departamentos) VALUES (?, ?, ?, ?, ?, ?)";
            $params = [$nome, $socialParam, $nascimento, $municipio, $banco, $setor];
            salvarBanco($sqlData, $params, '1');
            break;

        case 'delete':
            if($id === '') {
                echo '0';
                exit;
            }
            $sqlData = "DELETE FROM cadastro_funcionario WHERE idcadastro_funcionario = ?";
            $params = [$id];
            salvarBanco($sqlData, $params, '3');
            break;
        case 'update':
            if($nome === '' || $nascimento === '' || $municipio === '' || $banco === '') {
                echo '2';
                exit;
            }
            $socialParam = ($social === '') ? null : $social;
            $sqlData = "UPDATE cadastro_funcionario SET nome = ?, nome_social = ?, nascimento = ?, municipio = ?, banco = ? WHERE idcadastro_funcionario = ?";
            $params = [$nome, $socialParam, $nascimento, $municipio, $banco, $id];
            salvarBanco($sqlData, $params, '4');
        break;

    }

?>
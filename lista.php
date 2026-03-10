<?php
include "conn.php";
$sql = "SELECT cadastro_funcionario.*, departamentos.nome AS nome_departamento 
        FROM cadastro_funcionario 
        JOIN departamentos ON cadastro_funcionario.id_departamentos = departamentos.id_departamentos";
$result = $PDO->query($sql);
?>

<div>
    <h1 class="text-center">Funcionários Cadastrados</h1>
    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th>Nome</th>
                <th>Nome Social</th>
                <th>Data de Nascimento</th>
                <th>Município</th>
                <th>Banco</th>
                <th>Setor</th>
                <th colspan="2">Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if ($result->rowCount() > 0) {
                while ($consulta = $result->fetch(PDO::FETCH_OBJ)) {
            ?>
                    <tr class="text-center">
                        <td><?= $consulta->nome ?></td>
                        <td><?= $consulta->nome_social ?></td>
                        <td><?= $consulta->nascimento  ?></td>
                        <td><?= $consulta->municipio  ?></td>
                        <td><?= $consulta->banco  ?></td>
                        <td><?= $consulta->nome_departamento ?></td>
                        <td><button type="button" class="btn btn-danger btn-acao" value="delete" data-id="<?= $consulta->idcadastro_funcionario ?>"><i class="bi bi-trash3-fill m-1"></i>Excluir</button></td>
                        <td><button type="button" class="btn btn-success btn-update" value="update" data-id="<?= $consulta->idcadastro_funcionario ?>"> <i class="bi bi-pencil-fill m-1"></i>Editar</button></td>
                    </tr>
                <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="6" class="text-center">Nenhum cartão cadastrado</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
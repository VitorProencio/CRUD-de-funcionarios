<?php
include "conn.php";
$sql = "SELECT id_departamentos, nome FROM departamentos";
$result = $PDO->query($sql);
?>

<div>
    <h1 class="text-center mb-4">Cadastro de Funcionário</h1>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form class="form-goup" id="formulario">
                <div>
                    <label class="form-label" for="nome">Nome do funcionário</label>
                    <input class="form-control" type="text" name="nome" id="nome">
                </div>
                <div>
                    <label class="form-label" for="social">Nome Social (se possuir)</label>
                    <input class="form-control" type="text" name="social" id="social">
                </div>
                <div>
                    <label class="form-label" for="nascimento">Data de nascimento</label>
                    <input class="form-control" type="date" name="nascimento" id="nascimento"  min="1900-01-01" max="2099-12-31">
                </div>
                <div>
                    <label class="form-label" for="municipio">Município de nascimento</label>
                    <input class="form-control" type="text" name="municipio" id="municipio">
                </div>
                <div>
                    <label class="form-label" for="banco">Banco para recebimentos</label>
                    <select name="banco" id="banco" class="form-select">
                        <option value="">Selecione uma das opções</option>
                        <option value="Itaú">Itaú</option>
                        <option value="Santander">Santander</option>
                        <option value="Bradesco">Bradesco</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="setor">Setor</label>
                    <select name="setor" id="setor" class="form-select">
                        <option value="">Selecione um setor</option>
                        <?php if ($result->rowCount() > 0): ?>
                            <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?= $row['id_departamentos'] ?>"><?= $row['nome'] ?></option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="p-4 d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary btn-acao" value="insert">Salvar</button>
                    <input type="hidden" name="id" id="id-funcionario" value="">
                </div>
            </form>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <h2 class="text-center p-5" style="color:#08bba9;"> <i class="bi bi-people-fill"></i> Dados do novo funcionário</h2>
                <div class="d-flex justify-content-center p-">
                    <h4 id="nome-funcionario" class="text-muted">NOME DO FUNCIONÁRIO</h4>
                </div>
                <div class="d-flex justify-content-center p-1">
                    <h4 id="nome-social" class="text-muted">NOME SOCIAL</h4>
                </div>
                <div class="d-flex justify-content-center p-1">
                    <h4 id="data-nascimento" class="text-muted">00/00/0000</h4>
                </div>
                <div class="d-flex justify-content-center p-1">
                    <h4 id="municipio-nascimento" class="text-muted">MUNICÍPIO</h4>
                </div>
                <div class="d-flex justify-content-center p-1">
                    <h4 id="banco-recebimento" class="text-muted">BANCO</h4>
                </div>
                <div class="d-flex justify-content-center p-1">
                    <h4 id="setor-funcionario" class="text-muted">SETOR</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
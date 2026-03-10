<!DOCTYPE html>
<html lang="pt-br" class="h-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funcionários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</head>

<body class="h-100 d-flex flex-column" style="background-color: #fffbe6;">
    <header class="w-100">
        <?php include 'cabecalho.php'; ?>
    </header>
    <main class="flex-grow-1 p-5">
        <div class="container">
            <h2 class="text-center p-5" style="color: #08bba9;">Funcionários</h2>
            <div class="row justify-content-center g-5">
                <div class="col-md-6 d-flex justify-content-center">
                    <div class="card" style="width: 20rem; height: 21rem;">
                        <img src="./imagens/cadastro_funcionarios.png" class="card-img-top" alt="">
                        <h5 class="text-center p-2" style="color: #08bba9;">Cadastre um novo funcionário</h3>
                            <div class=" d-flex justify-content-center">
                                <a href="#" id="cadastrar_funcionario" class="btn btn-primary" style="width: 10rem;">Novo Funcionário</a>
                            </div>
                    </div>
                </div>

                <div class="col-md-6 d-flex justify-content-center">
                    <div class="card" style="width: 20rem; height: 21rem;">
                        <img src="./imagens/quadro_funcionarios.png" class="card-img-top" alt="" style="height: 11rem;">
                        <h5 class="text-center p-2" style="color: #08bba9;"> Verifique um funcionário</h3>
                            <div class=" d-flex justify-content-center">
                                <a href="#" id="ver-funcionario" class="btn btn-primary" style="width: 10rem;">Quadro de Funcionários</a>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row d-flex justify-content-center mt-4">
                <div class="col-md-12 bg-light p-3 rounded-3 div-conteudo d-none">

                </div>
            </div>
        </div>
    </main>

    <footer class="mt-auto">
        <?php include 'rodape.php'; ?>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="index.js"></script>
    <script src="form.js"></script>
</body>

</html>
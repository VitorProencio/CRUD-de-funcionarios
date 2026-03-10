$(document).ready(function () {

    $(document).on("input", "#nome", function () {
        $("#nome-funcionario").text($(this).val());
    });
    $(document).on("input", "#social", function () {
        $("#nome-social").text($(this).val());
    });
    $(document).on("change", "#nascimento", function () {
        $("#data-nascimento").text($(this).val());
    });
    $(document).on("input", "#municipio", function () {
        $("#municipio-nascimento").text($(this).val());
    });
    $(document).on("input", "#banco", function () {
        $("#banco-recebimento").text($(this).val());
    });
    $(document).on("change", "#setor", function () {
        $("#setor-funcionario").text($(this).find("option:selected").text());
    });


    $(document).on("click", ".btn-acao", function (e) {
        e.preventDefault();

        var acao = $(this).val();
        var id = $(this).data('id') || $("#id-funcionario").val();

        if (acao === 'delete') {
            if (!confirm("Deseja excluir os dados deste funcionário?")) return;
        }
        if (acao === 'update') {
            if (!confirm("Tem certeza que deseja atualizar os dados deste funcionário?")) return;
        }
        salvarFuncionario(acao, id);

    });

    $(document).on("click", ".btn-update", function (e) {
        e.preventDefault();

        var id = $(this).data("id");
        var tr = $(this).closest("tr").find("td");

        $(".div-conteudo").load("form.php", function () {
            $("#id-funcionario").val(id);
            $("#nome").val(tr.eq(0).text());
            $("#social").val(tr.eq(1).text());
            $("#nascimento").val(tr.eq(2).text());
            $("#municipio").val(tr.eq(3).text());
            $("#banco").val(tr.eq(4).text());
            $("#formulario .btn-acao").val("update");
        });
    });





    var salvarFuncionario = function (acao, id = '') {
        var dados = new FormData();

        let nome = $("#nome").val();
        let social = $("#social").val();
        let nascimento = $("#nascimento").val();
        let municipio = $("#municipio").val();
        let banco = $("#banco").val();
        let setor = $("#setor").val();

        dados.append('nome', nome);
        dados.append('social', social);
        dados.append('nascimento', nascimento);
        dados.append('municipio', municipio);
        dados.append('banco', banco);
        dados.append('acao', acao);
        dados.append('id', id);
        dados.append('setor', setor);

        $.ajax({
            type: 'POST',
            url: 'acoes.php',
            data: dados,
            cache: false,
            contentType: false,
            processData: false,
            success: function (data) {
                console.log(data);
                switch (data) {
                    case '0':
                        alert('Ocorreu algum erro ao processar os dados, por favor tente novamente! (Erro: 0)')
                        break;
                    case '1':
                        alert('Funcionário cadastrado com sucesso!');
                        $(".div-conteudo").empty();
                        $(".div-conteudo").load("lista.php");
                        break;
                    case '2':
                        alert('Com exceção do "nome social", todos os outros campos devem ser preenchidos!');
                        break;
                    case '3':
                        alert('Funcionário excluído com sucesso!');
                        $(".div-conteudo").empty();
                        $(".div-conteudo").load("lista.php");
                        break;
                    case '4':
                        alert('Os dados do funcionário foram atualizados!');
                        $(".div-conteudo").empty();
                        $(".div-conteudo").load("lista.php");
                        break;
                    default:
                        alert("Resposta inesperada!");
                        break;
                }
            },
            error: function (data) {
                alert('Erro desconhecido! Verifique com o adm do sistema. (Erro: ' + data + ')');
            }
        });
    };
});
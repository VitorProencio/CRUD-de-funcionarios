$(document).ready(function() {

    $("#cadastrar_funcionario").click(function(){
        $(".div-conteudo").empty();
        $(".div-conteudo").removeClass("d-none");
        $(".div-conteudo").load("form.php");    
    });

    $("#ver-funcionario").click(function(){

        $(".div-conteudo").empty();
        $(".div-conteudo").removeClass("d-none");
        $(".div-conteudo").load("lista.php");
    });
});
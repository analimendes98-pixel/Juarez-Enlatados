<?php
if(!isset($_SESSION))
{
    session_start();
}
if (!isset($_SESSION["nome"])) $_SESSION["nome"] = "";
if (!isset($_SESSION["cep"])) $_SESSION["cep"] = "";
if (!isset($_SESSION["logradouro"])) $_SESSION["logradouro"] = "";
if (!isset($_SESSION["numero"])) $_SESSION["numero"] = "";
if (!isset($_SESSION["bairro"])) $_SESSION["bairro"] = "";
if (!isset($_SESSION["cidade"])) $_SESSION["cidade"] = "";
if (!isset($_SESSION["estado"])) $_SESSION["estado"] = "";

// vai ver se o usuário clicou em "buscar endereco"
if(isset($_POST["btnBuscar"]))
{
    // CORREÇÃO: Entra na pasta "model" antes de chamar o arquivo
    require_once dirname(__DIR__) . "/model/TrabalheModel.php";
    $model = new TrabalheModel();
    
    $endereco = $model->get_endereco($_POST["txtCEP"]);
    
    $_SESSION["nome"] = $_POST["txtNome"];
    $_SESSION["cep"] = $_POST["txtCEP"];
    $_SESSION["logradouro"] = (string)$endereco->logradouro;
    $_SESSION["numero"] = $_POST["txtNumero"];
    $_SESSION["bairro"] = (string)$endereco->bairro;
    $_SESSION["cidade"] = (string)$endereco->localidade;
    $_SESSION["estado"] = (string)$endereco->uf;
}

// ver se o usuário clicou em "Cadastrar" para finalizar o envio
if(isset($_POST["btnCadastrar"]))
{
    // CORREÇÃO: Entra na pasta "model" aqui também
    require_once dirname(__DIR__) . "/model/TrabalheModel.php";
    $model = new TrabalheModel();
    
    $sucesso = $model->salvarCandidatura($_POST);
    
    if($sucesso)
    {
        // limpa as sessões após o cadastro com sucesso
        $_SESSION["nome"] = "";
        $_SESSION["cep"] = "";
        $_SESSION["logradouro"] = "";
        $_SESSION["numero"] = "";
        $_SESSION["bairro"] = "";
        $_SESSION["cidade"] = "";
        $_SESSION["estado"] = "";
        
        echo "<script>alert('Candidatura enviada com sucesso!');</script>";
    }
    else
    {
        echo "<script>alert('Erro ao enviar. Preencha todos os campos obrigatórios.');</script>";
    }
}

// Carrega a View subindo para JUAREZ e entrando em view
require_once dirname(__DIR__) . "/view/trabalheview.php";
?>
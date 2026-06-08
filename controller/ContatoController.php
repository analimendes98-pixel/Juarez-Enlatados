<?php
if(!isset($_SESSION))
{
    session_start();
}

// para iniciar as variáveis de sessão vazias se elas não existirem
if (!isset($_SESSION["nome"])) $_SESSION["nome"] = "";
if (!isset($_SESSION["cep"])) $_SESSION["cep"] = "";
if (!isset($_SESSION["logradouro"])) $_SESSION["logradouro"] = "";
if (!isset($_SESSION["numero"])) $_SESSION["numero"] = "";
if (!isset($_SESSION["bairro"])) $_SESSION["bairro"] = "";
if (!isset($_SESSION["cidade"])) $_SESSION["cidade"] = "";
if (!isset($_SESSION["estado"])) $_SESSION["estado"] = "";
if (!isset($_SESSION["mensagem"])) $_SESSION["mensagem"] = "";

// para quando o usuario clica em "Buscar Endereço"
if(isset($_POST["btnBuscar"]))
{
    // Ajustado para entrar na pasta model com segurança
    require_once dirname(__DIR__) . "/model/ContatoModel.php";
    $model = new ContatoModel();
    
    $endereco = $model->get_endereco($_POST["txtCEP"]);
    
    $_SESSION["nome"] = $_POST["txtNome"];
    $_SESSION["cep"] = $_POST["txtCEP"];
    $_SESSION["logradouro"] = (string)$endereco->logradouro;
    $_SESSION["numero"] = $_POST["txtNumero"];
    $_SESSION["bairro"] = (string)$endereco->bairro;
    $_SESSION["cidade"] = (string)$endereco->localidade;
    $_SESSION["estado"] = (string)$endereco->uf;
    $_SESSION["mensagem"] = $_POST["txtMensagem"];
}

// para quando o usuario clica em "Enviar Mensagem"
if(isset($_POST["btnCadastrar"]))
{
    // Ajustado para entrar na pasta model aqui também
    require_once dirname(__DIR__) . "/model/ContatoModel.php";
    $model = new ContatoModel();
    
    $sucesso = $model->salvarContato($_POST);
    
    if($sucesso)
    {
        // vai limpa todos os campos da sessão após o sucesso
        $_SESSION["nome"] = "";
        $_SESSION["cep"] = "";
        $_SESSION["logradouro"] = "";
        $_SESSION["numero"] = "";
        $_SESSION["bairro"] = "";
        $_SESSION["cidade"] = "";
        $_SESSION["estado"] = "";
        $_SESSION["mensagem"] = "";
        
        echo "<script>alert('Mensagem de contato enviada com sucesso!');</script>";
    }
    else
    {
        echo "<script>alert('Erro ao enviar. Certifique-se de preencher os campos obrigatórios.');</script>";
    }
}

// Carrega a View de contato na pasta certa (contatoview.php)
require_once dirname(__DIR__) . "/view/contatoview.php";
?>
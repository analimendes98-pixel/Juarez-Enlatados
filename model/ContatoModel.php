<?php
// ContatoModel.php - Camada do Modelo (Regras de Negócio e Infraestrutura)

class ContatoModel {

    function get_endereco($cep) {
        $cep = preg_replace("/[^0-9]/", "", $cep);
        $url = "http://viacep.com.br/ws/$cep/xml/";
        $xml = simplexml_load_file($url);
        return $xml;
    }
      
    public function salvarContato($postData) {
        $nome       = htmlspecialchars(trim($postData['txtNome'] ?? ''));
        $cep        = preg_replace("/[^0-9]/", "", $postData['txtCEP'] ?? '');
        $logradouro = htmlspecialchars(trim($postData['txtLogradouro'] ?? ''));
        $numero     = htmlspecialchars(trim($postData['txtNumero'] ?? ''));
        $bairro     = htmlspecialchars(trim($postData['txtBairro'] ?? ''));
        $cidade     = htmlspecialchars(trim($postData['txtCidade'] ?? ''));
        $estado     = htmlspecialchars(trim($postData['txtEstado'] ?? ''));
        $mensagem   = htmlspecialchars(trim($postData['txtMensagem'] ?? ''));

        if (empty($nome) || empty($cep) || empty($numero) || empty($mensagem)) {
            return false; 
        }
        
        return true;
    }
}
<?php
class TrabalheModel {

    function get_endereco($cep) {
        // CEP
        $cep = preg_replace("/[^0-9]/", "", $cep);
        $url = "http://viacep.com.br/ws/$cep/xml/";
        $xml = simplexml_load_file($url);
        return $xml;
    }
      
    public function salvarCandidatura($postData) {
        $nome       = htmlspecialchars(trim($postData['txtNome'] ?? ''));
        $cep        = preg_replace("/[^0-9]/", "", $postData['txtCEP'] ?? '');
        $logradouro = htmlspecialchars(trim($postData['txtLogradouro'] ?? ''));
        $numero     = htmlspecialchars(trim($postData['txtNumero'] ?? ''));
        $bairro     = htmlspecialchars(trim($postData['txtBairro'] ?? ''));
        $cidade     = htmlspecialchars(trim($postData['txtCidade'] ?? ''));
        $estado     = htmlspecialchars(trim($postData['txtEstado'] ?? ''));

        if (empty($nome) || empty($cep) || empty($numero)) {
            return false; 
        }
        
        return true;
    }
}
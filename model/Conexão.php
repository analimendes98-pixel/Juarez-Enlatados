<?php

$host = "localhost";
$banco = "JUAREZ";
$usuario = "root";
$senha = "33024071.Ana";

try {
    $conexao = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $erro) {
    echo "Erro na conexão: " . $erro->getMessage();
    exit;
}

?>
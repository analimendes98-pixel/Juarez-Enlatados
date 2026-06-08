<?php

if(!isset($_SESSION))
{
session_start();
}

require_once "HomeModel.php";
$model = new HomeModel();

$dadosHistoria = $model->getDadosHistoria();
$dadosDiretor = $model->getDadosDiretor();

if(isset($_GET['query']) && !empty(trim($_GET['query'])))
{
$termoBusca = htmlspecialchars(trim($_GET['query']));
}

// varrega a Home
require_once "home.view.php";
?>
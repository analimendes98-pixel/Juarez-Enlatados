<!DOCTYPE html>
<html lang="pt-BR" style="scroll-behavior: smooth;">
<head>
    <title>Trabalhe Conosco - Juarez Enlatados</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <style>
        body,h1,h2,h3,h4,h5,h6 {font-family: "Lato", sans-serif}
        .w3-bar,h1,button {font-family: "Montserrat", sans-serif}

        /* Navbar */
        .nav-container-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #004B11;
            padding: 0 16px;
            flex-wrap: nowrap;
        }

        .nav-links-cluster {
            display: flex;
            align-items: center;
            flex-grow: 1;
        }

        .nav-links-cluster a, .login-btn-container a {
            font-weight: bold;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: white;
            text-decoration: none;
            padding: 14px 16px;
            display: inline-block;
            transition: background 0.2s, color 0.2s;
        }

        .nav-links-cluster a:hover, .login-btn-container a:hover {
            background-color: white !important;
            color: #004B11 !important;
        }

        /* caixa de pesquisa */
        .search-navbar-box {
            display: flex;
            align-items: center;
            position: relative;
            width: 280px;
            margin: 0 16px;
        }

        .search-navbar-input {
            width: 100%;
            background-color: #006617;
            border: none;
            color: white;
            padding: 8px 40px 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
        }

        .search-navbar-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-navbar-icon {
            position: absolute;
            right: 15px;
            color: rgba(255, 255, 255, 0.9);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            font-size: 15px;
        }

        /* Cores customizadas da marca */
        .btn-buscar-juarez {
            background-color: #004B11 !important;
            color: white !important;
        }
        .btn-buscar-juarez:hover {
            background-color: #006617 !important;
        }
        .btn-cadastrar-juarez {
            background-color: #004B11 !important;
            color: white !important;
            font-weight: bold;
        }
        .btn-cadastrar-juarez:hover {
            background-color: #006617 !important;
        }

        /* Ajuste de scroll */
        [id] {
            scroll-margin-top: 55px;
        }

        /* Responsividade */
        @media (max-width: 850px) {
            .nav-container-flex {
                flex-wrap: wrap;
                padding: 0;
            }
            .nav-links-cluster, .login-btn-container, .search-navbar-box {
                display: none;
            }
            .mobile-menu-trigger {
                display: block !important;
                width: 100%;
                text-align: right;
            }
        }
    </style>
</head>
<body>

<div class="w3-top">
  <div class="nav-container-flex w3-bar">
    <a class="w3-bar-item w3-button w3-right w3-hide-large w3-hide-medium w3-large w3-hover-white mobile-menu-trigger" href="javascript:void(0)" onclick="myFunction()" title="Menu" style="color: white; display: none; padding: 14px 16px;"><i class="fa fa-bars"></i></a>
    
    <div class="nav-links-cluster">
      <a href="http://localhost:8000/view/homeview.php">Home</a>
      <a href="http://localhost:8000/view/homeview.php#historia">Nossa História</a>    
      <a href="http://localhost:8000/view/receitaview.php">Receitinhas</a>
      <a href="http://localhost:8000/view/contatoview.php">Contato</a>
      <a href="http://localhost:8000/view/trabalheview.php" class="w3-light-grey w3-text-dark-grey" style="color: #004B11 !important;">Trabalhe Conosco</a>
    </div>

    <form action="http://localhost:8000/view/buscaview.php" method="GET" class="search-navbar-box">
      <input type="text" name="query" placeholder="Buscar no site..." class="search-navbar-input">
      <button type="submit" class="search-navbar-icon"><i class="fa fa-search"></i></button>
    </form>

    <div class="login-btn-container">
      <a href="http://localhost:8000/view/loginview.php" style="color: #FFD700 !important;"><i class="fa fa-user"></i> Login</a>
    </div>
  </div>
  
  <div id="navDemo" class="w3-bar-block w3-white w3-hide w3-hide-large w3-hide-medium w3-large">
    <div class="w3-padding" style="background-color: #004B11;">
      <form action="http://localhost:8000/view/buscaview.php" method="GET" style="position: relative; width: 100%;">
        <input type="text" name="query" placeholder="Buscar no site..." class="search-navbar-input" style="background-color: #006617; width: 100%;">
        <button type="submit" class="search-navbar-icon" style="right: 15px; top: 10px;"><i class="fa fa-search"></i></button>
      </form>
    </div>
    <a href="http://localhost:8000/view/homeview.php" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Home</a>
    <a href="http://localhost:8000/view/homeview.php#historia" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Nossa História</a>
    <a href="http://localhost:8000/view/receitaview.php" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Receitinhas</a>
    <a href="http://localhost:8000/view/contatoview.php" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Contato</a>
    <a href="http://localhost:8000/view/trabalheview.php" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Trabalhe Conosco</a>
    <a href="http://localhost:8000/view/loginview.php" class="w3-bar-item w3-button w3-padding-large" style="font-weight: bold; color: #004B11;"><i class="fa fa-user"></i> Login</a>
  </div>
</div> 

<header id="trabalhe-conosco" class="w3-center" style="padding-top: 49px; margin: 0; line-height: 0;">
</header>

<div class="w3-container w3-padding-64 w3-center">
  <div class="w3-content" style="max-width:700px">
    <h1>Faça Parte da Nossa Família</h1>
    <h5 class="w3-padding-16" style="font-weight: bold; color: #004B11;">Buscamos talentos que valorizam a tradição, a qualidade e o carinho com o que vem da terra.</h5>
    <p class="w3-text-grey" style="line-height: 1.8;">
      Desde 1924, construímos uma história baseada no respeito mútuo e na dedicação ao consumidor. Se você quer atuar em um ambiente dinâmico, que une tecnologia moderna aos valores artesanais deixados pelo Seu Juarez e Dona Celeste, preencha o formulário abaixo com seus dados e endereço para contato!
    </p>
  </div>
</div>

<div class="w3-container w3-padding-32 w3-light-grey w3-center">
  <div class="w3-content" style="max-width:600px">
    
    <form action="http://localhost:8000/controller/TrabalheController.php" method="post" class="w3-container w3-card-4 w3-white w3-text-grey w3-margin-bottom w3-padding-32" style="border-radius: 8px; text-align: left;">
      <h2 class="w3-center" style="color: #004B11; font-weight: bold; margin-bottom: 24px;">Cadastro de Currículos</h2>
       
      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11;">
          <i class="w3-xxlarge fa fa-user"></i>
        </div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtNome" type="text" placeholder="Nome Completo" value="<?php echo $_SESSION["nome"] ?? '' ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11;">
          <i class="w3-xxlarge far fa-envelope-open"></i>
        </div>
        <div class="w3-col" style="width:55%;">
          <input class="w3-input w3-border w3-round-large" name="txtCEP" type="text" placeholder="Ex: 11111000 (apenas números)" value="<?php echo $_SESSION["cep"] ?? '' ?>">
        </div>
        <div class="w3-rest">
          <button name="btnBuscar" type="submit" class="w3-button w3-round-large w3-right btn-buscar-juarez" style="width: 90%;">Buscar Endereço</button>
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11;">
          <i class="w3-xxlarge fas fa-home"></i>
        </div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtLogradouro" type="text" placeholder="Rua, Avenida e etc." value="<?php echo $_SESSION["logradouro"] ?? '' ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11; text-align: center; font-weight: bold; font-size: 20px; padding-top: 4px;">
          <span>Nº</span>
        </div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtNumero" type="text" placeholder="Número ex (1111)" value="<?php echo $_SESSION["numero"] ?? '' ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11;">
          <i class="w3-xxlarge fas fa-home"></i>
        </div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtBairro" type="text" placeholder="Bairro." value="<?php echo $_SESSION["bairro"] ?? '' ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11;">
          <i class="w3-xxlarge fas fa-map-marked"></i>
        </div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtCidade" type="text" placeholder="Cidade." value="<?php echo $_SESSION["cidade"] ?? '' ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%; color: #004B11;">
          <i class="w3-xxlarge fas fa-map-marked-alt"></i>
        </div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtEstado" type="text" placeholder="Estado." value="<?php echo $_SESSION["estado"] ?? '' ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-center">
          <button name="btnCadastrar" type="submit" class="w3-button w3-block w3-margin-top w3-round-large btn-cadastrar-juarez" style="width: 100%;">Cadastrar Candidatura</button>
        </div>
      </div>
    </form>
    
  </div>
</div>

<div class="w3-container w3-center w3-padding-64" style="background-color: #004B11;">
    <h1 class="w3-margin w3-xlarge w3-text-white" style="font-weight: bold;">Lema do dia: Comer bem faz bem</h1>
</div>

<footer class="w3-container w3-padding-64 w3-center w3-opacity">  
  <div class="w3-xlarge w3-padding-32">
    <i class="fa fa-facebook-official w3-hover-opacity"></i>
    <i class="fa fa-instagram w3-hover-opacity"></i>
    <i class="fa fa-snapchat w3-hover-opacity"></i>
    <i class="fa fa-pinterest-p w3-hover-opacity"></i>
    <i class="fa fa-twitter w3-hover-opacity"></i>
    <i class="fa fa-linkedin w3-hover-opacity"></i>
  </div>
  <p>Powered by <a href="https://www.w3schools.com/w3css/default.asp" target="_blank">w3.css</a></p>
</footer>

<script>
function myFunction() {
  var x = document.getElementById("navDemo");
  if (x.className.indexOf("w3-show") == -1) {
    x.className += " w3-show";
  } else { 
    x.className = x.className.replace(" w3-show", "");
  }
}
</script>

</body>
</html>
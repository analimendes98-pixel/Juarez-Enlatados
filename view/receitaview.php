<!DOCTYPE html>
<html lang="pt-BR" style="scroll-behavior: smooth;">
<head>
<title>Receitinhas - Juarez Enlatados</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body,h1,h2,h3,h4,h5,h6 {font-family: "Lato", sans-serif}
.w3-bar,h1,button {font-family: "Montserrat", sans-serif}

/* sombrado */
.foto-produto {
  max-width: 100%;
  height: auto;
  filter: drop-shadow(0px 8px 12px rgba(0,0,0,0.25));
}

/*  Navbar */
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

/* lista de ingredientes e receitas */
.lista-ingredientes {
  list-style-type: none;
  padding: 0;
}

.lista-ingredientes li {
  padding: 8px 0;
  border-bottom: 1px dashed #ddd;
}

.lista-ingredientes i {
  color: #004B11;
  margin-right: 10px;
}

[id] {
  scroll-margin-top: 55px;
}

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
  <a href="http://localhost:8000/view/receitaview.php" class="w3-light-grey w3-text-dark-grey" style="color: #004B11 !important;">Receitinhas</a>
  <a href="http://localhost:8000/view/contatoview.php">Contato</a>
  <a href="http://localhost:8000/view/trabalheview.php">Trabalhe Conosco</a>
</div>
    <div class="search-navbar-box">
      <input type="text" placeholder="Buscar receita..." class="search-navbar-input">
      <button class="search-navbar-icon"><i class="fa fa-search"></i></button>
    </div>

    <div class="login-btn-container">
      <a href="#" style="color: #FFD700 !important;"><i class="fa fa-user"></i> Login</a>
    </div>
  </div>
  
  <div id="navDemo" class="w3-bar-block w3-white w3-hide w3-hide-large w3-hide-medium w3-large">
    <div class="w3-padding" style="background-color: #004B11;">
      <div style="position: relative; width: 100%;">
        <input type="text" placeholder="Buscar receita..." class="search-navbar-input" style="background-color: #006617; width: 100%;">
        <button class="search-navbar-icon" style="right: 15px; top: 10px;"><i class="fa fa-search"></i></button>
      </div>
    </div>
    <a href="index.html#inicio" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Home</a>
    <a href="index.html#historia" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Nossa História</a>
    <a href="#receitas" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Receitinhas</a>
    <a href="#" class="w3-bar-item w3-button w3-padding-large">Contato</a>
    <a href="#" class="w3-bar-item w3-button w3-padding-large">Trabalhe Conosco</a>
    <a href="#" class="w3-bar-item w3-button w3-padding-large" style="font-weight: bold; color: #004B11;"><i class="fa fa-user"></i> Login</a>
  </div>
</div> 

<header id="receitas" class="w3-center" style="padding-top: 49px; margin: 0; line-height: 0;">
</header>

<div class="w3-row-padding w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-twothird" style="padding-right: 24px;">
      <h1>Espaguete Tradicional ao Molho Caseiro</h1>
      <h5 class="w3-padding-16" style="font-weight: bold; color: #004B11;">A união perfeita da praticidade dos nossos enlatados com o aconchego de uma masa quentinha.</h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        Nada diz mais "comida de verdade" do que um belo prato de macarrão com molho de tomate encorpado. Esta receita foi pensada para extrair o máximo de sabor utilizando o nosso purê de tomate tradicional, trazendo o aroma da cozinha da Dona Celeste direto para a sua mesa em poucos minutos.
      </p>
    </div>

    <div class="w3-third w3-center">
      <img src="IMG/receita/7.png" alt="Espaguete ao Molho de Tomate" class="foto-produto" style="width: 100%; max-width: 360px; margin: 20px auto; border-radius: 8px;">
    </div>

  </div>
</div>

<div class="w3-row-padding w3-light-grey w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: flex-start; flex-wrap: wrap;">
    
    <div class="w3-third w3-center">
      <img src="IMG/receita/1.png" alt="Molho de Tomate Juarez" class="foto-produto" style="width: 95%; max-width: 340px; margin: 20px auto; border-radius: 8px;">
    </div>

    <div class="w3-twothird" style="padding-left: 24px;">
      <h2>Ingredientes Necessários</h2>
      <div class="w3-padding-16">
        <ul class="lista-ingredientes w3-text-grey" style="font-size: 16px;">
          <li><i class="fa fa-check"></i> 500g de Espaguete (ou a massa de sua preferência)</li>
          <li><i class="fa fa-check"></i> 1 lata de Extrato ou Purê de Tomate Juarez</li>
          <li><i class="fa fa-check"></i> 2 colheres de sopa de Azeite de Oliva</li>
          <li><i class="fa fa-check"></i> 3 dentes de Alho picados finamente</li>
          <li><i class="fa fa-check"></i> Tomates maduros ou cereja a gosto (opcional)</li>
          <li><i class="fa fa-check"></i> Folhas de Manjericão fresco para finalizar</li>
          <li><i class="fa fa-check"></i> Sal e pimenta-do-reino a gosto</li>
        </ul>
      </div>
    </div>

  </div>
</div>

<div class="w3-row-padding w3-padding-64 w3-container">
  <div class="w3-content">
    <h2 class="w3-center" style="margin-bottom: 40px;">Modo de Preparo</h2>
    
    <div class="w3-row-padding">
      <div class="w3-third w3-margin-bottom">
        <div class="w3-card-4 w3-white" style="border-radius: 8px; overflow: hidden;">
          <img src="IMG/receita/3.png" alt="Preparando o molho" style="width:100%">
          <div class="w3-container w3-padding-16">
            <h4 style="font-weight: bold; color: #004B11;">1. Apure o Molho</h4>
            <p class="w3-text-grey" style="font-size: 14px; line-height: 1.6;">Em uma panela, aqueça o azeite e doure o alho. Adicione o Purê de Tomate Juarez, tempere com sal e pimenta e deixe cozinhar em fogo baixo até encorpar.</p>
          </div>
        </div>
      </div>

      <div class="w3-third w3-margin-bottom">
        <div class="w3-card-4 w3-white" style="border-radius: 8px; overflow: hidden;">
          <img src="IMG/receita/5.png" alt="Cozinhando a massa" style="width:100%">
          <div class="w3-container w3-padding-16">
            <h4 style="font-weight: bold; color: #004B11;">2. Cozinhe a Massa</h4>
            <p class="w3-text-grey" style="font-size: 14px; line-height: 1.6;">Ferva água abundante com sal e adicione o espaguete. Cozinhe até ficar no ponto <em>al dente</em>. Lembre-se de reservar uma concha da água antes de escorrer!</p>
          </div>
        </div>
      </div>

      <div class="w3-third w3-margin-bottom">
        <div class="w3-card-4 w3-white" style="border-radius: 8px; overflow: hidden;">
          <img src="IMG/receita/6.png" alt="Misturando tudo" style="width:100%">
          <div class="w3-container w3-padding-16">
            <h4 style="font-weight: bold; color: #004B11;">3. Junte Tudo e Sirva</h4>
            <p class="w3-text-grey" style="font-size: 14px; line-height: 1.6;">Adicione a massa diretamente na panela do molho. Envolva bem os fios com a ajuda de um pegador. Decore com folhas frescas de manjericão e sirva imediatamente.</p>
          </div>
        </div>
      </div>
    </div>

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
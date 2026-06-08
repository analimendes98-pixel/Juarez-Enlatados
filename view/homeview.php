<!DOCTYPE html>
<html lang="pt-BR" style="scroll-behavior: smooth;">
<head>
<title>Juarez Enlatados</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body,h1,h2,h3,h4,h5,h6 {font-family: "Lato", sans-serif}
.w3-bar,h1,button {font-family: "Montserrat", sans-serif}
.fa-coffee {font-size:200px}

/* Banner da Juarez */
.banner-juarez {
  width: 100vw; 
  max-width: 100%;
  height: auto; 
  display: block;
}

/* foto */
.foto-produto {
  max-width: 100%;
  height: auto;
  /* sombra */
  filter: drop-shadow(0px 8px 12px rgba(0,0,0,0.25));
}

/* navbar */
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

.nav-links-cluster a, .login-btn-container a, .search-navbar-box button {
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

/* barra de pesquisa */
.search-navbar-box {
  display: flex;
  align-items: center;
  position: relative;
  width: 280px;
  margin: 0 16px;
}

.search-navbar-input {
  width: 100%;
  background-color: #006617; /* cor da barra de pesquisa */
  border: none;
  color: white;
  padding: 8px 40px 8px 20px; /* lupa na direita */
  border-radius: 25px; /* ditando o formato da barra de pesquisa */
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

/* deixando a barra fixa, pra não sobrepor o conteúdo */
[id] {
  scroll-margin-top: 55px;
}

/* para telas menores e celular ou tablet */
@media (max-width: 850px) {
  .nav-container-flex {
    flex-wrap: wrap;
    padding: 0;
  }
  .nav-links-cluster, .login-btn-container, .search-navbar-box {
    display: none; /* Esconde do topo e joga para o menu hambúrguer */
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
  <a href="http://localhost:8000/view/homeview.php" class="w3-light-grey w3-text-dark-grey" style="color: #004B11 !important;">Home</a>
  <a href="http://localhost:8000/view/homeview.php#historia">Nossa História</a>    
  <a href="http://localhost:8000/view/receitaview.php">Receitinhas</a>
  <a href="http://localhost:8000/view/contatoview.php">Contato</a>
  <a href="http://localhost:8000/view/trabalheview.php">Trabalhe Conosco</a>
</div>

    <form action="index.php" method="GET" class="search-navbar-box">
      <input type="hidden" name="route" value="buscar">
      <input type="text" name="query" placeholder="Buscar" class="search-navbar-input" value="<?= isset($_GET['query']) ? htmlspecialchars($_GET['query']) : '' ?>">
      <button type="submit" class="search-navbar-icon"><i class="fa fa-search"></i></button>
    </form>

    <div class="login-btn-container">
      <a href="index.php?route=login" style="color: #FFD700 !important;"><i class="fa fa-user"></i> Login</a>
    </div>
  </div>
  
  <div id="navDemo" class="w3-bar-block w3-white w3-hide w3-hide-large w3-hide-medium w3-large">
    <div class="w3-padding" style="background-color: #004B11;">
      <form action="index.php" method="GET" style="position: relative; width: 100%;">
        <input type="hidden" name="route" value="buscar">
        <input type="text" name="query" placeholder="Buscar" class="search-navbar-input" style="background-color: #006617; width: 100%;">
        <button type="submit" class="search-navbar-icon" style="right: 15px; top: 10px;"><i class="fa fa-search"></i></button>
      </form>
    </div>
    <a href="#inicio" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Home</a>
    <a href="#historia" class="w3-bar-item w3-button w3-padding-large" onclick="myFunction()">Nossa História</a>
    <a href="index.php?route=receitas" class="w3-bar-item w3-button w3-padding-large">Receitinhas</a>
    <a href="index.php?route=contato" class="w3-bar-item w3-button w3-padding-large">Contato</a>
    <a href="index.php?route=trabalhe-conosco" class="w3-bar-item w3-button w3-padding-large">Trabalhe Conosco</a>
    <a href="index.php?route=login" class="w3-bar-item w3-button w3-padding-large" style="font-weight: bold; color: #004B11;"><i class="fa fa-user"></i> Login</a>
  </div>
</div> 

<header id="inicio" class="w3-center" style="padding-top: 49px; margin: 0; line-height: 0;">
  <img src="IMG/home/banner2.png" alt="Banner Juarez Enlatados" class="banner-juarez" style="display: block; margin: 0; width: 100%;">
</header>

<div id="historia" class="w3-row-padding w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-twothird">
      <h1>Nossa História</h1>
      <h5 class="w3-padding-32" style="font-weight: bold; color: #004B11;">
        <?= htmlspecialchars($dadosHistoria['subtitulo'] ?? 'Do amor de Juarez e Celeste para a sua família: uma história de tradição e sabor de verdade.') ?>
      </h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        <?= htmlspecialchars($dadosHistoria['paragrafo_1'] ?? 'A história da Juarez Enlatados começou a ganhar vida in 1924, fruto do sonho e da dedicação do Seu Juarez e da Dona Celeste. No coração do campo, o casal uniu o amor pela terra ao desejo de levar alimentos frescos e de verdade para as mesas de todas as famílias.') ?>
      </p>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        <?= htmlspecialchars($dadosHistoria['paragrafo_2'] ?? 'O que começou com uma production artesanal e cheia de carinho transformou-se em tradição. Com as receitas de Dona Celeste e o rigoroso cuidado de Seu Juarez na seleção de cada ingrediente, nossa marca cresceu sem nunca perder a essência: a busca pelo sabor autêntico e pela máxima qualidade. Hoje, cada lata carrega décadas de história, carinho e respeito pela natureza.
') ?>
      </p>
    </div>

    <div class="w3-third w3-center">
      <img src="IMG/home/foto.png" alt="Foto do Produto" class="foto-produto" style="width: 95%; max-width: 340px; margin: 20px auto;">
    </div>

  </div>
</div>

<div class="w3-row-padding w3-light-grey w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-third w3-center">
      <img src="IMG/home/zezinho.png" alt="Seu Zézinho" class="foto-produto" style="width: 100%; max-width: 360px; margin: 20px auto;">
    </div>

    <div class="w3-twothird" style="padding-left: 24px;">
      <h1>Nossa Prata da Casa</h1>
      <h5 class="w3-padding-32" style="font-weight: bold; color: #004B11;"><?= htmlspecialchars($dadosDiretor['frase_destaque'] ?? 'Seu Zézinho: Dedicação que atravessa gerações desde 1983.') ?></h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        <?= htmlspecialchars($dadosDiretor['texto_1'] ?? ' Nenhum maquinário substitui o olhar de quem conhece nossa essência. O Seu Zézinho entrou na Juarez Enlatados em 1983 e, hoje, ocupa o cargo de Diretor de Controle de Qualidade Tradicional. É ele quem garante que o padrão estabelecido pelo Seu Juarez décadas atrás continue idêntico em cada lote que sai da nossa fábrica.') ?>
      </p>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        <?= htmlspecialchars($dadosDiretor['texto_2'] ?? 'Com seu carisma e sabedoria, ele lidera nossa equipe de produção unindo as tecnologias modernas ao respeito pelo processo artesanal. O Seu Zézinho não é apenas nosso funcionário mais antigo; ele é parte viva do coração da nossa empresa.
') ?>
      </p>
    </div>

  </div>
</div>

<div class="w3-row-padding w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-twothird" style="padding-right: 24px;">
      <h1>Do Campo à Mesa</h1>
      <h5 class="w3-padding-32" style="font-weight: bold; color: #004B11;">O frescor do ingrediente selecionado logo após a colheita.</h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        Nosso compromisso com você começa muito antes do processo de enlatamento. Trabalhamos em parceria direta com produtores locais que cuidam do solo e cultivam com amor. Cada vegetal é colhido no ponto perfeito de maturação, garantindo nutrientes, textura firme e cor vibrante de verdade.
      </p>
    </div>

    <div class="w3-third w3-center">
      <img src="IMG/home/3.png" alt="Ingredientes Frescos" class="foto-produto" style="width: 95%; max-width: 330px; margin: 20px auto;">
    </div>

  </div>
</div>

<div class="w3-row-padding w3-light-grey w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-third w3-center">
      <img src="IMG/home/4.png" alt="Processo de Production" class="foto-produto" style="width: 95%; max-width: 340px; margin: 20px auto;">
    </div>

    <div class="w3-twothird" style="padding-left: 24px;">
      <h1>Segurança Alimentar</h1>
      <h5 class="w3-padding-32" style="font-weight: bold; color: #004B11;">Processos modernos que preservam as propriedades naturais.</h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        Nesta etapa do processo, nossa linha de produção opera sob os mais rigorosos padrões de higiene mundiais. O processo de envase e esterilização técnica é o que permite que nossos produtos durem na sua despensa mantendo o sabor original, sem a necessidade de conservantes químicos artificiais.
      </p>
    </div>

  </div>
</div>

<div class="w3-row-padding w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-twothird" style="padding-right: 24px;">
      <h1>Pronto para Você</h1>
      <h5 class="w3-padding-32" style="font-weight: bold; color: #004B11;">A certeza de levar o melhor para quem você ama.</h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        Antes de receberem o rótulo oficial da Juarez Enlatados, nossas embalagens passam por uma última e minuciosa inspeção visual e técnica. Cada pequeno detalhe importa para garantir que, ao abrir uma de nossas latas na sua cozinha, a experiência de sabor e segurança seja impecável.
      </p>
    </div>

    <div class="w3-third w3-center">
      <img src="IMG/home/5.png" alt="Inspeção de Qualidade" class="foto-produto" style="width: 100%; max-width: 360px; margin: 20px auto;">
    </div>

  </div>
</div>

<div class="w3-row-padding w3-light-grey w3-padding-64 w3-container">
  <div class="w3-content" style="display: flex; align-items: center; flex-wrap: wrap;">
    
    <div class="w3-third w3-center">
      <img src="IMG/home/6.png" alt="Família Cozinhando" class="foto-produto" style="width: 95%; max-width: 340px; margin: 20px auto;">
    </div>

    <div class="w3-twothird" style="padding-left: 24px;">
      <h1>Alimentando Momentos</h1>
      <h5 class="w3-padding-32" style="font-weight: bold; color: #004B11;">Praticidade que deixa mais tempo para o que realmente importa.</h5>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        Acreditamos que cozinhar é um ato de afeto. Criamos soluções práticas e saudáveis justamente para que você gaste menos tempo na preparação e mais tempo rindo, conversando e gerando memórias de valor ao lado de quem você mais ama.
      </p>
      <p class="w3-text-grey" style="line-height: 1.8; text-align: justify;">
        Seja no tradicional almoço de domingo ou na correria organizada do cotidiano, a Juarez Enlatados está sempre presente para garantir receitas ricas. Leve nossa dedicação para fazer parte do seu lar!
      </p>
    </div>

  </div>
</div>

<div class="w3-container w3-center w3-padding-64" style="background-color: #004B11;">
    <h1 class="w3-margin w3-xlarge w3-text-white" style="font-weight: bold;">Lema do dia: Comer bem faz bem.</h1>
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
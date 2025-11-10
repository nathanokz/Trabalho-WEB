<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="inicio.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/038ad2da34.js" crossorigin="anonymous"></script>
    <title>Início</title>
</head>
<body>
    <div class="container">
        <nav class="nav-bar">
            <a href="inicio.php">Início</a>
            <a href="modelos.php">Modelos</a>
            <a href="personalizar.php">Personalização</a>
            <img src="midias/logo-smt.png" width="100px" height="100px">
            <a href="pedidos.php">Pedidos</a>
            <a href="suporte.php">Suporte</a>
            <div class="user">
                <div class="circle"> <img src="midias/piloto.jpg" width="32px" height="32px"> </div>
                <p>Olá, <?php echo ($_SESSION["usuario_nome"]) ?></p>
            </div>
        </nav>
    </div>
    <div class="funcoes">
        <div class="concept-car">
                <h1>KOENIGSEGG</h1>
                <h1 id="jesko">JESKO</h1>
                <button><a href="saibaMais.php" id="a-saibaMais">SAIBA MAIS</a></button>
            </div>
        <div class="video" id="inicio">
            <video src="midias/concept-smt.mp4" autoplay loop muted></video>
        </div>
        <div class="cars" id="cars">
            <div class="img1"> <a href="modelos.php"><img src="midias/carro1.JPG" width="100%" height="100%" id="carro1"></a></div>
            <div class="img2"> <a href="modelos.php"><img src="midias/carro2Vermelho.JPG" width="100%" height="100%" id="carro2"></a></div>
            <div class="img3"> <a href="modelos.php"><img src="midias/carro3Preto.JPG" width="100%" height="100%" id="carro3"></a></div>
        </div>
    </div>
    <div class="modificar" id="modificar">
        <div class="box-modificar">
            <label for="carro-selecionado">PERSONALIZAR</label>
            <div class="carro-modificar"> <img id="carro-selecionado" src="midias/carro1.JPG"> </div>
        </div>
            <div class="box-personalizar">
                <h1>MODELOS</h1>
                <div class="botoes-modelos">
                    <button id="carro-botao1">Bugatti Chiron</button>
                    <button id="carro-botao2">McLaren Senna</button>
                    <button id="carro-botao3">Range Rover</button>
                </div>
                <h1>PINTURA</h1>
                <div class="botoes-pinturas">
                    <button>Azul</button>
                    <button>Vermelho</button>
                    <button>Preto</button>
                </div>
                <h1>MOTORES</h1>
                <div class="botoes-motor">
                    <div class="motor1"> <img src="midias/motorV8.png" width="200px" height="200px" id="motor1"> </div>
                    <div class="motor2"> <img src="midias/motorV10.png" width="200px" height="200px" id="motor2"> </div>
                    <div class="motor3"> <img src="midias/motorV12.png" width="200px" height="200px" id="motor3"> </div>
                </div>
                <button id="comprar" type="submit" name="submit"><a href="personalizar.php">Personalizar</a></button>
            </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="sobre-nos">
        <h1>Sobre a Storm Motors – SMT</h1>
    </div>
    <div class="sobre-nos-text">
    <p>Na Storm Motors – SMT, acreditamos que cada carro deve ser tão único quanto seu dono. Somos uma montadora especializada em carros esportivos de luxo totalmente personalizados, oferecendo aos nossos clientes a liberdade de escolher cada detalhe de seus veículos, desde o design até a performance.
    Nossa plataforma digital permite não apenas a personalização completa, mas também o acompanhamento de todo o processo de desenvolvimento do veículo, do projeto inicial até a entrega final, garantindo transparência e confiança em cada etapa.
    Com um site moderno, responsivo e integrado com abas de suporte, proporcionamos uma experiência de compra prática e de alta qualidade, conectando clientes e concessionários de forma simples e eficiente. Na Storm Motors, luxo, exclusividade e inovação se encontram para criar carros feitos sob medida para você.</p>
    </div>
    <div class="icones">
        <a id="icone-instagram" href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i></a>
        <a id="icone-x" href="https://x.com/home?lang=pt"><i class="fa-brands fa-x-twitter"></i></a>
        <a id="icone-tiktok" href="https://www.tiktok.com/pt-BR/"><i class="fa-brands fa-tiktok"></i></a>
        <a id="icone-instagram" href="https://www.youtube.com/"><i class="fa-brands fa-youtube"></i></a>
    </div>
    <script src="inicio.js"></script>
</body>
</html>
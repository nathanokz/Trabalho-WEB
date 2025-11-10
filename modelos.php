<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="modelos.css">
     <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Modelos</title>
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
                <p>Olá, <?php echo ($_SESSION['usuario_nome']); ?> </p>
            </div>
        </nav>
    </div>
    <div class="principal">
        <h1>MODELOS</h1>
        <div class="quadrado1"  id="quadrado1">
            <div class="quadradinho1"><img id="img1" src="midias/carro1.JPG" width="120%" height="100%"></div>
            
            <div class="info-carro">
                <h1 id="modelo">Modelo: <span class="modelo"></span></h1>
                <div class="motor-ano">
                    <h1 id="motor">Motor: V12, V10<span class="motor"></span></h1>
                    <h1 id="ano">Ano: <span class="ano"></span></h1>
                </div>
                <div class="cor-cambio">
                    <h1 id="cor">Cor: Vermelho, Preto<span class="cor"></span></h1>
                    <h1 id="cambio">Câmbio: <span class="cambio"></span></h1>
                </div>
                <h1 id="combustivel">Combustível: <span class="combustivel"></span></h1>
            </div>

            <div class="botoes-info">
                <h1>Preço: <span class="valor"></span></h1>
                <button id="mais-infos"><a href="maisInformaçõesModelos.php">Mais Informações</a></button>
                <button id="botao-comprar"><a id="a-comprar" href="personalizar.php">Comprar</a></button>
            </div>
        </div>
        <div class="quadrado2" id="quadradinho2">
            <div class="quadradinho2"><img id="img2" src="midias/carro2Vermelho.JPG" width="120%" height="100%"></div>

            <div class="info-carro">
                <h1 id="modelo">Modelo: <span class="modelo"></span></h1>
                <div class="motor-ano">
                    <h1 id="motor">Motor: V12, V10<span class="motor"></span></h1>
                    <h1 id="ano">Ano: <span class="ano"></span></h1>
                </div>
                <div class="cor-cambio">
                    <h1 id="cor">Cor: Azul, Preto<span class="cor"></span></h1>
                    <h1 id="cambio">Câmbio: <span class="cambio"></span></h1>
                </div>
                <h1 id="combustivel">Combustível: <span class="combustivel"></span></h1>
            </div>

            <div class="botoes-info">
                <h1>Preço: <span class="valor"></span></h1>
                <button id="mais-infos"><a href="maisInformaçõesModelos.php">Mais Informações</a></button>
                <button id="botao-comprar"><a id="a-comprar" href="personalizar.php">Comprar</a></button>
            </div>
        </div>
        <div class="quadrado3" id="quadradinho3">
            <div class="quadradinho3"><img id="img3" src="midias/carro3Preto.JPG" width="120%" height="100%"></div>

            <div class="info-carro">
                <h1 id="modelo">Modelo: <span class="modelo"></span></h1>
                <div class="motor-ano">
                    <h1 id="motor">Motor: V12, V10<span class="motor"></span></h1>
                    <h1 id="ano">Ano: <span class="ano"></span></h1>
                </div>
                <div class="cor-cambio">
                    <h1 id="cor">Cor: Vermelho, Azul<span class="cor"></span></h1>
                    <h1 id="cambio">Câmbio: <span class="cambio"></span></h1>
                </div>
                <h1 id="combustivel">Combustível: <span class="combustivel"></span></h1>
            </div>

            <div class="botoes-info">
                <h1>Preço: <span class="valor"></span></h1>
                <button id="mais-infos"><a href="maisInformaçõesModelos.php">Mais Informações</a></button>
                <button id="botao-comprar"><a id="a-comprar" href="personalizar.php">Comprar</a></button>
            </div>
        </div>
    </div>
    
<script>

    const navbar = document.querySelector('.container');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {  
            navbar.classList.add('scroll');
        } else {
            navbar.classList.remove('scroll');
        }
    });

   async function carregarCarros() {
    try {
        const resposta = await fetch("apis/modelosApi.php");
        const carros = await resposta.json();

        const quadrados = [
            document.querySelector(".quadrado1"),
            document.querySelector(".quadrado2"),
            document.querySelector(".quadrado3")
        ];

        carros.forEach((carro, index) => {
            const quadrado = quadrados[index];
            if (quadrado) {
                const campos = ["modelo", "cor", "motor", "ano", "cambio", "combustivel", "valor"];
                
                campos.forEach(campo => {
                    const span = quadrado.querySelector(`.${campo}`);
                    if (span) {
                        span.textContent = carro[campo];
                    }
                });
            }
        });
    } catch (error) {
        console.error("Erro ao carregar carros:", error);
    }
}
carregarCarros();
</script>
</body>
</html>
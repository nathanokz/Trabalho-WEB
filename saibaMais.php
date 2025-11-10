<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="saibaMais.css">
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
    <div class="video" id="inicio">
        <video src="midias/videoConcept.mp4" autoplay loop muted></video>
    </div>
    <div class="main-concept">
        <div class="img-concept">
            <img src="midias/imagemConcept.JPG" width="100%" height="100%">
        </div>
        <div class="infos-concept">
            <h2 id="h2-jesko">Koenigsegg Jesko – Storm Motors Concept Car</h2>
            <div class="lista-info">
                <ul>
                    <li>Motor: V8 biturbo de 5.0L</li>
                    <li>Potência: 1.600 cv (com combustível E85)</li>
                    <li>Torque: 1.500 Nm</li>
                    <li>Velocidade Máxima: 482 km/h (estimada)</li>
                    <li>0 a 100 km/h: 2,5 segundos</li>
                    <li>Transmissão: Automática de 9 velocidades com embreagem multi-plate</li>
                    <li>Peso: 1.420 kg</li>
                    <li>Comprimento: 4,71 m</li>
                    <li>Largura: 2,0 m</li>
                    <li>Altura: 1,07 m</li>
                    <li>Capacidade do Tanque: 70 L</li>
                    <li>Aerodinâmica: Ativa com asa traseira ajustável e difusores inteligentes</li>
                    <li>Suspensão: Pushrod com ajuste eletrônico de altura e rigidez</li>
                    <li>Freios: Carbono-cerâmica de alta performance</li>
                    <li>Preço estimado: Pré-venda a partir de R$ 4.700.000</li>
                </ul>
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <div class="infos">
        <h1>Apresentamos o Koenigsegg Jesko – O Futuro da Velocidade pela Storm Motors</h1>
        <p>Prepare-se para redefinir o conceito de performance e luxo automotivo. A Storm Motors tem o orgulho de apresentar o Koenigsegg Jesko, nosso mais recente concept car, concebido para aqueles que não se contentam com o comum. Cada linha, cada curva, cada detalhe foi projetado para proporcionar desempenho extremo, aerodinâmica avançada e tecnologia de ponta.
            Com um motor que desafia os limites da engenharia, aceleração de tirar o fôlego e design futurista, o Jesko é a promessa de uma experiência de condução incomparável. Este não é apenas um carro; é uma obra-prima sobre rodas, feita para quem exige exclusividade, poder e inovação.
            E a melhor parte: a pré-venda do Koenigsegg Jesko da Storm Motors já está chegando. Seja um dos primeiros a garantir o seu lugar na revolução automotiva. O futuro do luxo e da velocidade está prestes a ser seu.
        </p>
        <h2>Storm Motors – Onde a paixão encontra a potência.</h2>
        <button id="botaoPreVenda">Entrar na Pré Venda</button>
    </div>

    <div class="overlay" id="popupAgradecimento">
        <div class="popup">
            <h2>Obrigado!</h2>
            <p>Sua pré-venda foi registrada com sucesso.</p>
            <button class="botao-ok" id="botaoOk">OK</button>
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

    const popup = document.getElementById('popupAgradecimento');
    const botaoOk = document.getElementById('botaoOk');
    const botaoPreVenda = document.querySelector('#botaoPreVenda');

    botaoPreVenda.addEventListener('click', async () => {
        try {
            const dadosPreVenda = {
                nome_carro: "Koenigsegg Jesko",  
                valor: "R$4.700.000"                 
            };

            const resposta = await fetch('apis/preVendaApi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(dadosPreVenda)
            });

            const resultado = await resposta.json();

            if (resultado.sucesso) {
                popup.style.display = 'flex';
            } else {
                alert('Erro ao registrar pré-venda: ' + (resultado.mensagem || 'Erro desconhecido'));
            }

        } catch (erro) {
            alert('Erro de conexão com a API: ' + erro);
        }
    });

    botaoOk.addEventListener('click', () => {
        popup.style.display = 'none';
    });

</script>
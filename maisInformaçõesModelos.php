<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="maisInformaçõesModelos.css">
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
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="main">
        <div class="carro1">
            <div class="imagem"><img src="midias/carro1.JPG" width="100%" height="100%"></div>
            <h2>Bugatti Chiron</h2>
            <p>O Bugatti Chiron é um hipercarro de luxo, combinando potência extrema e tecnologia avançada, ideal para quem busca velocidade e sofisticação.</p>
            <li>Motor: V8, V10 ou V12 quadriturbo de 8.0L</li>
            <li>Potência: 1.500 cv</li>
            <li>Velocidade Máxima: 420 km/h</li>
            <li>0 a 100 km/h: 2,4 segundos</li>
            <li>Peso: 1.996 kg</li>
            <br>
            <br>
            <br>
            <button><a href="personalizar.php">Garanta já o seu</a></button>
        </div>
        <div class="carro2">
            <div class="imagem"><img src="midias/carro2Preto.JPG" width="100%" height="100%"></div>
            <h2>McLaren Senna</h2>
            <p>O McLaren Senna é um supercarro focado em performance máxima, com aerodinâmica avançada e aceleração impressionante.</p>
            <li>Motor: V8, V10 ou V12 Twin-Turbo de 4.0L</li>
            <li>Potência: 800 cv</li>
            <li>Velocidade Máxima: 335 km/h</li>
            <li>0 a 100 km/h: 2,8 segundos</li>
            <li>Peso: 1.198 kg</li>
            <br>
            <br>
            <br>
            <button><a href="personalizar.php">Garanta já o seu</a></button>
        </div>
        <div class="carro3">
            <div class="imagem"><img src="midias/carro3Vermelho.JPG" width="100%" height="100%"></div>
            <h2>Range Rover</h2>
            <p>A Range Rover combina luxo e robustez, perfeita para cidade e off-road com conforto premium.</p>
            <li>Motor: V8, V10 ou V12 Diesel</li>
            <li>Potência: 525 cv</li>
            <li>Velocidade Máxima: 240 km/h</li>
            <li>0 a 100 km/h: 5,4 segundos</li>
            <li>Peso: 2.200 kg</li>
            <br>
            <br>
            <br>
            <button><a href="personalizar.php">Garanta já o seu</a></button>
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
</script>
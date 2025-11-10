<?php
    session_start();
    $nomeUsuario = $_SESSION['usuario_nome'];
    $pedido = $_SESSION["pedido_atual"];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="comprar.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Comprar</title>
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
    <div class="main">
        <div class="quadrado-compra">
            <h1>COMPRAR</h1>
            <div class="infos-compra">
                <div class="quadrado-imagem">
                    <img src="<?php echo $pedido["imagem"]; ?>" alt="Carro Selecionado" width="200px" height="200px" style="border-radius: 20px;">
                </div>
                <div class="info-produto">

                    <p><strong>Modelo:</strong> <?= htmlspecialchars($pedido['modelo']) ?></p>
                    <p><strong>Cor:</strong> <?= htmlspecialchars($pedido['cor']) ?></p>
                    <p><strong>Motor:</strong> <?= htmlspecialchars($pedido['motor']) ?></p>
                    <p><strong>Ano:</strong> <?= htmlspecialchars($pedido['ano']) ?></p>
                    <p><strong>Câmbio:</strong> <?= htmlspecialchars($pedido['cambio']) ?></p>
                    <p><strong>Combustível:</strong> <?= htmlspecialchars($pedido['combustivel']) ?></p>
                    <p><strong>Preço:</strong> <?= htmlspecialchars($pedido['valor']) ?></p>

                </div>
            </div>
            <h2>Formas de Pagamento:</h2>
                <button id="pix">PIX</button>
                <button id="boleto">Boleto Bancário</button>
                <button id="credito">Crédito</button>
                <button id="comprar">Comprar</button>
        </div>
    </div>

    <div class="overlay" id="popupOverlay">
        <div class="popup">
            <h2>Compra Concluída!</h2>
            <p>Obrigado por comprar com a SMT Motors, <?php echo ($_SESSION["usuario_nome"]); ?>.</p>
            <p>Seu pedido será processado em breve.</p>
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

    const botoesPagamento = document.querySelectorAll('#pix, #boleto, #credito');

    botoesPagamento.forEach(botao => {
    botao.addEventListener('click', () => {
        botoesPagamento.forEach(b => b.classList.remove('botao-selecionado'));
        botao.classList.add('botao-selecionado');
    });
    });

    const botaoComprar = document.getElementById('comprar');
    const popupOverlay = document.getElementById('popupOverlay');
    const botaoOk = document.getElementById('botaoOk');

    botaoComprar.addEventListener('click', async () => {
    try {
        const pedido = {
            modelo: "<?= addslashes($pedido['modelo']) ?>",
            cor: "<?= addslashes($pedido['cor']) ?>",
            motor: "<?= addslashes($pedido['motor']) ?>",
            ano: "<?= addslashes($pedido['ano']) ?>",
            cambio: "<?= addslashes($pedido['cambio']) ?>",
            combustivel: "<?= addslashes($pedido['combustivel']) ?>",
            valor: "<?= addslashes($pedido['valor']) ?>",
            imagem: "<?= addslashes($pedido['imagem']) ?>",
            usuario: "<?= addslashes($nomeUsuario) ?>"
        };

        const resposta = await fetch('apis/registrarPedido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(pedido)
        });

        const resultado = await resposta.json();

        if (resultado.sucesso) {
            popupOverlay.style.display = 'flex';
        } else {
            alert('Erro ao registrar pedido: ' + (resultado.mensagem || 'Erro desconhecido'));
        }

    } catch (erro) {
        alert('Falha ao conectar com o servidor: ' + erro);
    }
    });

    botaoOk.addEventListener('click', () => {
    popupOverlay.style.display = 'none';
    window.location.href = 'pedidos.php'; 
    });
</script>
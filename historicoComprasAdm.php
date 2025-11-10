<?php
    session_start();
    if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
        header("Location: inicio.php"); 
        exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="historicoComprasAdm.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Histórico de Compras</title>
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
                <p>Olá, <?php echo ($_SESSION["usuario_tipo"]) ?></p>
            </div>
        </nav>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="geral">
        <div class="quadrado">
            <h1>Histórico de Compras</h1>
            <div id="lista-compras"></div>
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

    async function buscarHistorico() {
    try {
        const resposta = await fetch('apis/historicoComprasAdmApi.php');
        if (!resposta.ok) throw new Error(`Erro na requisição: ${resposta.status}`);
        const dados = await resposta.json();

        if (!dados.sucesso) {
            console.error('Erro na API:', dados.mensagem);
            return;
        }

        const lista = document.getElementById('lista-compras');
        lista.innerHTML = ''; 

        dados.pedidos.forEach(pedido => {
            const div = document.createElement('div');
            div.classList.add('pedido-item');
            div.innerHTML = `
                <h3>Pedido #${pedido.pedido_id} - ${pedido.nome_cliente}</h3>
                ${pedido.imagem ? `<img src="${pedido.imagem}" alt="Imagem do pedido" width="200">` : ''}
                <p>Produto: ${pedido.nome_carro}</p>
                <p>Cor: ${pedido.cor}</p>
                <p>Preço: R$ ${pedido.preco}</p>
                <p>Data do Pedido: ${pedido.data_pedido}</p>
                <hr>
            `;
            lista.appendChild(div);
        });

    } catch (erro) {
        console.error('Erro ao buscar histórico:', erro);
    }
}

buscarHistorico();
</script>
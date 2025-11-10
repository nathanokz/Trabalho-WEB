<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pedidos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Pedidos</title>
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
	<div class="geral">
	<div class="direita">
	<h1>Pedidos</h1>
	<p>Acompanhe seus pedidos!</p>
	<br>
    <div class="quadrado3" id="quadradinho3"><h1>Informações do Pedido</h1>
    <div id="lista-pedidos"></div></div>
    <br>
    <div class="quadrado4" id="quadradinho4"><h1>Status do Pedido</h1></div>

<script>
    const navbar = document.querySelector('.container');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {  
            navbar.classList.add('scroll');
        } else {
            navbar.classList.remove('scroll');
        }
    });

    async function buscarPedidos() {
    try {
        const resposta = await fetch('apis/pedidosApi.php');
        if (!resposta.ok) throw new Error(`Erro na requisição: ${resposta.status}`);
        const dados = await resposta.json();

        const listaPedidos = document.getElementById('lista-pedidos'); 
        const statusPedidos = document.getElementById('quadradinho4'); 

        listaPedidos.innerHTML = ''; 
        statusPedidos.innerHTML = '<h1>Status do Pedido</h1>'; 

        dados.pedidos.forEach(pedido => {
            const divPedido = document.createElement('div');
            divPedido.classList.add('pedido');
            divPedido.innerHTML = `
                <h3>Pedido #${pedido.id}</h3>
                ${pedido.imagem ? `<img src="${pedido.imagem}" alt="Imagem do pedido" width="200">` : ''}
                <p>Produto: ${pedido.nome_carro}</p>
                <p>Cor: ${pedido.cor}</p>
                <p>Preço: R$ ${pedido.preco}</p>
                <p>Data de Compra: ${pedido.data_pedido}</p>
                <hr>
            `;
            listaPedidos.appendChild(divPedido);

            if (pedido.status.length > 0) {
                const divStatus = document.createElement('div');
                divStatus.classList.add('status-pedido');

                let statusHTML = `<h3>Status do Pedido #${pedido.id}</h3><ul>`;
                pedido.status.forEach(s => {
                    statusHTML += `<li>${s.status} - ${new Date(s.data_status).toLocaleString()}</li>`;
                });
                statusHTML += '</ul>';

                divStatus.innerHTML = statusHTML;
                statusPedidos.appendChild(divStatus);
            }
        });

    } catch (erro) {
        console.error('Erro ao buscar pedidos:', erro);
    }
}

buscarPedidos();
</script>
</body>
</html>
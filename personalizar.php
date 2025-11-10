<?php 
    session_start();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pedido = [
        "modelo" => $_POST["modelo"] ?? "Desconhecido",
        "cor" => $_POST["cor"] ?? "Padrão",
        "motor" => $_POST["motor"] ?? "1.0",
        "ano" => $_POST["ano"] ?? "2025",
        "cambio" => $_POST["cambio"] ?? "Manual",
        "combustivel" => $_POST["combustivel"] ?? "Gasolina",
        "valor" => $_POST["valor"] ?? "R$ 0,00",
        "imagem" => $_POST["imagem"] ?? "midias/sem-imagem.png"
    ];

    $_SESSION["pedido_atual"] = $pedido;

    header("Location: comprar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="personalizar.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
                <div class="circle"><img src="midias/piloto.jpg" width="32px" height="32px"></div>
                <p>Olá, <?php echo ($_SESSION["usuario_nome"]) ?></p>
            </div>
        </nav>
    </div>

    <div class="imagem">
        <img id="imagem-principal" src="midias/carro1Estendido.JPG" width="100%" height="100%">
    </div>

    <div class="funcoes">
        <div class="quadrado-principal">

            <div class="botoes">
                <button class="botao-carro" data-modelo="Bugatti Chiron" data-id="1">Bugatti Chiron</button>
                <button class="botao-carro" data-modelo="McLaren Senna" data-id="2">McLaren Senna</button>
                <button class="botao-carro" data-modelo="Range Rover" data-id="3">Range Rover</button>
            </div>

            <div class="botoes">
                <button class="botao-cor" data-cor="Azul">Azul</button>
                <button class="botao-cor" data-cor="Vermelho">Vermelho</button>
                <button class="botao-cor" data-cor="Preto">Preto</button>
            </div>

            <div class="botoes">
                <button class="botao-motor" data-motor="V8"><img src="midias/motorV8.png" id="motor1"></button>
                <button class="botao-motor" data-motor="V10"><img src="midias/motorV10.png" id="motor2"></button>
                <button class="botao-motor" data-motor="V12"><img src="midias/motorV12.png" id="motor3"></button>
            </div>
    </div>
    <div class="info-carro">
        <h2 id="modelo"></h2>
        <p><strong>Cor:</strong> <span id="cor"></span></p>
        <p><strong>Motor:</strong> <span id="motor"></span></p>
        <p><strong>Ano:</strong> <span id="ano"></span></p>
        <p><strong>Câmbio:</strong> <span id="cambio"></span></p>
        <p><strong>Combustível:</strong> <span id="combustivel"></span></p>
        <p><strong>Preço:</strong> <span id="valor"></span></p>
        <button id="botao-comprar">Comprar</button>
    </div>
</div>


<script>
    const navbar = document.querySelector('.container');
    const imagemPrincipal = document.getElementById('imagem-principal');

    let carroAtual = null;
    let corAtual = 'Azul';
    let motorAtual = null;

    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scroll', window.scrollY > 50);
    });

    document.querySelectorAll('.botao-carro').forEach(botao => {
    botao.addEventListener('click', async () => {
        const modelo = botao.dataset.modelo;
        const id = botao.dataset.id;

        document.querySelectorAll('.botao-carro').forEach(b => b.classList.remove('active'));
        botao.classList.add('active');

        try {
            const resposta = await fetch(`apis/personalizarApi.php?modelo=${encodeURIComponent(modelo)}`);
            const dados = await resposta.json();

            if (dados.erro) {
                alert(dados.erro);
                return;
            }

            carroAtual = dados[0]; 

            atualizarInfos();

            if (!corAtual) corAtual = 'Azul';

            atualizarImagem(id, corAtual);

        } catch (erro) {
            console.error("Erro ao buscar dados:", erro);
        }
        });
    });

    document.querySelectorAll('.botao-cor').forEach(botao => {
        botao.addEventListener('click', () => {
            corAtual = botao.dataset.cor;
            if (carroAtual) {
                const id = document.querySelector('.botao-carro.active')?.dataset.id || carroAtual.id;
                atualizarImagem(id, corAtual);
                document.getElementById('cor').textContent = corAtual;
            }
        });
    });

    document.querySelectorAll('.botao-motor').forEach(botao => {
        botao.addEventListener('click', () => {
            motorAtual = botao.dataset.motor;
            document.getElementById('motor').textContent = motorAtual;
        });
    });

    function atualizarImagem(id, cor) {

    const corFormatada = cor.charAt(0).toUpperCase() + cor.slice(1).toLowerCase();
    
    const nomeImagem = `carro${id}${corFormatada}Estendido.JPG`;
    
    imagemPrincipal.src = `midias/${nomeImagem}`;
    }

    function atualizarInfos() {
        document.getElementById('modelo').textContent = carroAtual.modelo;
        document.getElementById('cor').textContent = carroAtual.cor;
        document.getElementById('motor').textContent = carroAtual.motor;
        document.getElementById('ano').textContent = carroAtual.ano;
        document.getElementById('cambio').textContent = carroAtual.cambio;
        document.getElementById('combustivel').textContent = carroAtual.combustivel;
        document.getElementById('valor').textContent = carroAtual.valor;
    }

    window.addEventListener("load", async () => {
        try {
            const modeloPadrao = "Bugatti Chiron"; 
            const idPadrao = 1; 
            const corPadrao = "Azul"; 

            const resposta = await fetch(`apis/personalizarApi.php?modelo=${encodeURIComponent(modeloPadrao)}`);
            const dados = await resposta.json();

            if (dados && !dados.erro) {
                carroAtual = dados[0];
                corAtual = corPadrao;
                atualizarInfos();
                atualizarImagem(idPadrao, corPadrao);
            }

        } catch (erro) {
            console.error("Erro ao carregar imagem padrão:", erro);
        }
    });

    const botaoComprar = document.getElementById('botao-comprar');

    botaoComprar.addEventListener('click', async () => {
    if (!carroAtual || !corAtual || !motorAtual) {
        alert("Por favor, selecione o modelo, a cor e o motor antes de comprar!");
        return;
    }

    const pedido = {
    modelo: carroAtual.modelo,
    cor: corAtual,
    motor: motorAtual,
    ano: carroAtual.ano,
    cambio: carroAtual.cambio,
    combustivel: carroAtual.combustivel,
    valor: carroAtual.valor,
    imagem: imagemPrincipal.src
    };

    const resposta = await fetch("apis/salvarPedido.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(pedido)
    });

    const resultado = await resposta.json();

    if (resultado.sucesso) {
        window.location.href = "comprar.php";
    } else {
        alert("Erro ao salvar o pedido.");
    }
});

</script>
</body>
</html>

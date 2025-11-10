<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="infoPessoal.css">
    <title>Informações Pessoais</title>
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
                <p>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></p>
            </div>
        </nav>

        <div class="geral">
            <div class="direita">
                <h1>Informações da Conta</h1>
                <p>Aqui você pode editar suas informações pessoais</p>
                <br>

                <label for="nome">Nome</label>
                <input type="text" id="nome">

                <label for="endereco">Endereço</label>
                <input type="text" id="endereco">

                <label for="cpf">CPF</label>
                <input type="text" id="cpf">

                <label for="email">Email</label>
                <input type="email" id="email">

                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone">

                <br><br>
                <button class="btn-submit">Salvar alterações</button>
                <p id="mensagem"></p>
            </div>

            <div class="esquerda">
                <a href="infoPessoal.php">Informações pessoais</a>
                <a href="pedidos.php">Meus Pedidos</a>
                <?php if ($_SESSION['usuario_tipo'] === 'admin'): ?>
                    <a href="historicoComprasAdm.php">Histórico de Compras</a>
                <?php endif; ?>
                <p class="descer"></p>
                <a href="suporte.php">Suporte</a>
                <div class="linha-vertical"></div>
            </div>
        </div>
    </div>

<script src="informacoesPessoais.js"></script>
</body>
</html>

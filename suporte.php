<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="suporte.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Suporte</title>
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
	<h1>Suporte</h1>
	<p>Sua opinião é importante para as próximas atualizações do nosso site!</p>
	<br>
    <label for="nome">Nome completo</label>
    <input type="text" id="nome" name="nome">
	<br>
	<br>
	<label for="nome">E-mail</label>
    <input type="email" id="email" name="email">
	<br>
	<br>
    <label for="assunto">Assunto</label>
    <select class="assuntos" id="assunto" name="assunto" required="">
    <option value="Relato de Problema">Relato de problema</option>
    <option value="Sugestão">Sugestão</option>
    <option value="Dúvida">Dúvida</option>
    <option value="Outro">Outro</option>
    </select>
	<br>
	<br>
    <label for="mensagem">Mensagem</label>
    <textarea id="mensagem" name="mensagem" required=""></textarea>
	<br>
	<br>
	<button type="submit" class="btn-submit">Enviar Mensagem</button>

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
    <script src="inicio.js"></script>

<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/69092cc1d2d285194ce2a8da/1j95tdl4f';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>

</body>
</html>
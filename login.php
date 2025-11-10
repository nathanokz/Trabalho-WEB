<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Login</title>
</head>     
<body>
    <div class="container">
        <div class="titulo">
            <h1>INÍCIO DE SESSÃO</h1>
            <h1 id="titulo-smt">SMT ID</h1>
            <h2>Não tem um SMT ID? Registre-se <a href="cadastro.php">aqui</a> </h2>
        </div>
        <form id="formLogin">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <p id="erro"></p>

            <button type="submit" name="submit">Continuar</button>
        </form>
    </div>

    <div class="container2">
        <img src="midias/logo-smt.png" id="logo" width="115px" height="115px">
        <div class="box">
            <img src="midias/carro4.jpg" width="1270px" height="720px">
        </div>
    </div>

<script>

    const formLogin = document.getElementById("formLogin");
    const urlLogin = "apis/loginApi.php"; 

    const erroElemento = document.getElementById("erro");

    formLogin.addEventListener("submit", async (event) => {
    event.preventDefault();

    const dadosForm = new FormData(formLogin);
    const dados = Object.fromEntries(dadosForm.entries());

    erroElemento.textContent = "";

    try {
        const resposta = await fetch(urlLogin, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(dados)
        });

        let objeto;

        try {
            objeto = await resposta.json();
            console.log(objeto); 
        } catch (e) {
            erroElemento.textContent = "Resposta inválida da API.";
            return;
        }

        if (objeto.status === "erro") {
            erroElemento.textContent = objeto.mensagem;
            erroElemento.style.color = "red";
        }

        if (objeto.status === "sucesso") {
            formLogin.reset();
            window.location.href = "inicio.php";
        }
        } catch (error) {
        console.error("Erro:", error);
        }
        });

</script>

</body>
</html>
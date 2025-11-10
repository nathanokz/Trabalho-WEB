<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cadastro.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Cadastro</title>
</head>
<body>
    <div class="container">
        <div class="titulo">
            <h1>REGISTRO SMT ID</h1>
            <h2>Já tem seu SMT ID? Inicie sua sessão <a href="login.php">aqui</a> </h2>
        </div>
        <form id="formCadastro">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome">
            <label for="endereco">Endereço</label>
            <input type="text" id="endereco" name="endereco">
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
            <label for="cpf">CPF</label>
            <input type="text" id="cpf" name="cpf">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha">
            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone"> 

            <p id="erro"></p>

            <button type="submit">Continuar</button>
        </form>

    </div>
    <div class="container2">
        <img src="midias/logo-smt.png" id="logo" width="115px" height="115px">
        <div class="box">
            <img src="midias/carro4.jpg" width="1270px" height="720px">
        </div>
    </div>

<script>
    const form = document.getElementById("formCadastro");
    const url = "apis/cadastroApi.php";
    const erroElemento = document.getElementById("erro");

    form.addEventListener("submit", chamarApi);

    async function chamarApi(event) {
        event.preventDefault(); 
        const dadosForm = new FormData(form);
        const dados = Object.fromEntries(dadosForm.entries()); 

        try {
            const resposta = await fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" }, 
                body: JSON.stringify(dados)
            });

            let objeto;
            const texto = await resposta.text();

            try {
                objeto = JSON.parse(texto);
                console.log(objeto);
            } catch (e) {
                console.log("Erro: resposta da API inválida");
                return;
            }

            if (objeto.status === "erro") {
                erroElemento.textContent = objeto.mensagem;
                erroElemento.style.color = "red";
                return;
            }

            if (objeto.status === "sucesso") {
                erroElemento.textContent = "";
                form.reset();
                window.location.href = "login.php";
            }

        } catch (error) {
            console.error("Erro na requisição:", error);
        }
    }
</script>

</body>
</html>
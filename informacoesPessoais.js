document.addEventListener("DOMContentLoaded", () => {
    const apiUrl = "apis/infoPessoalApi.php";
    const mensagem = document.getElementById("mensagem");

    fetch(apiUrl)
        .then(res => res.json())
        .then(data => {
            if (data.status === "sucesso") {
                const u = data.usuario;
                document.getElementById("nome").value = u.nome || "";
                document.getElementById("endereco").value = u.endereco || "";
                document.getElementById("cpf").value = u.cpf || "";
                document.getElementById("email").value = u.email || "";
                document.getElementById("telefone").value = u.telefone || "";
            }
        });

    document.querySelector(".btn-submit").addEventListener("click", async () => {
        const dados = {
            nome: document.getElementById("nome").value,
            endereco: document.getElementById("endereco").value,
            cpf: document.getElementById("cpf").value,
            email: document.getElementById("email").value,
            telefone: document.getElementById("telefone").value
        };

        const resposta = await fetch(apiUrl, {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();
        mensagem.textContent = resultado.mensagem;
        mensagem.style.color = resultado.status === "sucesso" ? "green" : "red";
    });
});
const navbar = document.querySelector('.container');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {  
        navbar.classList.add('scroll');
    } else {
        navbar.classList.remove('scroll');
    }
});

const carros = document.querySelectorAll("#carro1, #carro2, #carro3");
const exibir = document.getElementById("carro-selecionado");

carros.forEach(carro => {
    carro.addEventListener("click", () => {
        exibir.src = carro.src; 
        exibir.style.display = "block"; 
    });
});

const exibicao = document.getElementById("carro-selecionado");
let modeloSelecionado = "carro1"; 


const carrosBotao = document.querySelectorAll("#carro-botao1, #carro-botao2, #carro-botao3");

carrosBotao.forEach(carroBotao => {
    carroBotao.addEventListener("click", () => {
        if (carroBotao.id === "carro-botao1") {
            modeloSelecionado = "carro1";
        } else if (carroBotao.id === "carro-botao2") {
            modeloSelecionado = "carro2";
        } else if (carroBotao.id === "carro-botao3") {
            modeloSelecionado = "carro3";
        }

        exibicao.src = `midias/${modeloSelecionado}.JPG`;
        exibicao.style.display = "block";
    });
});


const botoesCores = document.querySelectorAll(".botoes-pinturas button");

botoesCores.forEach(botao => {
    botao.addEventListener("click", () => {
        const cor = botao.textContent.trim().toLowerCase();

        if (cor === "azul") {
            exibicao.src = `midias/${modeloSelecionado}.JPG`;
        } else if (cor === "vermelho") {
            exibicao.src = `midias/${modeloSelecionado}Vermelho.JPG`;
        } else if (cor === "preto") {
            exibicao.src = `midias/${modeloSelecionado}Preto.JPG`;
        }

        exibicao.style.display = "block";
    });
});


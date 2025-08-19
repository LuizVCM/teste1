// Definir o tempo em milisegundos 
var tempo = 5000;

//Função para redirecionar após o tempo determinado
setTimeout(function() {
    // Redireciona para a URL desejada;
    window.location.href = "./paginaLogin.html";
}, tempo);

const tela1 = document.querySelector(".initial");
const tela2 = document.getElementById("cadastro");
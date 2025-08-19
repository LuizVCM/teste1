const tela1 = document.getElementById('initial');
const tela2 = document.getElementById('cadastro');
const link = document.getElementById('link');
const botao = document.getElementById('voltar');

link.addEventListener('click',() =>{
tela1.style.animation = 'none';
tela2.style.height = '70vh';
tela2.style.width = '35%';
tela2.style.opacity = '1';
});

voltar.addEventListener('click', () => {
    tela1.style.animation = ' carta 0.2s forwards';
    tela2.style.height = '0vh';
    tela2.style.width = '0%';
    tela2.style.opacity = '0';
});


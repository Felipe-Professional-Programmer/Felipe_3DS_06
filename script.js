/* ----------------------------------------------------------------
 * SysDev Insight - Ativador de Navegação (script.js)
 * Objetivo: Adicionar a classe 'active' ao link da página atual
 * para melhorar a usabilidade e o feedback visual.
 * ---------------------------------------------------------------- */

document.addEventListener('DOMContentLoaded', () => {
    // Obtém o caminho da URL atual (ex: /index.html ou /quiz.php)
    const currentPath = window.location.pathname.split('/').pop();

    // Seleciona todos os links na navegação
    const navLinks = document.querySelectorAll('.nav-menu a');

    navLinks.forEach(link => {
        // Obtém o nome do arquivo do link (ex: index.html)
        const linkPath = link.getAttribute('href').split('/').pop();

        // Compara os caminhos. Se forem iguais, adiciona a classe 'active'
        if (linkPath === currentPath) {
            link.classList.add('active');
        }
    });

    console.log(`Página atual: ${currentPath}. Classe 'active' aplicada.`);
});

<?php
// Módulo de verificação do ambiente (Anti-vazamento/Diagnóstico)
// Este código só será executado se o arquivo for servido por um interpretador PHP.
if (strpos($_SERVER['REQUEST_URI'], '.php') === false && strpos($_SERVER['SERVER_SOFTWARE'], 'Apache') === false) {
    // Se o arquivo for acessado diretamente como um arquivo local (file://), o PHP não rodará esta checagem.
    // A única proteção real contra vazamento é Acessar via http://localhost/...
    // Este bloco serve apenas como um 'fail-safe' parcial se o PHP fosse mal configurado.
}

// O bloco PHP principal permanece limpo para ser executado
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SysDev Insight | Quiz & Pesquisa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="nav-container">
            <a href="index.html" class="logo">SysDev Insight</a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.html">Página 1: O que é</a></li>
                    <li><a href="aprendizado.html">Página 2: Meu Aprendizado</a></li>
                    <li><a href="quiz.php">Página 3: Quiz & Pesquisa</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="card">
            <h1>Avaliação Analítica: Quiz e Pesquisa de Continuidade</h1>
            <p>Responda ao Quiz de Conhecimento Técnico e à Pesquisa sobre sua trajetória de carreira. O processamento dos dados é realizado via PHP, garantindo a integridade da submissão.</p>

            <!-- O formulário DEVE apontar para o script de processamento em PHP -->
            <form action="processa_quiz.php" method="POST" class="quiz-form">
                
                <h2>I. QUIZ DE DOMÍNIO TÉCNICO (Marque a alternativa correta)</h2>

                <!-- Questão 1 -->
                <div class="question-block">
                    <p class="question-title">1. Qual é a principal função do HTML em um projeto web?</p>
                    <label><input type="radio" name="resposta_q1" value="Lógica de Servidor" required> Lógica de Servidor</label><br>
                    <label><input type="radio" name="resposta_q1" value="Estilização Visual"> Estilização Visual</label><br>
                    <label><input type="radio" name="resposta_q1" value="Interação Assíncrona"> Interação Assíncrona</label><br>
                    <label><input type="radio" name="resposta_q1" value="Estrutura Semântica"> Estrutura Semântica</label><br>
                </div>
                
                <!-- Questão 2 -->
                <div class="question-block">
                    <p class="question-title">2. Em JavaScript (React.js), o que é um "Componente"?</p>
                    <label><input type="radio" name="resposta_q2" value="Um tipo de variável" required> Um tipo de variável</label><br>
                    <label><input type="radio" name="resposta_q2" value="Uma função de estilização"> Uma função de estilização</label><br>
                    <label><input type="radio" name="resposta_q2" value="Um comando SQL"> Um comando SQL</label><br>
                    <label><input type="radio" name="resposta_q2" value="Uma peça de UI reutilizável"> Uma peça de UI reutilizável</label><br>
                </div>

                <!-- Questão 3 -->
                <div class="question-block">
                    <p class="question-title">3. Qual ferramenta é tipicamente utilizada para gerenciar um banco de dados MySQL via interface gráfica?</p>
                    <label><input type="radio" name="resposta_q3" value="GitBash" required> GitBash</label><br>
                    <label><input type="radio" name="resposta_q3" value="Bootstrap"> Bootstrap</label><br>
                    <label><input type="radio" name="resposta_q3" value="PHP"> PHP</label><br>
                    <label><input type="radio" name="resposta_q3" value="MySQL Workbench"> MySQL Workbench</label><br>
                </div>
                
                <!-- Questão 4 -->
                <div class="question-block">
                    <p class="question-title">4. O que é um Array em termos de Estrutura de Dados?</p>
                    <label><input type="radio" name="resposta_q4" value="Uma variável booleana" required> Uma variável booleana</label><br>
                    <label><input type="radio" name="resposta_q4" value="Um tipo de loop"> Um tipo de loop</label><br>
                    <label><input type="radio" name="resposta_q4" value="Uma função recursiva"> Uma função recursiva</label><br>
                    <label><input type="radio" name="resposta_q4" value="Uma coleção ordenada de elementos"> Uma coleção ordenada de elementos</label><br>
                </div>

                <!-- Questão 5 -->
                <div class="question-block">
                    <p class="question-title">5. Qual linguagem é majoritariamente usada para criar a lógica do lado do servidor (Backend) e manipular sessões?</p>
                    <label><input type="radio" name="resposta_q5" value="CSS" required> CSS</label><br>
                    <label><input type="radio" name="resposta_q5" value="HTML"> HTML</label><br>
                    <label><input type="radio" name="resposta_q5" value="React.js"> React.js</label><br>
                    <label><input type="radio" name="resposta_q5" value="PHP"> PHP</label><br>
                </div>

                <!-- Questão 6 -->
                <div class="question-block">
                    <p class="question-title">6. O que o comando `git clone` realiza no GitBash?</p>
                    <label><input type="radio" name="resposta_q6" value="Envia arquivos para o GitHub" required> Envia arquivos para o GitHub</label><br>
                    <label><input type="radio" name="resposta_q6" value="Cria uma nova branch"> Cria uma nova branch</label><br>
                    <label><input type="radio" name="resposta_q6" value="Deleta um repositório"> Deleta um repositório</label><br>
                    <label><input type="radio" name="resposta_q6" value="Copia um repositório remoto"> Copia um repositório remoto</label><br>
                </div>

                <!-- Questão 7 -->
                <div class="question-block">
                    <p class="question-title">7. Qual é o conceito central de um algoritmo?</p>
                    <label><input type="radio" name="resposta_q7" value="Ser sempre rápido" required> Ser sempre rápido</label><br>
                    <label><input type="radio" name="resposta_q7" value="Ser escrito em PHP"> Ser escrito em PHP</label><br>
                    <label><input type="radio" name="resposta_q7" value="Ser um código sem erros"> Ser um código sem erros</label><br>
                    <label><input type="radio" name="resposta_q7" value="Sequência finita de passos para resolver um problema"> Sequência finita de passos para resolver um problema</label><br>
                </div>

                <!-- Questão 8 -->
                <div class="question-block">
                    <p class="question-title">8. Qual pré-processador/framework de CSS é frequentemente usado para criar layouts responsivos de forma rápida?</p>
                    <label><input type="radio" name="resposta_q8" value="React.js" required> React.js</label><br>
                    <label><input type="radio" name="resposta_q8" value="MySQL"> MySQL</label><br>
                    <label><input type="radio" name="resposta_q8" value="PHP"> PHP</label><br>
                    <label><input type="radio" name="resposta_q8" value="Bootstrap"> Bootstrap</label><br>
                </div>

                <!-- Questão 9 -->
                <div class="question-block">
                    <p class="question-title">9. O que é Backend em Desenvolvimento de Sistemas?</p>
                    <label><input type="radio" name="resposta_q9" value="A interface gráfica do usuário" required> A interface gráfica do usuário</label><br>
                    <label><input type="radio" name="resposta_q9" value="O código CSS"> O código CSS</label><br>
                    <label><input type="radio" name="resposta_q9" value="O código JavaScript"> O código JavaScript</label><br>
                    <label><input type="radio" name="resposta_q9" value="A lógica de negócios e o servidor"> A lógica de negócios e o servidor</label><br>
                </div>

                <!-- Questão 10 -->
                <div class="question-block">
                    <p class="question-title">10. Em programação, o que representa uma Estrutura de Controle Condicional (`if/else`)?</p>
                    <label><input type="radio" name="resposta_q10" value="Repetição de código" required> Repetição de código</label><br>
                    <label><input type="radio" name="resposta_q10" value="Definição de estilo"> Definição de estilo</label><br>
                    <label><input type="radio" name="resposta_q10" value="Conexão com banco de dados"> Conexão com banco de dados</label><br>
                    <label><input type="radio" name="resposta_q10" value="Tomada de Decisão Lógica"> Tomada de Decisão Lógica</label><br>
                </div>
                
                <hr>

                <h2>II. PESQUISA DE GOVERNANÇA E CONTINUIDADE (Sim/Não)</h2>
                
                <div class="question-block">
                    <p class="question-title">1. Você pretende prosseguir ativamente na carreira de Desenvolvimento de Sistemas?</p>
                    <label><input type="radio" name="pesquisa_1" value="Sim" required> Sim</label>
                    <label><input type="radio" name="pesquisa_1" value="Não"> Não</label>
                </div>

                <div class="question-block">
                    <p class="question-title">2. Existe planejamento para a transição imediata ou futura para o Ensino Superior (Faculdade) na área?</p>
                    <label><input type="radio" name="pesquisa_2" value="Sim" required> Sim</label>
                    <label><input type="radio" name="pesquisa_2" value="Não"> Não</label>
                </div>

                <div class="question-block">
                    <p class="question-title">3. A formação atual será complementada por cursos de especialização de curta ou média duração?</p>
                    <label><input type="radio" name="pesquisa_3" value="Sim" required> Sim</label>
                    <label><input type="radio" name="pesquisa_3" value="Não"> Não</label>
                </div>

                <div class="question-block">
                    <p class="question-title">4. Há intenção de descontinuidade do estudo ou da prática profissional no campo técnico após a conclusão do curso?</p>
                    <label><input type="radio" name="pesquisa_4" value="Sim" required> Sim</label>
                    <label><input type="radio" name="pesquisa_4" value="Não"> Não</label>
                </div>

                <hr>

                <h2>III. AVALIAÇÃO DE COORDENAÇÃO DIDÁTICA E INFLUÊNCIA</h2>
                <p>Quem demonstrou ser o melhor catalisador de aprendizado/referência? (Selecione um ou mais)</p>
                
                <div class="question-block checkbox-group">
                    <label><input type="checkbox" name="catalisador[]" value="Clevinton"> Clevinton</label>
                    <label><input type="checkbox" name="catalisador[]" value="Allison"> Allison</label>
                    <label><input type="checkbox" name="catalisador[]" value="Monica / Jesus"> Monica / Jesus</label>
                    <label><input type="checkbox" name="catalisador[]" value="Alexandre"> Alexandre</label>
                    <label><input type="checkbox" name="catalisador[]" value="Jesus"> Jesus</label>
                </div>

                <button type="submit" class="submit-button">ENVIAR RESPOSTAS E PESQUISA</button>
            </form>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>

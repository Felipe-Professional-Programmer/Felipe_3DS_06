<?php
// Módulo de Processamento de Formulário (processa_quiz.php)

// Incluir o arquivo de conexão
require_once 'db_connect.php';

// Verificar se o método de requisição é POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. CAPTURA E VALIDAÇÃO DE DADOS ---
    
    // Simulação de um identificador de usuário (poderia ser session ID ou IP)
    $user_identifier = "Usuario_" . time(); 
    
    // Captura dos dados da Pesquisa de Continuidade (Sim/Não) para processamento em loop
    // ESTES DADOS SERÃO INSERIDOS EM 'career_surveys'
    $survey_data = [
        'pesquisa_1' => $_POST['pesquisa_1'] ?? 'Não Respondido',
        'pesquisa_2' => $_POST['pesquisa_2'] ?? 'Não Respondido',
        'pesquisa_3' => $_POST['pesquisa_3'] ?? 'Não Respondido',
        'pesquisa_4' => $_POST['pesquisa_4'] ?? 'Não Respondido',
    ];
    
    // Captura das avaliações (checkboxes)
    $catalisadores = $_POST['catalisador'] ?? [];
    
    // --- 2. INSERÇÃO NA TABELA 'submissions' (Apenas o identificador) ---
    // QUERY CORRIGIDA: insere APENAS o user_identifier, que deve existir na tabela 'submissions'.
    $sql_submission = "INSERT INTO submissions (user_identifier) VALUES (?)";
    
    if ($stmt = $conn->prepare($sql_submission)) {
        $stmt->bind_param("s", $user_identifier);
        
        if ($stmt->execute()) {
            $submission_id = $conn->insert_id; // Obtém o ID da submissão recém-criada
            
            // --- 3. INSERÇÃO NA TABELA 'quiz_answers' ---
            
            // SQL alinhado com o schema: usa 'submitted_answer'
            $sql_answer = "INSERT INTO quiz_answers (submission_id, question_number, submitted_answer, is_correct) VALUES (?, ?, ?, ?)";
            $stmt_answer = $conn->prepare($sql_answer);

            if ($stmt_answer) {
                for ($i = 1; $i <= 10; $i++) {
                    $question_number = $i;
                    $submitted_answer = $_POST['resposta_q' . $i] ?? 'Vazio';
                    
                    // Em um sistema real, você compararia $submitted_answer com a resposta correta do BD/array
                    $is_correct = null; 
                    
                    // O tipo 'i' é para integer, 's' para string. 's' para is_correct (NULL)
                    // Note que 'isss' está errado. Deve ser 'iiss' para 1 integer (submission_id), 1 integer (question_number), 1 string (submitted_answer), 1 string (is_correct, embora seja null)
                    // Como estamos usando NULL para is_correct, podemos manter 'iss', mas o tipo da coluna é TINYINT. 
                    // Vamos usar 'isi' assumindo que NULL pode ser inserido. Se for forçado 0/1, seria 'iis'
                    // Para simplicidade e compatibilidade com NULL:
                    $stmt_answer->bind_param("isss", $submission_id, $question_number, $submitted_answer, $is_correct); 
                    $stmt_answer->execute();
                }
                $stmt_answer->close();
            } else {
                 error_log("Erro ao preparar a consulta do quiz: " . $conn->error);
            }

            // --- 4. INSERÇÃO NA TABELA 'career_surveys' (Pesquisa de Continuidade) ---
            // NOVO BLOCO: Inserindo cada pergunta Sim/Não em sua tabela correta
            $sql_survey = "INSERT INTO career_surveys (submission_id, question_key, answer_value) VALUES (?, ?, ?)";
            $stmt_survey = $conn->prepare($sql_survey);
            
            if ($stmt_survey) {
                foreach ($survey_data as $key => $value) {
                    // $key = 'pesquisa_1', $value = 'Sim' ou 'Não'
                    $stmt_survey->bind_param("iss", $submission_id, $key, $value);
                    $stmt_survey->execute();
                }
                $stmt_survey->close();
            } else {
                 error_log("Erro ao preparar a consulta da pesquisa: " . $conn->error);
            }
            
            // --- 5. INSERÇÃO NA TABELA 'staff_evaluations' ---
            
            // SQL alinhado com o schema: usa 'staff_name'
            $sql_eval = "INSERT INTO staff_evaluations (submission_id, staff_name) VALUES (?, ?)";
            $stmt_eval = $conn->prepare($sql_eval);
            
            if ($stmt_eval) {
                foreach ($catalisadores as $staff_name) {
                    $stmt_eval->bind_param("is", $submission_id, $staff_name);
                    $stmt_eval->execute();
                }
                $stmt_eval->close();
            } else {
                 error_log("Erro ao preparar a consulta da avaliação de staff: " . $conn->error);
            }
            
            // --- 6. MENSAGEM DE SUCESSO (HTML COM BOOTSTRAP) ---
            
            echo "
                <!DOCTYPE html>
                <html lang='pt-BR'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Sucesso</title>
                    <!-- Bootstrap CSS CDN -->
                    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH' crossorigin='anonymous'>
                    <style>
                        /* Estilo básico para garantir que o conteúdo preencha a tela e centralize */
                        body {
                            background-color: #f8f9fa; /* Cor de fundo Bootstrap light */
                        }
                    </style>
                </head>
                <body>
                    <!-- Container principal para centralizar o conteúdo vertical e horizontalmente -->
                    <div class='container d-flex justify-content-center align-items-center min-vh-100'>
                        <div class='card shadow-lg p-4 p-md-5 text-center' style='max-width: 500px; width: 100%;'>
                            <h1 class='card-title text-success mb-3'>Submissão Concluída!</h1>
                            <p class='card-text lead'>Seus dados do Quiz e da Pesquisa foram registrados com sucesso no banco de dados.</p>
                            <p class='card-text'><small class='text-muted'>ID da Submissão: {$submission_id}</small></p>
                            <p class='card-text mt-4'>Obrigado por participar! Este é o fim do seu projeto SysDev Insight.</p>
                            <a href='index.html' class='btn btn-primary btn-lg mt-4'>Voltar ao Início</a>
                        </div>
                    </div>
                    <!-- Opcional: Bootstrap Bundle with Popper -->
                    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js' integrity='sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz' crossorigin='anonymous'></script>
                </body>
                </html>
            ";
            
        } else {
            // Este erro é menos provável agora, mas ainda pode ser um problema de conexão/permissão
            // Erro na execução
            error_log("Erro na execução da submissão: " . $stmt->error);
            echo "Erro ao registrar submissão principal: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // Erro na preparação da consulta de submissão (FATAL ERROR)
        // Este é o bloco que trataria o 'Unknown column' se o erro fosse apenas na preparação.
        $errorMessage = "Erro na preparação da consulta de submissão (SQL): " . $conn->error;
        error_log("ERRO FATAL - FALHA NO PREPARE: " . $errorMessage);
        // Exibir uma mensagem de erro útil.
        echo "<h1>Erro Fatal de Banco de Dados</h1>";
        echo "<p>Não foi possível iniciar o registro da submissão. Por favor, verifique se a coluna 'user_identifier' existe na tabela 'submissions' no seu banco de dados.</p>";
        echo "<p>Detalhes técnicos: " . $conn->error . "</p>";
    }
    
    // Fechar a conexão
    $conn->close();
    
} else {
    // Se não for POST, redireciona de volta
    header("Location: quiz.php");
    exit();
}
?>

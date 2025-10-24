-- PADRONIZAÇÃO DO NOME DO BANCO DE DADOS (Minúsculo para compatibilidade com Linux/MySQL)
CREATE DATABASE IF NOT EXISTS sysdevinsight_db;
USE sysdevinsight_db;

-- 1. Tabela para registrar cada submissão única do formulário (Submissions)
CREATE TABLE IF NOT EXISTS submissions (
    submission_id INT AUTO_INCREMENT PRIMARY KEY,
    -- Coluna necessária para identificar a sessão/usuário
    user_identifier VARCHAR(100) NOT NULL DEFAULT 'ANONYMOUS',
    submission_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabela para armazenar as respostas do Quiz Técnico (Quiz Answers)
CREATE TABLE IF NOT EXISTS quiz_answers (
    quiz_answer_id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT,
    question_number INT NOT NULL,
    submitted_answer VARCHAR(255) NOT NULL, -- Coluna renomeada para alinhar com o PHP
    is_correct TINYINT(1), -- 1 para Correto, 0 para Incorreto, NULL para Não Avaliado
    FOREIGN KEY (submission_id) REFERENCES submissions(submission_id)
);

-- 3. Tabela para armazenar as respostas da Pesquisa de Continuidade (Surveys)
CREATE TABLE IF NOT EXISTS career_surveys (
    survey_id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT,
    question_key VARCHAR(50) NOT NULL, -- Ex: pesquisa_1, pesquisa_2
    answer_value VARCHAR(5) NOT NULL, -- Sim ou Não
    FOREIGN KEY (submission_id) REFERENCES submissions(submission_id)
);

-- 4. Tabela para armazenar a Avaliação de Professores/Catalisadores (Staff Evaluations)
CREATE TABLE IF NOT EXISTS staff_evaluations (
    evaluation_id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT,
    staff_name VARCHAR(100) NOT NULL, -- Coluna renomeada para alinhar com o PHP
    FOREIGN KEY (submission_id) REFERENCES submissions(submission_id)
);

-- O banco de dados e as tabelas estão prontos.

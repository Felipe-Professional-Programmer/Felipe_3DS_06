<?php
// Credenciais de acesso ao MySQL
$servername = "localhost";
$username = "root";
$password = ""; // Credencial padrão do XAMPP/WAMP
$dbname = "sysdevinsight_db"; // Nome padronizado para minúsculo

// 1. Tentar conectar ao servidor MySQL (sem selecionar o banco de dados)
$conn = new mysqli($servername, $username, $password);

// Checar conexão com o servidor MySQL
if ($conn->connect_error) {
    // ERRO FATAL: Falha ao se conectar ao próprio servidor (Geralmente senha errada ou MySQL inativo)
    die("FATAL ERROR: Falha na conexão com o SERVIDOR MySQL. Verifique se o XAMPP/WAMP está rodando: " . $conn->connect_error);
}

// 2. Tentar criar o banco de dados se ele não existir
// Este passo previne o erro 'Unknown database' reportado.
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_create_db) === TRUE) {
    // O banco de dados 'sysdevinsight_db' agora existe ou já existia.
} else {
    // Isso indica um erro de permissão (raro em ambiente local)
    die("FATAL ERROR: O servidor MySQL não conseguiu criar o banco de dados $dbname: " . $conn->error);
}

// 3. Conectar novamente, agora SELECIONANDO o banco de dados recém-criado/existente
// Usamos a função select_db no objeto de conexão existente
$conn->select_db($dbname);

// Se a seleção falhar (muito improvável após a criação), interrompe
if ($conn->error) {
    die("FATAL ERROR: Falha ao selecionar o banco de dados $dbname: " . $conn->error);
}

// O objeto de conexão $conn está pronto e configurado para o uso no 'processa_quiz.php'
?>

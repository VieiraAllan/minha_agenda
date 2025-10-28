<?php
// Configurações do banco de dados
$servidor = "127.0.0.1"; // Geralmente é 'localhost'
$usuario = "root";       // Usuário padrão do XAMPP/WAMP
$senha = "";             // Senha padrão do XAMPP/WAMP (vazia)
$banco = "minha_agenda"; // O nome do banco de dados que você criou

// Criar a conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Checar a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
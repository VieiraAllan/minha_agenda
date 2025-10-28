<?php
// Incluir a conexão
include 'conexao.php';

// Pegar a 'acao' da URL (Query String)
$acao = $_GET['acao'];


// 1. INCLUSÃO (Create)
if ($acao == 'inserir') {
    
    // Pegar os dados enviados pelo formulário (via POST)
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    $sql = "INSERT INTO contatos (nome, telefone, email) VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $telefone, $email); 

    if ($stmt->execute()) {
        // Nada de echo ou header aqui. Vamos fazer o redirecionamento no final.
    } else {
        // Você pode tratar o erro aqui, mas o redirecionamento no final é crucial.
    }
    
    $stmt->close();
}


// 3. ALTERAÇÃO (Update)
if ($acao == 'atualizar') {
    
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    $sql = "UPDATE contatos SET nome = ?, telefone = ?, email = ? WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nome, $telefone, $email, $id);

    if ($stmt->execute()) {
        // Sucesso
    } else {
        // Erro
    }
    
    $stmt->close();
}


// 4. EXCLUSÃO (Delete)
if ($acao == 'excluir') {
    
    // Pegar o ID da URL
    $id = $_GET['id'];

    $sql = "DELETE FROM contatos WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); 

    if ($stmt->execute()) {
        // Sucesso
    } else {
        // Erro
    }
    
    $stmt->close();
}


// FECHAMENTO DA CONEXÃO ÚNICO E GLOBAL
// Esta linha deve ser a única a fechar a conexão.
$conn->close();

// Redirecionar de volta para a página inicial (index.php)
header("Location: index.php");
exit; 
?>
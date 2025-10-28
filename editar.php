<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID do contato não fornecido.";
    exit;
}
$id = $_GET['id'];

$sql = "SELECT nome, telefone, email FROM contatos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Contato não encontrado.";
    exit;
}
$contato = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Contato</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="container-edicao">
    <h2>Editar Contato</h2>
    
    <form action="processar.php?acao=atualizar" method="POST">
        
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <p>
            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($contato['nome']); ?>" required>
        </p>
        <p>
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($contato['telefone']); ?>">
        </p>
        <p>
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($contato['email']); ?>">
        </p>
        <p>
            <button type="submit">Atualizar Contato</button>
            <a href="index.php" class="btn btn-cancelar">Cancelar</a>
        </p>
    </form>
</div>

</body>
</html>
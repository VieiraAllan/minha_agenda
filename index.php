<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minha Agenda de Contatos</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="container-principal">

    <div class="formulario">
        <h2>Adicionar Novo Contato</h2>
        
        <form action="processar.php?acao=inserir" method="POST">
            <p>
                <label>Nome:</label>
                <input type="text" name="nome" required>
            </p>
            <p>
                <label>Telefone:</label>
                <input type="text" name="telefone">
            </p>
            <p>
                <label>Email:</label>
                <input type="email" name="email">
            </p>
            <p>
                <button type="submit">Salvar Contato</button>
            </p>
        </form>
    </div>

    <div class="lista">
        <h2>Meus Contatos</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'conexao.php';
                $sql = "SELECT id, nome, telefone, email FROM contatos ORDER BY nome";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['telefone']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td class='acoes'>";
                        
                        // Adicionadas classes 'editar' e 'excluir'
                        echo "<a href='editar.php?id=" . $row['id'] . "' class='editar'>Editar</a>";
                        echo "<a href='processar.php?acao=excluir&id=" . $row['id'] . "' class='excluir' onclick='return confirm(\"Tem certeza?\")'>Excluir</a>";
                        
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Nenhum contato cadastrado.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

</div> </body>
</html>
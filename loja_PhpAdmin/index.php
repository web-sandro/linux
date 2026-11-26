<?php
require_once "conexao.php";

$stmt = $pdo->query(
    "SELECT * FROM clientes ORDER BY id DESC"
);

$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja - Cadastro de Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Cadastro de Clientes</h1>

    <form action="salvar.php" method="POST">

        <h2>Novo Cliente</h2>

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <label>Telefone:</label>
        <input type="text" name="telefone">

        <label>Endereço:</label>
        <input type="text" name="endereco">

        <button type="submit">Cadastrar Cliente</button>

    </form>

    <h2>Clientes Cadastrados</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Endereço</th>
                <th>Ação</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($clientes as $cliente): ?>

            <tr>
                <td><?= htmlspecialchars($cliente['id']) ?></td>

                <td><?= htmlspecialchars($cliente['nome']) ?></td>

                <td><?= htmlspecialchars($cliente['email']) ?></td>

                <td><?= htmlspecialchars($cliente['telefone'] ?? '') ?></td>

                <td><?= htmlspecialchars($cliente['endereco'] ?? '') ?></td>

                <td>
                    <a href="editar.php?id=<?= $cliente['id'] ?>">
                        Editar
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

        <?php if (count($clientes) === 0): ?>
            <tr>
                <td colspan="6">Nenhum cliente cadastrado.</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
<?php

require_once "conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Cliente inválido.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM clientes WHERE id = ?"
);

$stmt->execute([$id]);

$cliente = $stmt->fetch();

if (!$cliente) {
    die("Cliente não encontrado.");
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Editar Cliente</h1>

    <form action="salvar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($cliente['id']) ?>">

        <label>Nome:</label>
        <input type="text" name="nome" required
               value="<?= htmlspecialchars($cliente['nome']) ?>">

        <label>E-mail:</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($cliente['email']) ?>">

        <label>Telefone:</label>
        <input type="text" name="telefone"
               value="<?= htmlspecialchars($cliente['telefone'] ?? '') ?>">

        <label>Endereço:</label>
        <input type="text" name="endereco"
               value="<?= htmlspecialchars($cliente['endereco'] ?? '') ?>">

        <button type="submit">Salvar Alterações</button>

        <a class="voltar" href="index.php">Voltar</a>

    </form>

</div>

</body>
</html>